<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use App\Repository\FDocClientFieldRepository;

/**
 * @ORM\Entity(repositoryClass=FDocClientFieldRepository::class)
 */
class FDocClientField
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=50, nullable=true)
     */
    private $propertyType;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $firstName;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $lastName;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $middleName;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $birthDate;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $passportSeriesNumber;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $passportIssuedDate;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $passportDepartmentCode;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $passportIssuedBy;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $registrationAddress;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $phoneNumber;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $email;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $objectAddress;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $cadastralNumber;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $landCadastralNumber;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $propertyCost;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $commissionCost;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPropertyType(): ?string
    {
        return $this->propertyType;
    }

    public function setPropertyType(?string $propertyType): self
    {
        $this->propertyType = $propertyType;

        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): self
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): self
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getMiddleName(): ?string
    {
        return $this->middleName;
    }

    public function setMiddleName(?string $middleName): self
    {
        $this->middleName = $middleName;

        return $this;
    }

    public function getBirthDate(): ?\DateTimeInterface
    {
        return $this->birthDate;
    }

    public function setBirthDate(?\DateTimeInterface $birthDate): self
    {
        $this->birthDate = $birthDate;

        return $this;
    }

    public function getPassportSeriesNumber(): ?string
    {
        return $this->passportSeriesNumber;
    }

    public function setPassportSeriesNumber(?string $passportSeriesNumber): self
    {
        $this->passportSeriesNumber = $passportSeriesNumber;

        return $this;
    }

    public function getPassportIssuedDate(): ?\DateTimeInterface
    {
        return $this->passportIssuedDate;
    }

    public function setPassportIssuedDate(?\DateTimeInterface $passportIssuedDate): self
    {
        $this->passportIssuedDate = $passportIssuedDate;

        return $this;
    }

    public function getPassportDepartmentCode(): ?string
    {
        return $this->passportDepartmentCode;
    }

    public function setPassportDepartmentCode(?string $passportDepartmentCode): self
    {
        $this->passportDepartmentCode = $passportDepartmentCode;

        return $this;
    }

    public function getPassportIssuedBy(): ?string
    {
        return $this->passportIssuedBy;
    }

    public function setPassportIssuedBy(?string $passportIssuedBy): self
    {
        $this->passportIssuedBy = $passportIssuedBy;

        return $this;
    }

    public function getRegistrationAddress(): ?string
    {
        return $this->registrationAddress;
    }

    public function setRegistrationAddress(?string $registrationAddress): self
    {
        $this->registrationAddress = $registrationAddress;

        return $this;
    }

    public function getPhoneNumber(): ?string
    {
        return $this->phoneNumber;
    }

    public function setPhoneNumber(?string $phoneNumber): self
    {
        $this->phoneNumber = $phoneNumber;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getObjectAddress(): ?string
    {
        return $this->objectAddress;
    }

    public function setObjectAddress(?string $objectAddress): self
    {
        $this->objectAddress = $objectAddress;

        return $this;
    }

    public function getCadastralNumber(): ?string
    {
        return $this->cadastralNumber;
    }

    public function setCadastralNumber(?string $cadastralNumber): self
    {
        $this->cadastralNumber = $cadastralNumber;

        return $this;
    }

    public function getLandCadastralNumber(): ?string
    {
        return $this->landCadastralNumber;
    }

    public function setLandCadastralNumber(?string $landCadastralNumber): self
    {
        $this->landCadastralNumber = $landCadastralNumber;
        return $this;
    }

    public function getPropertyCost(): ?string
    {
        return $this->propertyCost;
    }

    public function setPropertyCost(?string $propertyCost): self
    {
        $this->propertyCost = $propertyCost;

        return $this;
    }

    public function getCommissionCost(): ?string
    {
        return $this->commissionCost;
    }

    public function setCommissionCost(string $commissionCost): self
    {
        $this->commissionCost = $commissionCost;

        return $this;
    }
}
