<?php

namespace Kikwik\EasyAdminUtilsBundle\Controller;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\FieldDto;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGeneratorInterface;
use Kikwik\EasyAdminUtilsBundle\Service\CrudConfiguration;
use Symfony\Component\DomCrawler\Field\FormField;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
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

//        $availableFields = $this->configureFields(Crud::PAGE_INDEX);
//        $fieldChoices = [];
//        foreach($availableFields as $field)
//        {
//            if(!$field instanceof FormField)
//            {
//                /** @var FieldDto $fieldDto */
//                $fieldDto = $field->getAsDto();
//                if($fieldDto->isDisplayedOn(Crud::PAGE_INDEX))
//                {
//                    $label = $fieldDto->getLabel() ?: $this->humanize($fieldDto->getProperty());
//                    $fieldChoices[$label] = $fieldDto->getProperty();
//                }
//            }
//        }
        $form = $this->createFormBuilder()
            ->add('pageSize', IntegerType::class, [
                'label' => 'config_form.pageSize',
                'translation_domain' => 'KikwikEasyAdminUtilsBundle',
                'data' => $context->getCrud()->getPaginator()->getPageSize(),
            ])
//            ->add('indexFields', ChoiceType::class, [
//                'label' => 'config_form.indexFields',
//                'choices' => $fieldChoices,
//                'multiple' => true,
//                'expanded' => true,
//                'translation_domain' => 'KikwikEasyAdminUtilsBundle',
////                'data' => $user->getAdminConfigIndexFields($controllerFqcn) ?? $this->getIndexFields(),
//            ])
            ->add('reset', SubmitType::class,['label'=>'config_form.reset','attr' => ['class' => 'btn btn-secondary'], 'translation_domain' => 'KikwikEasyAdminUtilsBundle'])
            ->add('save', SubmitType::class,['label'=>'config_form.save','attr' => ['class' => 'btn btn-primary'], 'translation_domain' => 'KikwikEasyAdminUtilsBundle'])
            ->getForm();
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid())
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

    private function humanize(string $input): string
    {
        // Sostituisci i punti con " - "
        $replaced = str_replace('.', ' - ', $input);
        // Aggiungi spazi alle parole in camelCase
        $spaced = preg_replace('/(?<!^)([A-Z])/', ' $1', $replaced);
        // Converti la stringa in formato con le prime lettere maiuscole
        return ucwords($spaced);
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