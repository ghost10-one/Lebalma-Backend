<?php

namespace App\Controller;

use App\Repository\CustomerRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

class CustomerSearchController extends AbstractController
{
    public function __construct(
        private CustomerRepository $customerRepository
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $phone = $request->query->get('phone');

        if (!$phone) {
            return $this->json(['error' => 'Le paramètre phone est requis'], 400);
        }

        $customers = $this->customerRepository->findByPhone($phone);

        return $this->json($customers, 200, [], ['groups' => ['customer:read']]);
    }
}