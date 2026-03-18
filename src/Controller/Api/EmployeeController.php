<?php


namespace App\Controller\Api;

use App\Entity\Employee;
use App\Factory\EmployeeFactory;
use App\Form\EmployeeType;
use App\Repository\EmployeeRepository;
use App\Resource\CollectionResource;
use App\Resource\EmployeeResource;
use App\Service\PaginationService;

use App\Repository\RoleRepository;
use App\Service\ValidationService;
use Doctrine\ORM\EntityManagerInterface;
use phpDocumentor\Reflection\Project;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\CreateEmployeeService;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;


//Ukol byl vypracovan za inspiraci toho, co jsme delali na cviceni. viz projekt, ktery jsme delali na cviceni.

#[Route(path: '/api/employee', name: 'api_employee_')]
class EmployeeController extends AbstractController
{
    private EmployeeRepository $employeeRepository;
    private EmployeeFactory $employeeFactory;
    private EmployeeResource $employeeResource;
    private PaginationService $paginationService;
    private ValidationService $validationService;
    private CreateEmployeeService $createEmployeeService;
    public function __construct(EmployeeRepository $EmployeeRepository, PaginationService $paginationService, CreateEmployeeService $createEmployeeService, EmployeeFactory $employeeFactory, ValidationService $validator){
        $this->employeeRepository = $EmployeeRepository;
        $this->paginationService = $paginationService;
        $this->createEmployeeService = $createEmployeeService;
        $this->employeeFactory = $employeeFactory;
        $this->validationService = $validator;

    }

    #[Route(path: '', name: 'list', methods: ['GET'])]
    public function list(Request $request) : Response
    {
        $search_employee_query = $request->query->get('search_input', '');
        if(!empty($search_employee_query)){
            $employees = $this->employeeRepository->search($search_employee_query);
        }
        else{
            $employees = $this->employeeRepository->findAll();
        }
        $employeeResources = array_map(
            fn(Employee $employee) => $this->employeeFactory->toResource($employee),
            $employees
        );
        $collection = new CollectionResource(
            _self: $this->generateUrl('api_employee_list'),
            data: $employeeResources,
        );
        return $this->json($collection);
    }

    #[Route(path: '/{id}', name: 'show', methods: ['GET'])]
    public function show(Employee $employee): Response
    {
        return $this->json($this->employeeFactory->toResource($employee));
    }


    #[Route(path: '', methods: 'POST')]
    #[Route(path: '/{id}',name: 'update' ,requirements: ['id' => '\d+'], methods: ['PUT'])]
    public function update(Request $request, ?Employee $employee, SerializerInterface $serializer, ValidatorInterface $validator): Response
    {
        $resource = $serializer->deserialize($request->getContent(), EmployeeResource::class, 'json');
        $employee = $this->employeeFactory->fromResource($resource, $employee);
        $errorMessages = $this->validationService->ValidateEmployee($employee);
        if(!empty($errorMessages)){
            return $this->json($errorMessages, 400);
        }
        $this->createEmployeeService->createEmployee($employee);
        return $this->json($this->employeeFactory->toResource($employee));
    }



}