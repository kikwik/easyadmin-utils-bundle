<?php

namespace Kikwik\EasyAdminUtilsBundle\Service;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

class CrudConfiguration
{
    const SESSION_KEY = 'kikwik_easyadmin_utils';

    public function __construct(
        private RequestStack $requestStack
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
        return $this->requestStack->getSession()->get(self::SESSION_KEY, []);
    }

    private function saveAllConfig(array $value): void
    {
        $this->requestStack->getSession()->set(self::SESSION_KEY, $value);
    }

}