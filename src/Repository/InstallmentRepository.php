<?php

namespace App\Repository;

use App\Entity\Installment;
use App\Entity\CreditSale;
use App\Entity\Customer;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class InstallmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Installment::class);
    }

    public function save(Installment $installment, bool $flush = false): void
    {
        $this->getEntityManager()->persist($installment);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Installment $installment, bool $flush = false): void
    {
        $this->getEntityManager()->remove($installment);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByCreditSale(CreditSale $creditSale): array
    {
        return $this->createQueryBuilder('i')
            ->where('i.creditSale = :creditSale')
            ->setParameter('creditSale', $creditSale)
            ->orderBy('i.dateEcheance', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByCustomer(Customer $customer): array
    {
        return $this->createQueryBuilder('i')
            ->leftJoin('i.creditSale', 'cs')
            ->where('cs.customer = :customer')
            ->setParameter('customer', $customer)
            ->orderBy('i.dateEcheance', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findUnpaid(): array
    {
        return $this->createQueryBuilder('i')
            ->where('i.paye = :paye')
            ->setParameter('paye', false)
->orderBy('i.dateEcheance', 'ASC')
->getQuery()
->getResult();
}
public function findOverdue(): array
{
    return $this->createQueryBuilder('i')
        ->where('i.paye = :paye')
        ->andWhere('i.dateEcheance < :now')
        ->setParameter('paye', false)
        ->setParameter('now', new \DateTimeImmutable())
        ->orderBy('i.dateEcheance', 'ASC')
        ->getQuery()
        ->getResult();
}

public function getStatistics(): array
{
    $qb = $this->createQueryBuilder('i');
    
    return [
        'total' => (int) $qb->select('COUNT(i.id)')->getQuery()->getSingleScalarResult(),
        'payees' => (int) $qb->select('COUNT(i.id)')->where('i.paye = :paye')->setParameter('paye', true)->getQuery()->getSingleScalarResult(),
        'nonPayees' => (int) $qb->select('COUNT(i.id)')->where('i.paye = :paye')->setParameter('paye', false)->getQuery()->getSingleScalarResult(),
        'enRetard' => (int) $qb->select('COUNT(i.id)')->where('i.paye = :paye')->andWhere('i.dateEcheance < :now')->setParameter('paye', false)->setParameter('now', new \DateTimeImmutable())->getQuery()->getSingleScalarResult(),
        'montantTotal' => (float) ($qb->select('SUM(i.montant)')->getQuery()->getSingleScalarResult() ?? 0),
        'montantPaye' => (float) ($qb->select('SUM(i.montant)')->where('i.paye = :paye')->setParameter('paye', true)->getQuery()->getSingleScalarResult() ?? 0),
    ];
}
}