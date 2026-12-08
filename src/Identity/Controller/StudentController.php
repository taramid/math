<?php

declare(strict_types=1);

namespace App\Identity\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class StudentController extends AbstractController
{
    #[Route('/student/created', name: 'app_student_created', methods: ['GET'])]
    public function created(Request $request): Response
    {
        if (null === $this->getUser()) {
            return $this->render('identity/student/cookies.html.twig');
        }

        return $this->render('identity/student/created.html.twig', [
            'next' => $this->safeNext($request->query->getString('next')),
        ]);
    }

    /** Лише локальні шляхи, щоб унеможливити Open Redirect. */
    private function safeNext(string $next): string
    {
        if ('' === $next
            || '/' !== $next[0]
            || str_starts_with($next, '//')
            || str_contains($next, '\\')
        ) {
            return '/';
        }

        return $next;
    }
}
