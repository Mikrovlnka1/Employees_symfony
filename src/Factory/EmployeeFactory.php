<?php

namespace App\Factory;


use App\Entity\Employee;
use App\Entity\Role;
use App\Repository\RoleRepository;
use App\Resource\EmployeeResource;
use App\Service\RolesAssigner;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Routing\RouterInterface;


class EmployeeFactory
{
    private RouterInterface $router;
    private RolesAssigner $rolesAssigner;
    private $entityManager;

    public function __construct(RouterInterface $router, RolesAssigner $rolesAssigner, EntityManagerInterface $entityManager)
    {
        $this->router = $router;
        $this->rolesAssigner = $rolesAssigner;
        $this->entityManager = $entityManager;
    }

    public function toResource(Employee $employee): EmployeeResource
    {
        $positions = array_map(
            fn ($position) => $position->getName(),
            $employee->getPositions()->toArray()
        );

        return new EmployeeResource(
            _self: $this->router->generate('api_employee_show', ['id' => $employee->getId()]),
            firstName: $employee->getFirstName(),
            lastName: $employee->getLastName(),
            email: $employee->getEmail(),
            phone: $employee->getPhone(),
            birthDate: $employee->getBirthDate(),
            website: $employee->getWebsite(),
            image: $employee->getImage(),
            positions: $positions,
            bio: $employee->getBio(),
        );

    }


    public function fromResource(EmployeeResource $resource, ?Employee $employee) :Employee
    {
        if (!$employee)
        {
            $employee = new Employee();
        }
        $employee->setFirstName($resource->firstName);
        $employee->setLastName($resource->lastName);
        $employee->setEmail($resource->email);
        $employee->setPhone($resource->phone);
        $employee->setBirthDate($resource->birthDate);
        $employee->setWebsite($resource->website);
        $employee->setImage($resource->image);
        $employee->setBio($resource->bio);
        $this->rolesAssigner->updatePositions($resource, $employee);
        return $employee;
    }


}