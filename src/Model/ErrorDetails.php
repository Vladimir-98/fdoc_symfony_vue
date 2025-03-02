<?php


namespace App\Model;


use OpenApi\Annotations as OA;

class ErrorDetails
{
    /**
     * @OA\Property(type="string", default="field_name")
     *
     * @var string
     */
    public string $field;

    /**
     * @OA\Property(type="string", default="This value should not be blank")
     *
     * @var string
     */
    public string $message;

    /**
     * @return string
     */
    public function getField(): string
    {
        return $this->field;
    }

    /**
     * @param string $field
     * @return ErrorDetails
     */
    public function setField(string $field): self
    {
        $this->field = $field;

        return $this;
    }

    /**
     * @return string
     */
    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * @param string $message
     * @return ErrorDetails
     */
    public function setMessage(string $message): self
    {
        $this->message = $message;

        return $this;
    }

}