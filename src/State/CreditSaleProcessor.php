<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\CreditSale;
use App\Entity\Installment;
use Doctrine\ORM\EntityManagerInterface;

class CreditSaleProcessor implements ProcessorInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        if (!$data instanceof CreditSale) {
            return $data;
        }

        $this->generateInstallments($data);

        $this->entityManager->persist($data);
        $this->entityManager->flush();

        return $data;
    }

    private function generateInstallments(CreditSale $creditSale): void
    {
        $resteAPayer = $creditSale->getMontantTotal() - $creditSale->getMontantAcompte();
        
        $nombreEcheances = 3;
        $montantParEcheance = $resteAPayer / $nombreEcheances;

        $dateEcheance = $creditSale->getDateAcompte();

        for ($i = 0; $i < $nombreEcheances; $i++) {
            if ($creditSale->getPeriodicite() === 'weekly') {
                $dateEcheance = $dateEcheance->modify('+1 week');
            } else {
                $dateEcheance = $dateEcheance->modify('+1 month');
            }

            $installment = new Installment();
            $installment->setCreditSale($creditSale);
            $installment->setMontant($montantParEcheance);
            $installment->setDateEcheance($dateEcheance);
            $installment->setPaye(false);

            $creditSale->addInstallment($installment);
        }
    }
}