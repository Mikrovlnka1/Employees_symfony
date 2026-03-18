<?php

namespace App\Controller;


use App\Repository\EmployeeRepository;
use App\Repository\RoleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomepageController extends AbstractController
{
    private EmployeeRepository $employeeRepository;
    private RoleRepository $roleRepository;
    public function __construct(EmployeeRepository $employeeRepository, RoleRepository $roleRepository){
        $this->employeeRepository = $employeeRepository;
        $this->roleRepository = $roleRepository;
    }

    #[Route('', name: 'homepage')]
    public function index(): Response
    {
        $employees = $this->employeeRepository->findNewestEmployees(3);
        $roles = $this->roleRepository->findAllRoles();

        return $this->render('homepage/index.html.twig', [
            'title' => 'Seznam nejnovějších uživatelů',
            'employees' => $employees,
            'roles' => $roles,
            'blank_message' => 'Žádní zaměstnanci nebyli nalezeni.'
        ]);
    }
}