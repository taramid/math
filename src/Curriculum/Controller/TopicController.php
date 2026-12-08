<?php

declare(strict_types=1);

namespace App\Curriculum\Controller;

use App\Curriculum\TopicRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/topic', name: 'app_topic_')]
final class TopicController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(TopicRepository $topics): Response
    {
        return $this->render('curriculum/topic/index.html.twig', [
            'topics' => $topics->findAll(),
        ]);
    }
}
