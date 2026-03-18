<?php

namespace App\Factory;


use App\Entity\Account;
use App\Entity\Employee;
use App\Entity\Role;
use App\Repository\RoleRepository;
use App\Resource\AccountResource;
use App\Resource\EmployeeResource;
use App\Service\RolesAssigner;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Routing\RouterInterface;


class AccountFactory
{
    private RouterInterface $router;
    private $entityManager;

    public function __construct(RouterInterface $router, EntityManagerInterface $entityManager)
    {
        $this->router = $router;
        $this->entityManager = $entityManager;
    }

    public function toResource(Account $account): AccountResource
    {
        return new AccountResource(
            _self: $this->router->generate('api_employee_list_accounts', ['id' => $account->getEmployee()->getId()]),
            name: $account->getName(),
            type: $account->getType(),
            expiryDate: $account->getExpiryDate(),
        );

    }


    public function fromResource(AccountResource $resource, ?Account $account, Employee $employee) :Account
    {
        if (!$account)
        {
            $account = new Account();
        }
        $account->setName($resource->name);
        $account->setType($resource->type);
        $account->setExpiryDate($resource->expiryDate);
        $account->setEmployee($employee);

        return $account;
    }


}
