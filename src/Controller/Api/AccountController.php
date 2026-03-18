<?php


namespace App\Controller\Api;

use App\Entity\Account;
use App\Entity\Employee;
use App\Factory\AccountFactory;
use App\Factory\EmployeeFactory;
use App\Form\EmployeeType;
use App\Repository\AccountRepository;
use App\Repository\EmployeeRepository;
use App\Resource\AccountResource;
use App\Resource\CollectionResource;
use App\Resource\EmployeeResource;
use App\Service\CreateAccountService;
use App\Service\PaginationService;

use App\Repository\RoleRepository;
use App\Service\ValidationService;
use Doctrine\ORM\EntityManagerInterface;
use phpDocumentor\Reflection\Project;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Notifier\Message\EmailMessage;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\CreateEmployeeService;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;


//Ukol byl vypracovan za inspiraci toho, co jsme delali na cviceni. viz projekt, ktery jsme delali na cviceni.

#[Route(path: '/api/employee', name: 'api_employee_')]
class AccountController extends AbstractController
{
    private AccountRepository $accountRepository;
    private AccountFactory $accountFactory;
    private ValidationService $validationService;
    private CreateAccountService $createAccountService;
    public function __construct(AccountRepository $EmployeeRepository, PaginationService $paginationService, CreateAccountService $createAccountService, AccountFactory $accountFactory, ValidationService $validator){
        $this->accountRepository = $EmployeeRepository;
        $this->createAccountService = $createAccountService;
        $this->accountFactory = $accountFactory;
        $this->validationService = $validator;
    }

    #[Route(path: '/{id}/accounts', name: 'list_accounts', requirements: ['id' => '\d+'],methods: ['GET'])]
    public function list(Employee $employee): Response
    {
        $accounts = $this->accountRepository->findBy(['employee' => $employee]);
        $accountResource = array_map(
            fn(Account $account) => $this->accountFactory->toResource($account),
            $accounts
        );
        $collection = new CollectionResource(
            _self: $this->generateUrl('api_employee_list_accounts', ['id' => $employee->getId()]),
            data: $accountResource,
        );
        return $this->json($collection);
    }


    #[Route(path: '/{employee}/accounts/{account}', name: 'edit_account', requirements: ['employee' => '\d+', 'account' => '\d+'], methods: ['PUT'])]
    #[Route(path: '/{employee}/accounts/account',name: 'create_account' ,methods: 'POST')]
    public function update(Request $request, ?Employee $employee, ?Account $account,SerializerInterface $serializer, ValidatorInterface $validator): Response
    {
        $resource = $serializer->deserialize($request->getContent(), AccountResource::class, 'json');

        $account = $this->accountFactory->fromResource($resource, $account, $employee);
        $errorMessages = $this->validationService->ValidateEmployee($account);
        if(!empty($errorMessages)){
            return $this->json($errorMessages, 400);
        }
        $this->createAccountService->createAccount($account, $employee);
        return $this->json($this->accountFactory->toResource($account));
    }


    #[Route(path: '/{employee}/accounts/{account}', requirements: ['employee' => '\d+', 'account' => '\d+'], methods: 'DELETE')]
    public function remove(Account $account, Employee $employee): Response
    {
        $resource = $this->accountFactory->toResource($account);
        $this->createAccountService->deleteAccount($account, $employee);
        return $this->json($resource);
    }




}