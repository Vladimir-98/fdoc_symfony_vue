<?php

namespace App\DTO;

use OpenApi\Annotations as OA;
use App\Validator\Constraints\LoginValid;
use App\Validator\Constraints\NotBlankStrict;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Type;

class LoginFieldsDTO
{
    /**
     * @NotBlankStrict
     * @Email
     * @LoginValid
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $email;

    /**
     * @NotBlankStrict
     * @LoginValid
     *
     * @OA\Property(type="string")
     */
    public mixed $password;

    /**
     * @return mixed
     */
    public function getEmail(): mixed
    {
        return $this->email;
    }

    /**
     * @param $email
     * @return LoginFieldsDTO
     */
    public function setEmail(mixed $email): self
    {
        $this->email = $email;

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
     * @param $password
     * @return LoginFieldsDTO
     */
    public function setPassword(mixed $password): self
    {
        $this->password = $password;

        return $this;
    }

}