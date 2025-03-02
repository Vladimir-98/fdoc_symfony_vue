<?php

namespace App\DTO;

use OpenApi\Annotations as OA;
use App\Validator\Constraints\NotBlankStrict;
use Symfony\Component\Validator\Constraints\Type;
use Symfony\Component\Validator\Constraints\NotBlank;

class FDocTemplateFieldsDTO
{
    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $name;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string", default="1")
     */
    public mixed $parent;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $template;

    /**
     * @NotBlank
     * @Type("string")
     *
     * @OA\Property(type="string", default="0")
     */
    public mixed $isRemoved;

    /**
     * @return mixed
     */
    public function getName(): mixed
    {
        return $this->name;
    }

    /**
     * @param mixed $name
     * @return FDocTemplateFieldsDTO
     */
    public function setName(mixed $name): self
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getParent(): mixed
    {
        return $this->parent;
    }

    /**
     * @param mixed $parent
     * @return FDocTemplateFieldsDTO
     */
    public function setParent(mixed $parent): self
    {
        $this->parent = $parent;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getTemplate(): mixed
    {
        return $this->template;
    }

    /**
     * @param mixed $template
     * @return FDocTemplateFieldsDTO
     */
    public function setTemplate(mixed $template): self
    {
        $this->template = $template;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getIsRemoved(): mixed
    {
        return $this->isRemoved;
    }

    /**
     * @param mixed $isRemoved
     * @return FDocTemplateFieldsDTO
     */
    public function setIsRemoved(mixed $isRemoved): self
    {
        $this->isRemoved = $isRemoved;

        return $this;
    }
}
