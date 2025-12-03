<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use App\Repository\CreditSaleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CreditSaleRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['credit_sale:read']],
    denormalizationContext: ['groups' => ['credit_sale:write']],
    operations: [
        new GetCollection(),
        new Get(),
        new Post(
            processor: 'App\State\CreditSaleProcessor'
        )
    ]
)]
class CreditSale
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['credit_sale:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'creditSales')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['credit_sale:read', 'credit_sale:write'])]
    #[Assert\NotNull]
    private ?Customer $customer = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['credit_sale:read', 'credit_sale:write'])]
    #[Assert\NotNull]
    private ?Product $product = null;

    #[ORM\Column]
    #[Groups(['credit_sale:read', 'credit_sale:write'])]
    #[Assert\NotBlank]
    #[Assert\Positive]
    private ?float $montantTotal = null;

    #[ORM\Column]
    #[Groups(['credit_sale:read', 'credit_sale:write'])]
    #[Assert\NotBlank]
    #[Assert\PositiveOrZero]
    private ?float $montantAcompte = null;

    #[ORM\Column(length: 50)]
    #[Groups(['credit_sale:read', 'credit_sale:write'])]
    #[Assert\NotBlank]
    #[Assert\Choice(choices: ['weekly', 'monthly'])]
    private ?string $periodicite = null;

    #[ORM\Column]
    #[Groups(['credit_sale:read', 'credit_sale:write'])]
    #[Assert\NotNull]
    private ?\DateTimeImmutable $dateAcompte = null;

    #[ORM\Column(length: 50)]
    #[Groups(['credit_sale:read'])]
    private ?string $statut = 'en cours';

    #[ORM\OneToMany(mappedBy: 'creditSale', targetEntity: Installment::class, orphanRemoval: true, cascade: ['persist'])]
    #[Groups(['credit_sale:read'])]
    private Collection $installments;

    #[ORM\Column]
    #[Groups(['credit_sale:read'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    #[Groups(['credit_sale:read'])]
    private ?\DateTimeImmutable $updatedAt = null;

    public function __construct()
    {
        $this->installments = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCustomer(): ?Customer
    {
        return $this->customer;
    }

    public function setCustomer(?Customer $customer): static
    {
        $this->customer = $customer;
        return $this;
    }

    public function getProduct(): ?Product
    {
        return $this->product;
    }

    public function setProduct(?Product $product): static
    {
        $this->product = $product;
        return $this;
    }

    public function getMontantTotal(): ?float
    {
        return $this->montantTotal;
    }

    public function setMontantTotal(float $montantTotal): static
    {
        $this->montantTotal = $montantTotal;
        return $this;
    }

    public function getMontantAcompte(): ?float
    {
        return $this->montantAcompte;
    }

    public function setMontantAcompte(float $montantAcompte): static
    {
        $this->montantAcompte = $montantAcompte;
        return $this;
    }

    public function getPeriodicite(): ?string
    {
        return $this->periodicite;
    }

    public function setPeriodicite(string $periodicite): static
    {
        $this->periodicite = $periodicite;
        return $this;
    }

    public function getDateAcompte(): ?\DateTimeImmutable
    {
        return $this->dateAcompte;
    }

    public function setDateAcompte(\DateTimeImmutable $dateAcompte): static
    {
        $this->dateAcompte = $dateAcompte;
        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;
        return $this;
    }

    public function getInstallments(): Collection
    {
        return $this->installments;
    }

    public function addInstallment(Installment $installment): static
    {
        if (!$this->installments->contains($installment)) {
            $this->installments->add($installment);
            $installment->setCreditSale($this);
        }
        return $this;
    }

    public function removeInstallment(Installment $installment): static
    {
        if ($this->installments->removeElement($installment)) {
            if ($installment->getCreditSale() === $this) {
                $installment->setCreditSale(null);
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

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }
}