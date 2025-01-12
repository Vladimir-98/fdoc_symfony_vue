<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use App\Repository\FDocContractRepository;

/**
 * @ORM\Entity(repositoryClass=FDocContractRepository::class)
 */
class FDocContract
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $contractNumber;


    /**
     * @ORM\OneToOne(targetEntity=FDocClientField::class, cascade={"persist", "remove"}, fetch="EAGER")
     */
    private $client;

    /**
     * @ORM\ManyToOne(targetEntity=FDocContractStatus::class, inversedBy="fDocContracts")
     */
    private $status;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $createdAt;

    /**
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="fDocContracts")
     */
    private $responsibleEmployee;


    /**
     * @ORM\ManyToOne(targetEntity=FDocTemplate::class, inversedBy="fDocContracts")
     */
    private $template;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $signedContractLink;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getContractNumber(): ?string
    {
        return $this->contractNumber;
    }

    public function setContractNumber(string $contractNumber): self
    {
        $this->contractNumber = $contractNumber;

        return $this;
    }

    public function getClient(): ?FDocClientField
    {
        return $this->client;
    }

    public function setClient(?FDocClientField $client): self
    {
        $this->client = $client;

        return $this;
    }

    public function getStatus(): ?FDocContractStatus
    {
        return $this->status;
    }

    public function setStatus(?FDocContractStatus $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeInterface $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getResponsibleEmployee(): ?User
    {
        return $this->responsibleEmployee;
    }

    public function setResponsibleEmployee(?User $responsibleEmployee): self
    {
        $this->responsibleEmployee = $responsibleEmployee;

        return $this;
    }

    public function getTemplate(): ?FDocTemplate
    {
        return $this->template;
    }

    public function setTemplate(?FDocTemplate $template): self
    {
        $this->template = $template;

        return $this;
    }

    public function getSignedContractLink(): ?string
    {
        return $this->signedContractLink;
    }

    public function setSignedContractLink(?string $signedContractLink): self
    {
        $this->signedContractLink = $signedContractLink;

        return $this;
    }

}
