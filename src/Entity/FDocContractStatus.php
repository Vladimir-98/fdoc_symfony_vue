<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use App\Repository\FDocContractStatusRepository;
use Doctrine\Common\Collections\ArrayCollection;

/**
 * @ORM\Entity(repositoryClass=FDocContractStatusRepository::class)
 */
class FDocContractStatus
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $name;

    /**
     * @ORM\Column(type="boolean", options={"default": 0})
     */
    private $isRemoved = false;

    /**
     * @ORM\OneToMany(targetEntity=FDocContract::class, mappedBy="status")
     */
    private $fDocContracts;

    public function __construct()
    {
        $this->fDocContracts = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function isRemoved(): ?bool
    {
        return $this->isRemoved;
    }

    public function setIsRemoved(bool $isRemoved): self
    {
        $this->isRemoved = $isRemoved;

        return $this;
    }

    /**
     * @return Collection
     */
    public function getFDocContracts(): Collection
    {
        return $this->fDocContracts;
    }

    public function addFDocContract(FDocContract $fDocContract): self
    {
        if (!$this->fDocContracts->contains($fDocContract)) {
            $this->fDocContracts[] = $fDocContract;
            $fDocContract->setStatus($this);
        }

        return $this;
    }

    public function removeFDocContract(FDocContract $fDocContract): self
    {
        if ($this->fDocContracts->removeElement($fDocContract)) {
            // set the owning side to null (unless already changed)
            if ($fDocContract->getStatus() === $this) {
                $fDocContract->setStatus(null);
            }
        }

        return $this;
    }

}
