<?php

namespace App\Controller;

use App\Repository\ArticleRepository;
use App\Repository\ExerciseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(ArticleRepository $articleRepository, ExerciseRepository $exerciseRepository): Response
    {
        $featuredArticles = $articleRepository->findFeatured(4);
        $latestArticles = $articleRepository->findLatestPublished(6);
        $exercises = $exerciseRepository->findPublished(3);

        return $this->render('home/index.html.twig', [
            'featuredArticles' => $featuredArticles,
            'latestArticles' => $latestArticles,
            'exercises' => $exercises,
        ]);
    }
}
