<?php

namespace App\DTO;

use App\Validator\Constraints\NotBlankStrict;
use Symfony\Component\Validator\Constraints\Valid;

class LoginDTO extends RequestBodyDTO
{
    /**
     * @var LoginFieldsDTO
     * @NotBlankStrict
     * @Valid
     */
    public LoginFieldsDTO $login;

    /**
     * @return LoginFieldsDTO
     */
    public function getLogin(): LoginFieldsDTO
    {
        return $this->login;
    }

    /**
     * @param LoginFieldsDTO $login
     * @return LoginDTO
     */
    public function setLogin(LoginFieldsDTO $login): self
    {
        $this->login = $login;

        return $this;
    }

}