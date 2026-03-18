<?php

namespace App\Controller;




use App\Entity\Employee;
use App\Form\EmployeeType;
use App\Repository\EmployeeRepository;
use App\Service\PaginationService;

use App\Repository\RoleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\CreateEmployeeService;

class EmployeeController extends AbstractController
{

    private EmployeeRepository $employeeRepository;

    private RoleRepository $roleRepository;
    private PaginationService $paginationService;
    private CreateEmployeeService $createEmployeeService;
    public function __construct(EmployeeRepository $EmployeeRepository, RoleRepository $RoleRepository, PaginationService $paginationService, CreateEmployeeService $createEmployeeService){
        $this->employeeRepository = $EmployeeRepository;
        $this->roleRepository = $RoleRepository;
        $this->paginationService = $paginationService;
        $this->createEmployeeService = $createEmployeeService;

    }

    #[Route('/employees', name: 'all_employees')]
    public function index(Request $request): Response
    {
        $search_employee_query = $request->query->get('search_input', '');
        $employees = null;
        $paginationData = null;
        if(!empty($search_employee_query)){
            $employees = $this->employeeRepository->search($search_employee_query);
        }
        else{
            $paginationData = $this->paginationService->getPaginatedEmployees();
        }
        return $this->render('employee/list.html.twig', [
            'title' => 'Seznam zaměstnanců',
            'employees' => $paginationData ? $paginationData['employees']  : $employees,
            'blank_message' => 'Žádní zaměstnanci nebyli nalezeni.',
            'total_pages' => $paginationData ? $paginationData['total_pages'] :  1,
            'current_page' => $paginationData ? $paginationData['current_page'] : 1,
        ]);
    }

    #[Route('/employees/{id}', name: 'show_employee', requirements: ['id' => '\d+'])]
    public function show(Employee $employee): Response
    {
        return $this->render('employee/detail.html.twig', [
            'title' => 'Profil',
            'employee' => $employee,
        ]);
    }




#[Route('/create', name: 'employee_create')]
#[Route('/employees/{id}/edit', name: 'employee_edit', requirements: ['id' => '\d+'])]
public function create(?Employee $employee,Request $request,EntityManagerInterface $entityManager): Response
{
    $form = $this->createForm(EmployeeType::class, $employee);
    $form-> handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $employeeId = $this->createEmployeeService->createEmployee($form->getData());
        return $this->redirectToRoute('show_employee', [
            'id' => $employeeId,
        ]);
    }
    return $this->render('employee/form.html.twig', [
        'title' => $employee ? 'Editace - ' . $employee->getFullName() : 'Nový zaměstnanec',
        'form' => $form,
        'employee' => $employee,
    ]);
}
}
