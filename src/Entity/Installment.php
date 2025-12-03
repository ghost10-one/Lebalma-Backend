<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use App\Repository\InstallmentRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: InstallmentRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['installment:read']],
    operations: [
        new GetCollection(),
        new Get(),
        new Patch(
            uriTemplate: '/installments/{id}/pay',
            controller: 'App\Controller\MarkInstallmentAsPaidController'
        )
    ]
)]
class Installment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['installment:read', 'credit_sale:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'installments')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['installment:read'])]
    private ?CreditSale $creditSale = null;

    #[ORM\Column]
    #[Groups(['installment:read', 'credit_sale:read'])]
    private ?float $montant = null;

    #[ORM\Column]
    #[Groups(['installment:read', 'credit_sale:read'])]
    private ?\DateTimeImmutable $dateEcheance = null;

    #[ORM\Column]
    #[Groups(['installment:read', 'credit_sale:read'])]
    private ?bool $paye = false;

    #[ORM\Column(nullable: true)]
    #[Groups(['installment:read', 'credit_sale:read'])]
    private ?\DateTimeImmutable $datePaiement = null;

    #[ORM\Column]
    #[Groups(['installment:read'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    #[Groups(['installment:read'])]
    private ?\DateTimeImmutable $updatedAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCreditSale(): ?CreditSale
    {
        return $this->creditSale;
    }

    public function setCreditSale(?CreditSale $creditSale): static
    {
        $this->creditSale = $creditSale;
        return $this;
    }

    public function getMontant(): ?float
    {
        return $this->montant;
    }

    public function setMontant(float $montant): static
    {
        $this->montant = $montant;
        return $this;
    }

    public function getDateEcheance(): ?\DateTimeImmutable
    {
        return $this->dateEcheance;
    }

    public function setDateEcheance(\DateTimeImmutable $dateEcheance): static
    {
        $this->dateEcheance = $dateEcheance;
        return $this;
    }

    public function isPaye(): ?bool
    {
        return $this->paye;
    }

    public function setPaye(bool $paye): static
    {
        $this->paye = $paye;
        return $this;
    }

    public function getDatePaiement(): ?\DateTimeImmutable
    {
        return $this->datePaiement;
    }

    public function setDatePaiement(?\DateTimeImmutable $datePaiement): static
    {
        $this->datePaiement = $datePaiement;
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