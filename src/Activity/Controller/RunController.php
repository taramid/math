<?php

declare(strict_types=1);

namespace App\Activity\Controller;

use App\Activity\RunService;
use App\Curriculum\Entity\Topic;
use App\Identity\Entity\Student;
use App\Identity\UserRole;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class RunController extends AbstractController
{
    #[IsGranted(UserRole::Student->value)]
    #[Route('/topic/{topic}/start', name: 'app_run_start', methods: ['POST'])]
    public function start(#[CurrentUser] Student $student, Topic $topic, RunService $runService): Response
    {
        $run = $runService->create($student, $topic);

        return $this->redirectToRoute('app_run', ['run' => $run->getId()]);
    }
}
