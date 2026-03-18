<?php

namespace App\Service;

use App\Repository\EmployeeRepository;
use Symfony\Component\HttpFoundation\RequestStack;

class PaginationService
{
    private EmployeeRepository $employeeRepository;
    private RequestStack $requestStack;
    private int $limit;

    public function __construct(EmployeeRepository $employeeRepository, RequestStack $requestStack, int $limit = 6)
    {
        $this->employeeRepository = $employeeRepository;
        $this->requestStack = $requestStack;
        $this->limit = $limit;
    }

    public function getPaginatedEmployees(): array
    {
        $request = $this->requestStack->getCurrentRequest();
        $page = $request->get('page', 1);

        $totalEmployeesAmount = $this->employeeRepository->count([]);
        $totalPages = ceil($totalEmployeesAmount / $this->limit);
        $offset = ($page - 1) * $this->limit;

        $employees = $this->employeeRepository->findPaginatedEmployees($this->limit, $offset);

        return [
            'employees' => $employees,
            'total_pages' => $totalPages,
            'current_page' => $page
        ];
    }
}
