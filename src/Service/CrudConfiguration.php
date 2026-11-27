<?php

namespace Kikwik\EasyAdminUtilsBundle\Service;

use Doctrine\Persistence\ManagerRegistry;
use Kikwik\EasyAdminUtilsBundle\User\EasyAdminConfigurableUserInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RequestStack;

class CrudConfiguration
{
    const SESSION_KEY = 'kikwik_easyadmin_utils';

    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly Security $security,
        private readonly ManagerRegistry $doctrine
    )
    {
    }


    public function getPageSizeFor(string $controllerFqcn): ?int
    {
        return $this->getConfigFor($controllerFqcn)['pageSize'] ?? null;
    }

    public function getIndexFieldsFor(string $controllerFqcn): array
    {
        return $this->getConfigFor($controllerFqcn)['indexFields'] ?? [];
    }



    public function getConfigFor(string $controllerFqcn): array
    {
        $allCconfig = $this->readAllConfig();
        return $allCconfig[$controllerFqcn] ?? [];
    }

    public function setConfigFor(string $controllerFqcn, array $controllerConfig): void
    {
        $allConfig = $this->readAllConfig();
        $allConfig[$controllerFqcn] = $controllerConfig;
        $this->saveAllConfig($allConfig);
    }

    public function resetConfigFor(string $controllerFqcn): void
    {
        $allConfig = $this->readAllConfig();
        unset($allConfig[$controllerFqcn]);
        $this->saveAllConfig($allConfig);
    }


    private function readAllConfig(): array
    {
        $user = $this->security->getUser();
        if($user && $user instanceof EasyAdminConfigurableUserInterface)
        {
            return $user->getEasyAdminConfiguration() ?? [];
        }
        else
        {
            return $this->requestStack->getSession()->get(self::SESSION_KEY, []);
        }
    }

    private function saveAllConfig(array $value): void
    {
        $user = $this->security->getUser();
        if($user && $user instanceof EasyAdminConfigurableUserInterface)
        {
            $user->setEasyAdminConfiguration($value);

            $manager = $this->doctrine->getManagerForClass($user::class);
            if ($manager === null) {
                throw new \LogicException(sprintf(
                    'No Doctrine manager found for class "%s".',
                    $user::class
                ));
            }
            $manager->persist($user);
            $manager->flush();
        }
        else
        {
            $this->requestStack->getSession()->set(self::SESSION_KEY, $value);
        }
    }

}