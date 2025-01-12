<?php

namespace App\Request;

use Symfony\Component\Validator\Constraints\NotBlank;

class FDocRequest
{
    /**
     * @var FDocFieldsRequest
     */
    #[NotBlank]
    private FDocFieldsRequest $f_doc;

    /**
     * @return FDocFieldsRequest
     */
    public function getFDoc(): object
    {
        return $this->f_doc;
    }

    /**
     * @param FDocFieldsRequest $f_doc
     * @return FDocRequest
     */
    public function setFDoc(FDocFieldsRequest $f_doc): self
    {
        $this->f_doc = $f_doc;

        return $this;
    }

}