<?php

namespace App\Controller;

use App\Repository\CustomerRepository;
use App\Repository\CreditSaleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class CustomerCreditSalesController extends AbstractController
{
    public function __construct(
        private CustomerRepository $customerRepository,
        private CreditSaleRepository $creditSaleRepository
    ) {}

    public function __invoke(int $id): JsonResponse
    {
        $customer = $this->customerRepository->find($id);
        
        if (!$customer) {
            return $this->json(['error' => 'Client non trouvé'], 404);
        }

        $creditSales = $this->creditSaleRepository->findByCustomer($customer);

        return $this->json($creditSales, 200, [], ['groups' => ['credit_sale:read']]);
    }
}