<?php

namespace App\Controller;

use App\Entity\Exercise;
use App\Repository\ExerciseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/exercices')]
class ExerciseController extends AbstractController
{
    #[Route('', name: 'app_exercises')]
    public function index(Request $request, ExerciseRepository $exerciseRepository): Response
    {
        $type = $request->query->get('type');
        $exercises = $type
            ? $exerciseRepository->findByType($type)
            : $exerciseRepository->findAllPublished();

        return $this->render('exercise/index.html.twig', [
            'exercises' => $exercises,
            'currentType' => $type,
            'types' => Exercise::getTypes(),
        ]);
    }

    #[Route('/{slug}', name: 'app_exercise_show')]
    public function show(Exercise $exercise): Response
    {
        return $this->render('exercise/show.html.twig', [
            'exercise' => $exercise,
        ]);
    }
}
