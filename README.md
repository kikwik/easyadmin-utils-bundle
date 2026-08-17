KikwikEasyAdminUtilsBundle
==========================

Utility for easycorp/easyadmin-bundle v5.x: 
Dynamic Paginator Page Size, Dynamic index fields, Relative time, Sticky header, Sticky footer

Features
--------

- **Dynamic Paginator Page Size**: Paginator page size can be choosen by the user per controller
- **Dynamic index fields**: Field shown on index page can be choosen by the user per controller
- **Relative time**: Add a tooltip with distance of time in words
- **Sticky header**: Table head can be stiky on top in the index pages
- **Sticky footer**: Footer with pagination can be sticky on bottom in the index pages

Installation
------------

Make sure Composer is installed globally, as explained in the
[installation chapter](https://getcomposer.org/doc/00-intro.md)
of the Composer documentation.

Open a command console, enter your project directory and execute:

```console
$ composer require kikwik/easyadmin-utils-bundle
```

Usage 
------

**Dynamic Paginator Page Size and Dynamic index fields**


- Extends your EasyAdmin crud controller from `AbstractConfigurableCrudController`
- call parent methods in `configureCrud`, and `configureActions`.
- DO NOT define `configureFields` method, instead define a `configureAvailableFields` with the same signature
- in case you need some services inside the controller remember to call the parent constructor with the `CrudConfiguration` parameter 

```php
namespace App\Controller\Admin;

use Kikwik\EasyAdminUtilsBundle\Controller\AbstractConfigurableCrudController;
use Kikwik\EasyAdminUtilsBundle\Service\CrudConfiguration;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class UserCrudController extends AbstractConfigurableCrudController
{
    public function __construct(
        private CrudConfiguration $crudConfiguration,
        private UserPasswordHasherInterface $userPasswordHasher,
        private UrlGeneratorInterface $urlGenerator,
    )
    {
        parent::__construct($crudConfiguration); // call the parent constructor
    }

    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud) // this will eventually set the $crud->setPaginatorPageSize()
            // set here your crud configuration
            ->setEntityLabelInPlural('Utenti')
            ->setEntityLabelInSingular(
                fn (?User $user, ?string $pageName) => $user ? sprintf('Utente %s', $user) : 'Utente'
            )
            ;
    }
    
    public function configureActions(Actions $actions): Actions
    {
        $impersonateAction = Action::new('impersonate', 'Imporsona', 'fa fa-user-secret')
            ->linkToUrl(function (?User $user) {
                return $this->urlGenerator->generate('app_home', ['_switch_user' => $user?->getUserIdentifier()]);
            })
        ;

        return parent::configureActions($actions) // this will add the "Configure" global action
            // add here your custom actions
            ->add(Crud::PAGE_INDEX, $impersonateAction)
            ->add(Crud::PAGE_DETAIL, $impersonateAction)
            ->setPermission('impersonate','ROLE_ALLOWED_TO_SWITCH')
            ;
    }
    
    public function configureAvailableFields(string $pageName): iterable
    {
        return [
            TextField::new('email'),
            TextField::new('plainPassword', 'Nuova Password')
                ->onlyOnForms()
                ->setFormType(RepeatedType::class)
                ->setFormTypeOptions([
                    'type' => PasswordType::class,
                    'required' => false,
                    'first_options' => ['label' => 'Nuova Password'],
                    'second_options' => ['label' => 'Conferma Password'],
                    'invalid_message' => 'Le password non coincidono.',
                ]),
            BooleanField::new('isEnabled'),
            
            IntegerField::new('loginCount')->hideOnForm(),
            DateTimeField::new('lastLoginAt')->hideOnForm(),
            TextField::new('lastLoginFromIp')->hideOnForm()->hideOnIndex(),
            DateTimeField::new('previousLoginAt')->hideOnForm(),
            TextField::new('previousFromIp')->hideOnForm()->hideOnIndex(),
        ];
    }
}
```


**Relative time, Sticky header and Sticky footer**

In you dashboard controller add these assets:

```php
namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;

class DashboardController extends AbstractDashboardController
{
    public function configureAssets(): Assets
    {
        return Assets::new()
            ->addJsFile('bundles/kikwikeasyadminutils/js/relative-time.js')
            ->addCssFile('bundles/kikwikeasyadminutils/css/index-sticky-header.css')
            ->addCssFile('bundles/kikwikeasyadminutils/css/index-sticky-footer.css')
            ;
    }
}
```

