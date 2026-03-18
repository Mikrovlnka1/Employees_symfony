<?php

namespace App\Service;

use App\Entity\Employee;
use App\Entity\Role;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\EmployeeRepository;


class CreateRoleService
{

    public function __construct(private readonly EntityManagerInterface $entityManager)
    {}

    public function createRole(Role $role): void
    {
        $this->entityManager->persist($role);
        $this->entityManager->flush();
    }
}
