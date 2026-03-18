<?php

namespace App\Service;

use App\Entity\Employee;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\EmployeeRepository;


class CreateEmployeeService
{

    public function __construct(private readonly EntityManagerInterface $entityManager)
    {}

    public function createEmployee(Employee $employee): int
    {
        if (empty($employee->getImage())) {
            $employee->setImage('/images/default_profile.jpg');
        }
        $this->entityManager->persist($employee);
        $this->entityManager->flush();
        return $employee->getId();

    }
}