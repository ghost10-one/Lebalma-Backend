<?php

namespace App\Controller;

use App\Entity\Installment;
use App\Repository\InstallmentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\AsController;

#[AsController]
class MarkInstallmentAsPaidController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private InstallmentRepository $installmentRepository
    ) {}

    public function __invoke(int $id): JsonResponse
    {
        $installment = $this->installmentRepository->find($id);

        if (!$installment) {
            return $this->json(['error' => 'Échéance non trouvée'], 404);
        }

        if ($installment->isPaye()) {
            return $this->json(['error' => 'Échéance déjà payée'], 400);
        }

        $installment->setPaye(true);
        $installment->setDatePaiement(new \DateTimeImmutable());
        $installment->setUpdatedAt(new \DateTimeImmutable());

        $this->entityManager->flush();

        $this->updateCreditSaleStatus($installment->getCreditSale());

        return $this->json($installment, 200, [], ['groups' => ['installment:read']]);
    }

    private function updateCreditSaleStatus($creditSale): void
    {
        $allPaid = true;
        $hasOverdue = false;

        foreach ($creditSale->getInstallments() as $installment) {
            if (!$installment->isPaye()) {
                $allPaid = false;
                
                if ($installment->getDateEcheance() < new \DateTimeImmutable()) {
                    $hasOverdue = true;
                }
            }
        }

        if ($allPaid) {
            $creditSale->setStatut('payé');
        } elseif ($hasOverdue) {
            $creditSale->setStatut('en retard');
        } else {
            $creditSale->setStatut('en cours');
        }

        $this->entityManager->flush();
    }
}