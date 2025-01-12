<?php

namespace App\Request;

use Symfony\Component\Validator\Constraints\NotBlank;

class FDocFieldsRequest
{
    #[NotBlank]
    private string $login;

    #[NotBlank]
    private string $user;

    public function getLogin(): string
    {
        return $this->login;
    }

    public function setLogin(string $login): self
    {
        $this->login = $login;

        return $this;
    }

    /**
     * @return string
     */
    public function getUser(): string
    {
        return $this->user;
    }

    /**
     * @param string $user
     */
    public function setUser(string $user): self
    {
        $this->user = $user;

        return $this;
    }

}