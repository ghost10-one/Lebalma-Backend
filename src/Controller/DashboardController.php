<?php

namespace App\Controller;

use App\Repository\CustomerRepository;
use App\Repository\CreditSaleRepository;
use App\Repository\InstallmentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    public function __construct(
        private CustomerRepository $customerRepository,
        private CreditSaleRepository $creditSaleRepository,
        private InstallmentRepository $installmentRepository
    ) {}

    #[Route('/api/dashboard/stats', name: 'api_dashboard_stats', methods: ['GET'])]
    public function getStats(): JsonResponse
    {
        $customerCount = count($this->customerRepository->findAll());
        $creditSaleStats = $this->creditSaleRepository->getStatistics();
        $installmentStats = $this->installmentRepository->getStatistics();
        $overdueInstallments = $this->installmentRepository->findOverdue();

        return $this->json([
            'customers' => [
                'total' => $customerCount
            ],
            'creditSales' => $creditSaleStats,
            'installments' => $installmentStats,
            'alerts' => [
                'overdueCount' => count($overdueInstallments)
            ]
        ]);
    }
}