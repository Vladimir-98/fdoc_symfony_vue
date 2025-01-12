<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\FDocTemplateRepository;

/**
 * @ORM\Entity(repositoryClass=FDocTemplateRepository::class)
 */
class FDocTemplate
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
     * @ORM\Column(type="text", nullable=true)
     */
    private $template;

    /**
     * @ORM\Column(type="datetime")
     */
    private $createdAt;

    /**
     * @ORM\Column(type="boolean", options={"default": 0})
     */
    private $isRemoved = false;

    /**
     * @ORM\OneToMany(targetEntity=FDocContract::class, mappedBy="template")
     */
    private $fDocContracts;

    /**
     * @ORM\ManyToOne(targetEntity=FDocTemplate::class, inversedBy="children")
     */
    private $parent;

    /**
     * @ORM\OneToMany(targetEntity=FDocTemplate::class, mappedBy="parent")
     */
    private $children;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
        $this->fDocContracts = new ArrayCollection();
        $this->children = new ArrayCollection();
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

    public function getTemplate(): ?string
    {
        return $this->template;
    }

    public function setTemplate(?string $template): self
    {
        $this->template = $template;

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
            $fDocContract->setTemplate($this);
        }

        return $this;
    }

    public function removeFDocContract(FDocContract $fDocContract): self
    {
        if ($this->fDocContracts->removeElement($fDocContract)) {
            // set the owning side to null (unless already changed)
            if ($fDocContract->getTemplate() === $this) {
                $fDocContract->setTemplate(null);
            }
        }

        return $this;
    }

    public function getParent(): ?self
    {
        return $this->parent;
    }

    public function setParent(?self $parent): self
    {
        $this->parent = $parent;

        return $this;
    }

    /**
     * @return Collection|self[]
     */
    public function getChildren(): Collection
    {
        return $this->children;
    }

    public function addChild(self $child): self
    {
        if (!$this->children->contains($child)) {
            $this->children[] = $child;
            $child->setParent($this);
        }

        return $this;
    }

    public function removeChild(self $child): self
    {
        if ($this->children->removeElement($child)) {
            // set the owning side to null (unless already changed)
            if ($child->getParent() === $this) {
                $child->setParent(null);
            }
        }

        return $this;
    }

}
