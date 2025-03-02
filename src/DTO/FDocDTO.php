<?php

namespace App\DTO;

use App\Validator\Constraints\NotBlankStrict;
use Symfony\Component\Validator\Constraints\Valid;

class FDocDTO extends RequestBodyDTO
{
    /**
     * @var FDocFieldsDTO
     * @NotBlankStrict
     * @Valid
     */
    public FDocFieldsDTO $f_doc;

    /**
     * @return FDocFieldsDTO
     */
    public function getFDoc(): FDocFieldsDTO
    {
        return $this->f_doc;
    }

    /**
     * @param FDocFieldsDTO $f_doc
     * @return FDocDTO
     */
    public function setFDoc(FDocFieldsDTO $f_doc): self
    {
        $this->f_doc = $f_doc;

        return $this;
    }
}
