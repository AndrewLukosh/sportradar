<?php

namespace App\Controller;

use App\Service\ScoreBoardService;
use App\Exception\GameNotFoundException;
use App\Exception\DuplicateGameException;
use App\Exception\InvalidScoreException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class ScoreBoardController extends AbstractController
{
    private ScoreBoardService $scoreBoardService;

    public function __construct(ScoreBoardService $scoreBoardService)
    {
        $this->scoreBoardService = $scoreBoardService;
    }

    #[Route('/scoreboard', name: 'scoreboard_index')]
    public function index(): Response
    {
        return $this->render('scoreboard/index.html.twig', [
            'games' => $this->scoreBoardService->getSummary(),
            'totalGames' => $this->scoreBoardService->getGamesCount()
        ]);
    }

}
