<?php

namespace App\Entity;

use App\Repository\EmployeeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints;

#[ORM\Entity(repositoryClass: EmployeeRepository::class)]
#[UniqueEntity(fields: ['email'], message: 'Tento email již existuje.')]
class Employee
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Constraints\NotBlank]
    #[Constraints\Length(min: 1, max: 255)]
    private ?string $firstName = null;

    #[ORM\Column(length: 255)]
    #[Constraints\NotBlank]
    #[Constraints\Length(min: 1, max: 255)]
    private ?string $lastName = null;

    #[ORM\Column(length: 255, unique: true)]
    #[Constraints\NotBlank]
    #[Constraints\Email]
    private ?string $email = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Constraints\Regex([
        'pattern' => '/^\+420\d{9}$/',
        'message' => 'Zadejte telefonní číslo ve formátu +420123456789.',
    ])]
    private ?string $phone = null;

    #[ORM\Column]
    #[Constraints\NotBlank]
    #[Constraints\LessThanOrEqual('today')]
    private ?\DateTimeImmutable $birthDate = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $website = null;

    #[ORM\Column(length: 500, nullable: true)]
    private ?string $image = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Constraints\NotBlank]
    private ?string $bio = null;





    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * @var Collection<int, Account>
     */
    #[ORM\OneToMany(targetEntity: Account::class, mappedBy: 'employee')]
    private Collection $accounts;

    /**
     * @var Collection<int, Role>
     */
    #[Constraints\Count(
        min: 1,
        minMessage: 'Musíte zadat alespon 1 roli'
    )]
    #[ORM\ManyToMany(targetEntity: Role::class, mappedBy: 'employees')]
    private Collection $positions;




    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->image = '/images/default_profile.png';
        $this->accounts = new ArrayCollection();
        $this->positions = new ArrayCollection();
    }


    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function getFullName(): ?string
    {
        return $this->firstName.' '.$this->lastName;
    }
    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getBirthDate(): ?\DateTimeImmutable
    {
        return $this->birthDate;
    }

    public function setBirthDate(\DateTimeImmutable $birthDate): static
    {
        $this->birthDate = $birthDate;

        return $this;
    }

    public function getWebsite(): ?string
    {
        return $this->website;
    }

    public function setWebsite(?string $website): static
    {
        $this->website = $website;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): static
    {
        $this->image = $image;

        return $this;
    }

    public function getBio(): ?string
    {
        return $this->bio;
    }

    public function setBio(string $bio): static
    {
        $this->bio = $bio;

        return $this;
    }



    public function getAccounts()   :Collection
    {
        return $this->accounts;

    }

    public function setAccounts(Collection $accounts): static
    {
        $this->accounts = $accounts;
        return $this;
    }

    public function addAccount(Account $account): static
    {
        if(!$this->accounts->contains($account)) {
            $this->accounts->add($account);
            $account->setEmployee($this);
        }
        return $this;
    }

    public function removeAccount(Account $account) :static
    {
        if ($this->accounts->removeElement($account)) {
            if($account->getEmployee() === $this) {
                $account->setEmployee(null);
            }
        }
        return $this;
    }
    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    /**
     * @return Collection<int, Role>
     */
    public function getPositions(): Collection
    {
        return $this->positions;
    }

    public function addPosition(Role $position): static
    {
        if (!$this->positions->contains($position)) {
            $this->positions->add($position);
            $position->addEmployee($this);
        }

        return $this;
    }

    public function removePosition(Role $position): static
    {
        if ($this->positions->removeElement($position)) {
            $position->removeEmployee($this);
        }

        return $this;
    }

}
