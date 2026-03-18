<?php

namespace App\Controller;


use App\Form\RoleType;
use App\Repository\RoleRepository;
use App\Entity\Role;
use App\Service\CreateRoleService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RoleController extends AbstractController
{
    private CreateRoleService $createRoleService;

    public function __construct(CreateRoleService $createRoleService)
    {
        $this->createRoleService = $createRoleService;
    }
    #[Route('/roles/new', name: 'role_create')]
    public function createRole(Request $request): Response
    {
        $form = $this->createForm(RoleType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->createRoleService->createRole($form->getData());
            return $this->redirectToRoute('homepage');
        }
        return $this->render('role/form.html.twig', [
            'title' => 'Vytvorit ucet',
            'form' => $form,
        ]);
    }
}