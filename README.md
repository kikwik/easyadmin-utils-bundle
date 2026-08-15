KikwikEasyAdminUtilsBundle
==========================

Utility for easycorp/easyadmin-bundle v5.x: Dynamic Paginator Page Size

Features
--------

- PaginatorPageSize can be choosen by the user per controller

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
-----

Extends your EasyAdmin crud controller from `AbstractConfigurableCrudController` and call parent methods 
in `configureCrud`, and `configureActions`.
In case you need some services inside the controller remember to call the parent constructor with the `CrudConfiguration` parameter 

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
}
```