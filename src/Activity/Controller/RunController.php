<?php

declare(strict_types=1);

namespace App\Activity\Controller;

use App\Activity\Entity\Challenge;
use App\Activity\Entity\Run;
use App\Activity\RunService;
use App\Activity\Security\ChallengeVoter;
use App\Activity\Security\RunVoter;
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

#[IsGranted(UserRole::Student->value)]
final class RunController extends AbstractController
{
    public function __construct(
        private readonly RunService $runService,
    ) {}


    #[Route('/topic/{topic}/start', name: 'app_run_start', methods: ['POST'])]
    public function start(Topic $topic, #[CurrentUser] Student $student): Response
    {
        $run = $this->runService->create($student, $topic);

        return $this->redirectToRoute('app_run', ['run' => $run->getId()]);
    }


    #[Route('/run/{run}', name: 'app_run', methods: ['GET'])]
    #[IsGranted(RunVoter::ACCESS, subject: 'run')]
    public function challenge(Run $run): Response
    {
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


    #[Route('/challenge/{challenge}/submit', name: 'app_challenge_submit', methods: ['POST'])]
    #[IsGranted(ChallengeVoter::ACCESS, subject: 'challenge')]
    public function submit(Challenge $challenge, Request $request): Response
    {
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


    #[Route('/challenge/{challenge}/give-up', name: 'app_challenge_give_up', methods: ['POST'])]
    #[IsGranted(ChallengeVoter::ACCESS, subject: 'challenge')]
    public function giveUp(Challenge $challenge): Response
    {
        $this->runService->giveUp($challenge);

        return $this->redirectToRoute('app_challenge_review', [
            'challenge' => $challenge->getId(),
        ]);
    }


    #[Route('/challenge/{challenge}/review', name: 'app_challenge_review', methods: ['GET'])]
    #[IsGranted(ChallengeVoter::ACCESS, subject: 'challenge')]
    public function review(Challenge $challenge): Response
    {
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


    #[Route('/run/{run}/finish', name: 'app_run_finish', methods: ['GET'])]
    #[IsGranted(RunVoter::ACCESS, subject: 'run')]
    public function finish(Run $run): Response
    {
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


    #[Route('/run/history', name: 'app_run_history', methods: ['GET'], priority: 1)]
    public function history(#[CurrentUser] Student $student): Response
    {
        return $this->render('activity/run/history.html.twig', [
            'runs' => $this->runService->getHistory($student),
        ]);
    }
}
