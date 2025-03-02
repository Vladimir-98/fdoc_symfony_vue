<?php


namespace App\Model\Form;

use OpenApi\Annotations as OA;

class Choice
{
    /**
     * @OA\Property(type="string", default="Option name")
     *
     * @var string
     */
    public string $label;

    /**
     * @OA\Property(type="string", default="1")
     *
     * @var string
     */
    public string $value;

    public function __construct(string $label, string $value)
    {
        $this->label = $label;
        $this->value = $value;
    }

}