<?php

namespace Kikwik\EasyAdminUtilsBundle\User;

use Doctrine\ORM\Mapping as ORM;

trait EsayAdminConfigurableUserTrait
{
    #[ORM\Column(nullable: true)]
    private ?array $easyAdminConfiguration = [];

    public function getEasyAdminConfiguration(): ?array
    {
        return $this->easyAdminConfiguration;
    }

    public function setEasyAdminConfiguration(?array $easyAdminConfiguration): static
    {
        $this->easyAdminConfiguration = $easyAdminConfiguration;
        return $this;
    }


}