<?php

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Kikwik\EasyAdminUtilsBundle\Service\CrudConfiguration;

return static function (ContainerConfigurator $container) {
    $container->services()
        ->set('kikwik_easyadmin_utils.service.crud_configuration', CrudConfiguration::class)
        ->args([
            service('request_stack'),
            service('security.helper'),
            service('doctrine')
        ])
        ->alias(CrudConfiguration::class, 'kikwik_easyadmin_utils.service.crud_configuration')
    ;
};