<?php

namespace App\Service;

use App\Entity\Employee;
use App\Entity\Role;
use App\Repository\RoleRepository;
use App\Resource\EmployeeResource;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\EmployeeRepository;
use Symfony\Component\Validator\Validator\ValidatorInterface;



class RolesAssigner
{

    public function __construct(private readonly EntityManagerInterface $entityManager, private readonly RoleRepository $roleRepository)
    {}

    public function updatePositions(EmployeeResource $resource, Employee $employee): void
    {
        foreach ($employee->getPositions() as $position) {
            $employee->removePosition($position);
        }
        foreach($resource->positions as $position){
            $role = $this->roleRepository->findOneBy(['name' => $position]);
            if ($role){
                $employee->addPosition($role);
            }
            else{
                $new_role = new Role();
                $new_role->setName($position);
                $this->entityManager->persist($new_role);
                $employee->addPosition($new_role);
            }
        }
    }
}
