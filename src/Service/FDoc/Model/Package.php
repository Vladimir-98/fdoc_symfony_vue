<?php

namespace App\Service\FDoc\Model;

class Package extends BaseModel
{
    private string $id;

    private string $name;

    private bool $operatorAutoSign = true;

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): self
    {
        $this->id = $id;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function isOperatorAutoSign(): bool
    {
        return $this->operatorAutoSign;
    }

    public function setOperatorAutoSign(bool $operatorAutoSign): self
    {
        $this->operatorAutoSign = $operatorAutoSign;

        return $this;
    }

}