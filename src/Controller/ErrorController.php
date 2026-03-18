<?php


namespace App\Controller;

use http\Message;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\Routing\Attribute\Route;

class ErrorController extends AbstractController
{
    public function show(\Throwable $exception): Response
    {
        $statusCode = 500;
        if ($exception instanceof HttpExceptionInterface) {
            $statusCode = $exception->getStatusCode();
        }

        return $this->render('bundles/TwigBundle/Exception/error.html.twig', [
            'title' => 'Error [' . $statusCode . ']',
            'content' => $exception->getMessage(),
        ]);
    }
}
