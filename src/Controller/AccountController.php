<?php

namespace App\Controller;

use App\Entity\Account;
use App\Entity\Employee;
use App\Form\AccountType;
use App\Form\DeleteType;
use App\Repository\EmployeeRepository;
use App\Repository\AccountRepository;
use App\Service\CreateAccountService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AccountController extends AbstractController
{
    private EmployeeRepository $employeeRepository;
    private AccountRepository $accountRepository;
    private CreateAccountService $createAccountService;

    public function __construct(EmployeeRepository $EmployeeRepository, AccountRepository $accountRepository, CreateAccountService $createAccountService)
    {
        $this->employeeRepository = $EmployeeRepository;
        $this->accountRepository = $accountRepository;
        $this->createAccountService = $createAccountService;
    }

    #[Route('/employees/{id}/accounts', name: 'show_accounts', requirements: ['id' => '\d+'])]
    public function show(Employee $employee): Response
    {
       // $accounts = $this->accountRepository->findByEmployeeId($employee->getId());;
        return $this->render('account/account.html.twig', [
            'title' => 'Seznam účtů -',
            'employee' => $employee,
            'blank_message' => 'Uživatel ' . $employee->getFullName() . ' nemá zatím žádné účty'
        ]);
    }


    #[Route('/employees/{employee_id}/accounts/create', name: 'create_account', requirements: ['employee_id' => '\d+'])]
    #[Route('/employees/{employee_id}/accounts/{account_id}/edit', name: 'edit_account', requirements: ['employee_id' => '\d+', 'account_id' => '\d+'])]

    public function create(Employee $employee_id, ?Account $account_id ,Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(AccountType::class, $account_id);
        $form-> handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $accountId = $this->createAccountService->createAccount($form->getData(), $employee_id);
            return $this->redirectToRoute('show_accounts', [
                'id' => $employee_id->getId(),
            ]);
        }
        return $this->render('account/form.html.twig', [
            'title' => $account_id ?  'Editace účtů' : 'Vytvorit ucet',
            'form' => $form,
        ]);
    }

    #[Route('/employees/{employee_id}/accounts/{account_id}/delete', name: 'delete_account', requirements: ['employee_id' => '\d+', 'account_id' => '\d+'])]
    public function delete(Employee $employee_id,Account $account_id, Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(DeleteType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->createAccountService->deleteAccount($account_id, $employee_id);
            return $this->redirectToRoute('show_accounts', [
                'id' => $employee_id->getId(),
            ]);
        }
        return $this->render('account/delete.html.twig', [
            'title' => 'Mazání účtu',
            'form' => $form,
            'account' => $account_id,
        ]);

    }
}
