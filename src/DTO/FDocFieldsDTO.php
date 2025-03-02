<?php

namespace App\DTO;

use OpenApi\Annotations as OA;
use App\Validator\Constraints\NotBlankStrict;
use App\Validator\Constraints\UniqueFDocUserId;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Type;

class FDocFieldsDTO
{
    /**
     * @NotBlankStrict
     * @UniqueFDocUserId
     * @Type("string")
     *
     * @OA\Property(type="string", default="1")
     */
    public mixed $user;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $login;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $password;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $apiKey;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $app;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $bankBic;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $bankCorrespondentAccount;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $bankSettlementAccount;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $address;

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
    public function getUser(): mixed
    {
        return $this->user;
    }

    /**
     * @param mixed $user
     * @return FDocFieldsDTO
     */
    public function setUser(mixed $user): self
    {
        $this->user = $user;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getLogin(): mixed
    {
        return $this->login;
    }

    /**
     * @param mixed $login
     * @return FDocFieldsDTO
     */
    public function setLogin(mixed $login): self
    {
        $this->login = $login;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getPassword(): mixed
    {
        return $this->password;
    }

    /**
     * @param mixed $password
     * @return FDocFieldsDTO
     */
    public function setPassword(mixed $password): self
    {
        $this->password = $password;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getApiKey(): mixed
    {
        return $this->apiKey;
    }

    /**
     * @param mixed $apiKey
     * @return FDocFieldsDTO
     */
    public function setApiKey(mixed $apiKey): self
    {
        $this->apiKey = $apiKey;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getApp()
    {
        return $this->app;
    }

    /**
     * @param mixed $app
     * @return FDocFieldsDTO
     */
    public function setApp(mixed $app): self
    {
        $this->app = $app;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getBankBic(): mixed
    {
        return $this->bankBic;
    }

    /**
     * @param mixed $bankBic
     * @return FDocFieldsDTO
     */
    public function setBankBic(mixed $bankBic): self
    {
        $this->bankBic = $bankBic;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getBankCorrespondentAccount(): mixed
    {
        return $this->bankCorrespondentAccount;
    }

    /**
     * @param mixed $bankCorrespondentAccount
     * @return FDocFieldsDTO
     */
    public function setBankCorrespondentAccount(mixed $bankCorrespondentAccount): self
    {
        $this->bankCorrespondentAccount = $bankCorrespondentAccount;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getBankSettlementAccount(): mixed
    {
        return $this->bankSettlementAccount;
    }

    /**
     * @param mixed $bankSettlementAccount
     * @return $this
     */
    public function setBankSettlementAccount(mixed $bankSettlementAccount): self
    {
        $this->bankSettlementAccount = $bankSettlementAccount;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getAddress(): mixed
    {
        return $this->address;
    }

    /**
     * @param mixed $address
     * @return FDocFieldsDTO
     */
    public function setAddress(mixed $address): self
    {
        $this->address = $address;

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
     * @return FDocFieldsDTO
     */
    public function setIsRemoved(mixed $isRemoved): self
    {
        $this->isRemoved = $isRemoved;

        return $this;
    }
}
