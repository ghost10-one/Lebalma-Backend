<?php

namespace App\Repository;

use App\Entity\CreditSale;
use App\Entity\Customer;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CreditSaleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CreditSale::class);
    }

    public function save(CreditSale $creditSale, bool $flush = false): void
    {
        $this->getEntityManager()->persist($creditSale);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(CreditSale $creditSale, bool $flush = false): void
    {
        $this->getEntityManager()->remove($creditSale);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByCustomer(Customer $customer): array
    {
        return $this->createQueryBuilder('cs')
            ->where('cs.customer = :customer')
            ->setParameter('customer', $customer)
            ->leftJoin('cs.installments', 'i')
            ->addSelect('i')
            ->orderBy('cs.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByStatut(string $statut): array
    {
        return $this->createQueryBuilder('cs')
            ->where('cs.statut = :statut')
            ->setParameter('statut', $statut)
            ->orderBy('cs.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getStatistics(): array
    {
        $qb = $this->createQueryBuilder('cs');
        
        return [
            'total' => (int) $qb->select('COUNT(cs.id)')->getQuery()->getSingleScalarResult(),
            'enCours' => (int) $qb->select('COUNT(cs.id)')->where('cs.statut = :statut')->setParameter('statut', 'en cours')->getQuery()->getSingleScalarResult(),
            'enRetard' => (int) $qb->select('COUNT(cs.id)')->where('cs.statut = :statut')->setParameter('statut', 'en retard')->getQuery()->getSingleScalarResult(),
            'paye' => (int) $qb->select('COUNT(cs.id)')->where('cs.statut = :statut')->setParameter('statut', 'payé')->getQuery()->getSingleScalarResult(),
            'montantTotal' => (float) ($qb->select('SUM(cs.montantTotal)')->getQuery()->getSingleScalarResult() ?? 0),
        ];
    }
}