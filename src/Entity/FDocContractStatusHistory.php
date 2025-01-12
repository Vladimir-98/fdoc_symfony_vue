<?php

namespace App\Entity;

use App\Repository\FDocContractStatusHistoryRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=FDocContractStatusHistoryRepository::class)
 */
class FDocContractStatusHistory
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\ManyToOne(targetEntity=FDocContract::class)
     */
    private $contract;

    /**
     * @ORM\ManyToOne(targetEntity=FDocContractStatus::class)
     */
    private $oldStatus;

    /**
     * @ORM\ManyToOne(targetEntity=FDocContractStatus::class)
     */
    private $newStatus;

    /**
     * @ORM\Column(type="datetime")
     */
    private $changedAt;

    public function __construct()
    {
        $this->changedAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getContract(): ?FDocContract
    {
        return $this->contract;
    }

    public function setContract(?FDocContract $contract): self
    {
        $this->contract = $contract;

        return $this;
    }

    public function getOldStatus(): ?FDocContractStatus
    {
        return $this->oldStatus;
    }

    public function setOldStatus(?FDocContractStatus $status): self
    {
        $this->oldStatus = $status;

        return $this;
    }

    public function getNewStatus(): ?FDocContractStatus
    {
        return $this->oldStatus;
    }

    public function setNewStatus(?FDocContractStatus $status): self
    {
        $this->newStatus = $status;

        return $this;
    }

    public function getChangedAt(): ?\DateTimeInterface
    {
        return $this->changedAt;
    }

    public function setChangedAt(\DateTimeInterface $changedAt): self
    {
        $this->changedAt = $changedAt;

        return $this;
    }
}
