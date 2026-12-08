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

        if ($challenge->isFailed()) {
            return $this->redirectToRoute('app_challenge_review', [
                'challenge' => $challenge->getId(),
            ]);
        }

        return $this->redirectToRoute('app_run', [
            'run' => $challenge->getRun()->getId(),
        ]);
    }


    #[IsGranted(UserRole::Student->value)]
    #[Route('/challenge/{challenge}/give-up', name: 'app_challenge_give_up', methods: ['POST'])]
    public function giveUp(Challenge $challenge, #[CurrentUser] Student $student): Response
    {
        if ($challenge->getRun()->getStudent() !== $student) {
            throw $this->createAccessDeniedException();
        }

        $this->runService->giveUp($challenge);

        return $this->redirectToRoute('app_challenge_review', [
            'challenge' => $challenge->getId(),
        ]);
    }


    #[IsGranted(UserRole::Student->value)]
    #[Route('/challenge/{challenge}/review', name: 'app_challenge_review', methods: ['GET'])]
    public function review(Challenge $challenge, #[CurrentUser] Student $student): Response
    {
        if ($challenge->getRun()->getStudent() !== $student) {
            throw $this->createAccessDeniedException();
        }

        if (!$challenge->isFailed()) {
            return $this->redirectToRoute('app_run', [
                'run' => $challenge->getRun()->getId(),
            ]);
        }

        return $this->render('activity/run/review.html.twig', [
            'run' => $challenge->getRun(),
            'recap' => $this->runService->getChallengeReview($challenge),
        ]);
    }


    #[IsGranted(UserRole::Student->value)]
    #[Route('/run/{run}/finish', name: 'app_run_finish', methods: ['GET'])]
    public function finish(Run $run, #[CurrentUser] Student $student): Response
    {
        if ($run->getStudent() !== $student) {
            throw $this->createAccessDeniedException();
        }

        if (!$run->isCompleted()) {
            return $this->redirectToRoute('app_run', [
                'run' => $run->getId(),
            ]);
        }

        return $this->render('activity/run/finish.html.twig', [
            'review' => $this->runService->getRunReview(
                $this->runService->getRunWithDetails($run->getId())
            ),
        ]);
    }


    #[IsGranted(UserRole::Student->value)]
    #[Route('/run/history', name: 'app_run_history', methods: ['GET'], priority: 1)]
    public function history(#[CurrentUser] Student $student): Response
    {
        return $this->render('activity/run/history.html.twig', [
            'runs' => $this->runService->getHistory($student),
        ]);
    }
}
