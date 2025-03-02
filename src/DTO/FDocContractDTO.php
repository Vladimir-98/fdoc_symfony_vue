<?php

namespace App\DTO;

use App\Validator\Constraints\NotBlankStrict;
use Symfony\Component\Validator\Constraints\Valid;

class FDocContractDTO extends RequestBodyDTO
{
    /**
     * @var FDocContractFieldsDTO
     * @NotBlankStrict
     * @Valid
     */
    public FDocContractFieldsDTO $f_doc_contract;

    /**
     * @return FDocContractFieldsDTO
     */
    public function getFDocContract(): FDocContractFieldsDTO
    {
        return $this->f_doc_contract;
    }

    /**
     * @param FDocContractFieldsDTO $f_doc_contract
     * @return FDocContractDTO
     */
    public function setFDocContract(FDocContractFieldsDTO $f_doc_contract): self
    {
        $this->f_doc_contract = $f_doc_contract;

        return $this;
    }

}
