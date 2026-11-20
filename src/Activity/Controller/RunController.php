<?php

declare(strict_types=1);

namespace App\Activity\Controller;

use App\Curriculum\Entity\Topic;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RunController extends AbstractController
{
    #[Route('/topic/{topic}/start', name: 'app_run_start', methods: ['POST'])]
    public function start(Topic $topic): Response
    {
    }
}
