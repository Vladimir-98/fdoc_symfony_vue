<?php

namespace App\DTO;

use App\Validator\Constraints\NotBlankStrict;
use Symfony\Component\Validator\Constraints\Valid;

class FDocTemplateDTO extends RequestBodyDTO
{
    /**
     * @var FDocTemplateFieldsDTO
     * @NotBlankStrict
     * @Valid
     */
    public FDocTemplateFieldsDTO $f_doc_template;

    /**
     * @return FDocTemplateFieldsDTO
     */
    public function getFDocTemplate(): FDocTemplateFieldsDTO
    {
        return $this->f_doc_template;
    }

    /**
     * @param FDocTemplateFieldsDTO $f_doc_template
     * @return FDocTemplateDTO
     */
    public function setFDocTemplate(FDocTemplateFieldsDTO $f_doc_template): self
    {
        $this->f_doc_template = $f_doc_template;

        return $this;
    }
}
