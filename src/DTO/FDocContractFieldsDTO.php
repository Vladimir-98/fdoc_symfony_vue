<?php

namespace App\DTO;

use OpenApi\Annotations as OA;
use App\Validator\Constraints\NotBlankStrict;
use App\Validator\Constraints\UniqueFDocUserId;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Type;
use Symfony\Component\Validator\Constraints\Valid;

class FDocContractFieldsDTO
{
    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string", default="1")
     */
    public mixed $template;

    /**
     * @NotBlankStrict
     * @Valid
     */
    public ClientDTO $client;

    /**
     * @return mixed
     */
    public function getTemplate(): mixed
    {
        return $this->template;
    }

    /**
     * @param mixed $template
     * @return FDocContractFieldsDTO
     */
    public function setTemplate(mixed $template): self
    {
        $this->template = $template;

        return $this;
    }

    /**
     * @return ClientDTO
     */
    public function getClient(): ClientDTO
    {
        return $this->client;
    }

    /**
     * @param ClientDTO $client
     * @return FDocContractFieldsDTO
     */
    public function setClient(ClientDTO $client): self
    {
        $this->client = $client;

        return $this;
    }
}
