<?php

namespace App\Controller;

use App\Repository\CreditSaleRepository;
use App\Repository\InstallmentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class CreditSaleInstallmentsController extends AbstractController
{
    public function __construct(
        private CreditSaleRepository $creditSaleRepository,
        private InstallmentRepository $installmentRepository
    ) {}

    public function __invoke(int $id): JsonResponse
    {
        $creditSale = $this->creditSaleRepository->find($id);
        
        if (!$creditSale) {
            return $this->json(['error' => 'Vente non trouvée'], 404);
        }

        $installments = $this->installmentRepository->findByCreditSale($creditSale);

        return $this->json($installments, 200, [], ['groups' => ['installment:read', 'credit_sale:read']]);
    }
}