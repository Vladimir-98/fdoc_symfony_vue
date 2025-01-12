<?php

namespace App\Service\FDoc\Model;

class Document extends BaseModel
{
    private string $id;

    private string $name;

    private string $file;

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
        $this->name = $name . '.pdf';

        return $this;
    }

    public function getFile(): string
    {
        return $this->file;
    }

    public function setFile(string $file): self
    {
        $this->checkedBase64($file);

        $this->file = $file;

        return $this;
    }

}