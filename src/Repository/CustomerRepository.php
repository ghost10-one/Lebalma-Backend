<?php

namespace App\Repository;

use App\Entity\Customer;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CustomerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Customer::class);
    }

    public function save(Customer $customer, bool $flush = false): void
    {
        $this->getEntityManager()->persist($customer);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Customer $customer, bool $flush = false): void
    {
        $this->getEntityManager()->remove($customer);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByPhone(string $phone): array
    {
        return $this->createQueryBuilder('c')
            ->where('c.telephone LIKE :phone')
            ->setParameter('phone', '%' . $phone . '%')
            ->orderBy('c.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByName(string $name): array
    {
        return $this->createQueryBuilder('c')
            ->where('c.nom LIKE :name')
            ->setParameter('name', '%' . $name . '%')
            ->orderBy('c.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findWithCreditSales(): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.creditSales', 'cs')
            ->addSelect('cs')
            ->orderBy('c.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }
}