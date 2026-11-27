<?php

namespace Kikwik\EasyAdminUtilsBundle\User;

interface EasyAdminConfigurableUserInterface
{
    public function getEasyAdminConfiguration(): ?array;

    public function setEasyAdminConfiguration(array $easyAdminConfiguration): static;
}