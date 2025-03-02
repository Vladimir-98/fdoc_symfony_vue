<?php


namespace App\Model\Form;

use OpenApi\Annotations as OA;

class FormField
{
    /**
     * @OA\Property(type="string", default="text|number|choice")
     *
     * @var string
     */
    public string $type;

    /**
     * @var bool
     */
    public bool $required = false;

    /**
     * @OA\Property(type="string", default="item_name")
     *
     * @var string
     */
    public string $id;

    /**
     * @var array
     */
    public array $attr = [];

    /**
     * @var ?string
     */
    public ?string $help = null;

    /**
     * @OA\Property(type="string", default="Name")
     *
     * @var ?string
     */
    public ?string $label = '';

    /**
     * @OA\Property(type="string", default="item[name]")
     *
     * @var ?string
     */
    public ?string $name = '';

    /**
     * @var ?string
     */
    public ?string $value = '';

    /**
     * @var bool
     */
    public bool $disabled = false;

    /**
     * @var Choice []|bool|array
     */
    public bool|array|Choice $choices;

    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @param string $type
     * @return FormField
     */
    public function setType(string $type): self
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return bool
     */
    public function isRequired(): bool
    {
        return $this->required;
    }

    /**
     * @param bool $required
     * @return FormField
     */
    public function setRequired(bool $required): self
    {
        $this->required = $required;

        return $this;

    }

    /**
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * @param string $id
     * @return FormField
     */
    public function setId(string $id): self
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return array
     */
    public function getAttr(): array
    {
        return $this->attr;
    }

    /**
     * @param $attr
     * @return FormField
     */
    public function setAttr($attr): self
    {
        $this->attr = $attr;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getHelp(): ?string
    {
        return $this->help;
    }

    /**
     * @param string|null $help
     * @return FormField
     */
    public function setHelp(?string $help): self
    {
        $this->help = $help;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getLabel(): ?string
    {
        return $this->label;
    }

    /**
     * @param string|null $label
     * @return FormField
     */
    public function setLabel(?string $label): self
    {
        $this->label = $label;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * @param string|null $name
     *
     * @return FormField
     */
    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getValue(): ?string
    {
        return $this->value;
    }

    /**
     * @param string|null $value
     * @return FormField
     */
    public function setValue(?string $value): self
    {
        $this->value = $value;

        return $this;
    }

    /**
     * @return bool
     */
    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    /**
     * @param bool $disabled
     * @return FormField
     */
    public function setDisabled(bool $disabled): self
    {
        $this->disabled = $disabled;

        return $this;
    }

    /**
     * @return Choice[]|array|bool
     */
    public function getChoices(): array|bool|Choice
    {
        return $this->choices;
    }

    /**
     * @param Choice[]|array|bool $choices
     * @return FormField
     */
    public function setChoices(array|bool|Choice $choices): self
    {
        $this->choices = $choices;

        return $this;
    }

}