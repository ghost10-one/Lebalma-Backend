<?php

namespace App\Controller;

use App\Repository\CustomerRepository;
use App\Repository\InstallmentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class CustomerInstallmentsController extends AbstractController
{
    public function __construct(
        private CustomerRepository $customerRepository,
        private InstallmentRepository $installmentRepository
    ) {}

    public function __invoke(int $id): JsonResponse
    {
        $customer = $this->customerRepository->find($id);
        
        if (!$customer) {
            return $this->json(['error' => 'Client non trouvé'], 404);
        }

        $installments = $this->installmentRepository->findByCustomer($customer);

        return $this->json($installments, 200, [], ['groups' => ['installment:read', 'credit_sale:read']]);
    }
}