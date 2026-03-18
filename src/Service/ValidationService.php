<?php


namespace App\Service;

use App\Entity\Employee;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\EmployeeRepository;
use Symfony\Component\Validator\Validator\ValidatorInterface;


class ValidationService
{

    public function __construct(private readonly ValidatorInterface $validator)
    {
    }

    public function ValidateEmployee(mixed $employee): array
    {
        $errors = $this->validator->validate($employee);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getMessage();
            }
            return $errorMessages;
        }
        return [];

    }


}