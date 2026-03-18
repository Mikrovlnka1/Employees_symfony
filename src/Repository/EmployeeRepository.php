<?php

namespace App\Repository;

use App\Entity\Employee;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Employee>
 */
class EmployeeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Employee::class);
    }


    public function findNewestEmployees(int $limit) :array
    {
        return $this->createQueryBuilder('e')
            ->orderBy('e.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function findPaginatedEmployees(int $limit, int $offset): array
    {
        return $this->createQueryBuilder('e')
            ->setMaxResults($limit)
            ->setFirstResult($offset)
            ->getQuery()
            ->getResult();
    }
    //    /**
    //     * @return Employee[] Returns an array of Employee objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('e.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Employee
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
    public function search(string $query): array  //částečně inspirováno ze cvičení
    {
        $queryBuilder = $this->createQueryBuilder('e');

        $queryBuilder->where('e.firstName LIKE :query')
            ->orWhere('e.lastName LIKE :query')
            ->orWhere('e.email LIKE :query')
            ->orWhere('e.phone LIKE :query')
            ->orWhere('e.website LIKE :query')
            ->leftJoin('e.positions', 'pos')
            ->orWhere('pos.name LIKE :query')
            ->setParameter('query', '%' . $query . '%');

        return $queryBuilder->getQuery()->getResult();
    }

}
