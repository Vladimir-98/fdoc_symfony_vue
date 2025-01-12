<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

/**
 * @ORM\Entity(repositoryClass=UserRepository::class)
 * @ORM\Table(name="`user`")
 * @UniqueEntity(fields="email", message="Этот email уже используется")
 */
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private ?int $id = null;

    /**
     * @ORM\Column(type="string", length=180, unique=true)
     */
    private ?string $email = null;

    /**
     * @ORM\Column(type="json")
     */
    private array $roles = [];

    /**
     * @var string The hashed password
     *
     * @ORM\Column(type="string")
     */
    private ?string $password = null;

    /**
     * @ORM\OneToMany(targetEntity=FDocContract::class, mappedBy="userCategory")
     */
    private $fDocContracts;

    /**
     * @ORM\OneToOne(targetEntity=FDoc::class, mappedBy="user", cascade={"persist", "remove"})
     */
    private $fDoc;

    /**
     * @ORM\Column(type="string", nullable=true)
     */
    private $apiToken;

    public function __construct()
    {
        $this->fDocContracts = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFDoc(): ?FDoc
    {
        return $this->fDoc;
    }

    public function setFDoc(?FDoc $fDoc): self
    {
        // unset the owning side of the relation if necessary
        if ($fDoc === null && $this->fDoc !== null) {
            $this->fDoc->setUser(null);
        }

        // set the owning side of the relation if necessary
        if ($fDoc !== null && $fDoc->getUser() !== $this) {
            $fDoc->setUser($this);
        }

        $this->fDoc = $fDoc;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @deprecated since Symfony 5.3, use getUserIdentifier instead
     */
    public function getUsername(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Returning a salt is only needed, if you are not using a modern
     * hashing algorithm (e.g. bcrypt or sodium) in your security.yaml.
     *
     * @see UserInterface
     */
    public function getSalt(): ?string
    {
        return null;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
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
            $fDocContract->setResponsibleEmployee($this);
        }

        return $this;
    }

    public function removeFDocContract(FDocContract $fDocContract): self
    {
        if ($this->fDocContracts->removeElement($fDocContract)) {
            // set the owning side to null (unless already changed)
            if ($fDocContract->getResponsibleEmployee() === $this) {
                $fDocContract->setResponsibleEmployee(null);
            }
        }

        return $this;
    }

    public function getApiToken(): ?string
    {
        return $this->apiToken;
    }

    public function setApiToken(string $apiToken): self
    {
        $this->apiToken = $apiToken;

        return $this;
    }

    /**
     * @return bool
     */
    public function isAdmin(): bool
    {
        return in_array('ROLE_ADMIN', $this->getRoles());
    }

}
