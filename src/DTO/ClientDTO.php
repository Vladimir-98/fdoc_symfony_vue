<?php

namespace App\DTO;

use App\Validator\Constraints\NotBlankStrict;
use OpenApi\Annotations as OA;
use Symfony\Component\Validator\Constraints\Type;

class ClientDTO
{
    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $propertyType;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $firstName;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $lastName;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $middleName;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $birthDate;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $passportSeriesNumber;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $passportIssuedDate;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $passportDepartmentCode;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $passportIssuedBy;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $registrationAddress;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $phoneNumber;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $email;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $cadastralNumber;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $objectAddress;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $landCadastralNumber;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $propertyCost;

    /**
     * @NotBlankStrict
     * @Type("string")
     *
     * @OA\Property(type="string")
     */
    public mixed $commissionCost;

    /**
     * @return mixed
     */
    public function getPropertyType(): mixed
    {
        return $this->propertyType;
    }

    /**
     * @param mixed $propertyType
     * @return ClientDTO
     */
    public function setPropertyType(mixed $propertyType): self
    {
        $this->propertyType = $propertyType;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getFirstName(): mixed
    {
        return $this->firstName;
    }

    /**
     * @param mixed $firstName
     * @return ClientDTO
     */
    public function setFirstName(mixed $firstName): self
    {
        $this->firstName = $firstName;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getLastName(): mixed
    {
        return $this->lastName;
    }

    /**
     * @param mixed $lastName
     * @return ClientDTO
     */
    public function setLastName(mixed $lastName): self
    {
        $this->lastName = $lastName;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getMiddleName(): mixed
    {
        return $this->middleName;
    }

    /**
     * @param mixed $middleName
     * @return ClientDTO
     */
    public function setMiddleName(mixed $middleName): self
    {
        $this->middleName = $middleName;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getBirthDate(): mixed
    {
        return $this->birthDate;
    }

    /**
     * @param mixed $birthDate
     * @return ClientDTO
     */
    public function setBirthDate(mixed $birthDate): self
    {
        $this->birthDate = $birthDate;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getPassportSeriesNumber(): mixed
    {
        return $this->passportSeriesNumber;
    }

    /**
     * @param mixed $passportSeriesNumber
     * @return ClientDTO
     */
    public function setPassportSeriesNumber(mixed $passportSeriesNumber): self
    {
        $this->passportSeriesNumber = $passportSeriesNumber;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getPassportIssuedDate(): mixed
    {
        return $this->passportIssuedDate;
    }

    /**
     * @param mixed $passportIssuedDate
     * @return ClientDTO
     */
    public function setPassportIssuedDate(mixed $passportIssuedDate): self
    {
        $this->passportIssuedDate = $passportIssuedDate;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getPassportDepartmentCode(): mixed
    {
        return $this->passportDepartmentCode;
    }

    /**
     * @param mixed $passportDepartmentCode
     * @return ClientDTO
     */
    public function setPassportDepartmentCode(mixed $passportDepartmentCode): self
    {
        $this->passportDepartmentCode = $passportDepartmentCode;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getPassportIssuedBy(): mixed
    {
        return $this->passportIssuedBy;
    }

    /**
     * @param mixed $passportIssuedBy
     * @return ClientDTO
     */
    public function setPassportIssuedBy(mixed $passportIssuedBy): self
    {
        $this->passportIssuedBy = $passportIssuedBy;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getRegistrationAddress(): mixed
    {
        return $this->registrationAddress;
    }

    /**
     * @param mixed $registrationAddress
     * @return ClientDTO
     */
    public function setRegistrationAddress(mixed $registrationAddress): self
    {
        $this->registrationAddress = $registrationAddress;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getPhoneNumber(): mixed
    {
        return $this->phoneNumber;
    }

    /**
     * @param mixed $phoneNumber
     * @return ClientDTO
     */
    public function setPhoneNumber(mixed $phoneNumber): self
    {
        $this->phoneNumber = $phoneNumber;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getEmail(): mixed
    {
        return $this->email;
    }

    /**
     * @param mixed $email
     * @return ClientDTO
     */
    public function setEmail(mixed $email): self
    {
        $this->email = $email;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getCadastralNumber(): mixed
    {
        return $this->cadastralNumber;
    }

    /**
     * @param mixed $cadastralNumber
     */
    public function setCadastralNumber(mixed $cadastralNumber): self
    {
        $this->cadastralNumber = $cadastralNumber;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getObjectAddress(): mixed
    {
        return $this->objectAddress;
    }

    /**
     * @param mixed $objectAddress
     */
    public function setObjectAddress(mixed $objectAddress): self
    {
        $this->objectAddress = $objectAddress;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getLandCadastralNumber(): mixed
    {
        return $this->landCadastralNumber;
    }

    /**
     * @param mixed $landCadastralNumber
     */
    public function setLandCadastralNumber(mixed $landCadastralNumber): self
    {
        $this->landCadastralNumber = $landCadastralNumber;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getPropertyCost(): mixed
    {
        return $this->propertyCost;
    }

    /**
     * @param mixed $propertyCost
     */
    public function setPropertyCost(mixed $propertyCost): self
    {
        $this->propertyCost = $propertyCost;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getCommissionCost(): mixed
    {
        return $this->commissionCost;
    }

    /**
     * @param mixed $commissionCost
     */
    public function setCommissionCost(mixed $commissionCost): self
    {
        $this->commissionCost = $commissionCost;

        return $this;
    }
}
//        "f_doc_contract" => array:3 [
//        "template" => "1"
//    "client" => array:17 [
//        "propertyType" => "Квартира"
//      "firstName" => "Chaim"
//      "lastName" => "Molina"
//      "middleName" => "Uta Harding"
//      "birthDate" => "2007-02-08"
//      "passportSeriesNumber" => "641"
//      "passportIssuedDate" => "1982-03-09"
//      "passportDepartmentCode" => "Voluptatibus ad est"
//      "passportIssuedBy" => "Consequatur ut sit "
//      "registrationAddress" => "Illum tempora qui l"
//      "phoneNumber" => "+1 (691) 131-1682"
//      "email" => "puxukoja@mailinator.com"
//      "cadastralNumber" => "713"
//      "objectAddress" => "Quam nulla tempor do"
//      "landCadastralNumber" => "995"
//      "propertyCost" => "Et ex accusantium no"
//      "commissionCost" => "Anim exercitation co"
//    ]
//    "_token" => "740ad8964cd583bbe278.EzNlR0xOV5B9kdixoeH6RI5nPfQxXJ9_LgQTYrGVZyE.W3cVNB98Itkso-Dbz9HPK8lTTqsINOYgSnRSDdPjBEsrRw0xOx4a9A_f6A"
//  ]