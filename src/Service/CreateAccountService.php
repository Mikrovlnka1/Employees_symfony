<?php

namespace App\Service;

use App\Entity\Account;
use App\Entity\Employee;
use App\Repository\AccountRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\EmployeeRepository;


class CreateAccountService
{

    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    public function createAccount(Account $account, Employee $employee): int
    {
        $employee->addAccount($account);
        $this->entityManager->persist($account);
        $this->addAccountIntoEmployeeData($employee);
        return $account->getId();
    }

    private function addAccountIntoEmployeeData(Employee $employee): void
    {
        $this->entityManager->persist($employee);
        $this->entityManager->flush();
    }

    public function deleteAccount(Account $account, Employee $employee): Account
    {

        $employee->removeAccount($account);
        $this->entityManager->persist($employee);

        $this->entityManager->remove($account);
        $this->entityManager->flush();
        return $account;
    }
}