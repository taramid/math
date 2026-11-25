<?php

declare(strict_types=1);

namespace App\Activity\Controller;

use App\Activity\Entity\Challenge;
use App\Activity\Entity\Run;
use App\Activity\RunService;
use App\Curriculum\Dto\Answer;
use App\Curriculum\Entity\Topic;
use App\Identity\Entity\Student;
use App\Identity\UserRole;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class RunController extends AbstractController
{
    public function __construct(
        private readonly RunService $runService,
    ) {}


    #[IsGranted(UserRole::Student->value)]
    #[Route('/topic/{topic}/start', name: 'app_run_start', methods: ['POST'])]
    public function start(Topic $topic, #[CurrentUser] Student $student): Response
    {
        $run = $this->runService->create($student, $topic);

        return $this->redirectToRoute('app_run', ['run' => $run->getId()]);
    }


    #[IsGranted(UserRole::Student->value)]
    #[Route('/run/{run}', name: 'app_run', methods: ['GET'])]
    public function challenge(Run $run, #[CurrentUser] Student $student): Response
    {
        if ($run->getStudent() !== $student) {
            throw $this->createAccessDeniedException();
        }

        $challenge = $this->runService->getChallenge($run);

        if (null === $challenge) {
            return $this->redirectToRoute('app_run_finish', [
                'run' => $run->getId(),
            ]);
        }

        return $this->render('activity/run/challenge.html.twig', [
            'run' => $run,
            'challenge' => $challenge,
        ]);
    }


    #[IsGranted(UserRole::Student->value)]
    #[Route('/challenge/{challenge}/submit', name: 'app_challenge_submit', methods: ['POST'])]
    public function submit(Challenge $challenge, Request $request, #[CurrentUser] Student $student): Response
    {
        if ($challenge->getRun()->getStudent() !== $student) {
            throw $this->createAccessDeniedException();
        }

        $payload = $request->getPayload();
        $rawText = trim($payload->getString('answer'));

        $answer = new Answer(
            text: '' !== $rawText ? $rawText : null,
            optionIds: [],//$challenge->resolveOptionIds(array_map('intval', $payload->all('choices'))),
        );

        $this->runService->submitAnswer($challenge, $answer);

        return $this->redirectToRoute('app_run', [
            'run' => $challenge->getRun()->getId(),
        ]);
    }


    #[IsGranted(UserRole::Student->value)]
    #[Route('/run/{run}/finish', name: 'app_run_finish', methods: ['GET'])]
    public function finish(Run $run, #[CurrentUser] Student $student): Response
    {
        if ($run->getStudent() !== $student) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('activity/run/finish.html.twig', [
            'run' => $run,
        ]);
    }
}
