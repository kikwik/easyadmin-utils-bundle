<?php

namespace Kikwik\EasyAdminUtilsBundle\Controller;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\KeyValueStore;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\FieldDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGeneratorInterface;
use Kikwik\EasyAdminUtilsBundle\Form\CrudConfigurationFormType;
use Kikwik\EasyAdminUtilsBundle\Service\CrudConfiguration;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Translation\TranslatableMessage;
use Symfony\Contracts\Translation\TranslatorInterface;

abstract class AbstractConfigurableCrudController extends AbstractCrudController
{


    public function __construct(
        private CrudConfiguration $crudConfiguration
    )
    {
    }

    #[AdminRoute(path: '/keau_config', name: 'kikwik_easyadmin_utils_config', options: [ 'methods' => ['GET', 'POST']])]
    public function configure(
        Request $request,
        AdminContext $context,
        CrudConfiguration $crudConfiguration,
        AdminUrlGeneratorInterface $adminUrlGenerator,
        TranslatorInterface $translator
    )
    {
        $controllerFqcn = $context->getCrud()->getControllerFqcn();

        $formData = $crudConfiguration->getConfigFor($controllerFqcn);
        $form = $this->createForm(CrudConfigurationFormType::class, $formData, [
            'crud' => $context->getCrud(),
            'availableFields' => $this->configureFields('')
        ]);
        $form->handleRequest($request);
        if($form->isSubmitted() && ($form->isValid() || $form->get('reset')->isClicked()))
        {
            if ($form->get('reset')->isClicked())
            {
                $crudConfiguration->resetConfigFor($controllerFqcn);
                $this->addFlash('success', $translator->trans('config_flash.reset', [], 'KikwikEasyAdminUtilsBundle'));
            }

            if($form->get('save')->isClicked())
            {
                $crudConfiguration->setConfigFor($controllerFqcn, $form->getData());
                $this->addFlash('success', $translator->trans('config_flash.save', [], 'KikwikEasyAdminUtilsBundle'));
            }

            return $this->redirect($adminUrlGenerator
                ->setController($controllerFqcn)        // current Controller
                ->setAction(Crud::PAGE_INDEX)    // INDEX action
                ->generateUrl());

        }

        return $this->render('@KikwikEasyAdminUtils/configure.html.twig', [
            'form' => $form->createView(),
            'plural' => $context->getCrud()->getEntityLabelInPlural()
        ]);
    }

    abstract public function configureAvailableFields(string $pageName): iterable;

    public function configureFields(string $pageName): iterable
    {
        switch ($pageName) {
            case Crud::PAGE_INDEX:
                $indexFields = $this->crudConfiguration->getIndexFieldsFor(get_class($this));
                if(count($indexFields) > 0)
                {
                    $availableFields = $this->configureAvailableFields('');

                    $listFields = [];
                    foreach($availableFields as $field)
                    {
                        /** @var FieldDto $fieldDto */
                        $fieldDto = $field->getAsDto();
                        if(in_array($fieldDto->getProperty(), $indexFields))
                        {
                            $listFields[$fieldDto->getProperty()] = $field;
                            $fieldDto->setDisplayedOn(KeyValueStore::new([Crud::PAGE_INDEX => Crud::PAGE_INDEX]));
                        }
                    }
                    return $listFields;
                }
                return $this->configureAvailableFields($pageName);
            default:
                return $this->configureAvailableFields($pageName);
        }
    }

    public function configureActions(Actions $actions): Actions
    {
        $configureAction = Action::new('configure')
            ->setLabel(new TranslatableMessage('Configure', [], 'KikwikEasyAdminUtilsBundle'))
            ->linkToCrudAction('configure')
            ->addCssClass('btn btn-secondary')
            ->setIcon('fa fa-gears')
            ->createAsGlobalAction()
        ;

        return parent::configureActions($actions)
            ->add(Crud::PAGE_INDEX, $configureAction);
    }

    public function configureCrud(Crud $crud): Crud
    {
        $pageSize = $this->crudConfiguration->getPageSizeFor(get_class($this));
        if($pageSize)
        {
            $crud->setPaginatorPageSize($pageSize);
        }
        return $crud;
    }


}