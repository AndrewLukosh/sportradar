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

    #[Route('/scoreboard/api/summary', name: 'scoreboard_api_summary')]
    public function apiSummary(): JsonResponse
    {
        $games = $this->scoreBoardService->getSummary();

        $data = array_map(function($game) {
            return [
                'id' => $game->getId(),
                'homeTeam' => $game->getHomeTeam(),
                'awayTeam' => $game->getAwayTeam(),
                'homeScore' => $game->getHomeScore(),
                'awayScore' => $game->getAwayScore(),
                'totalScore' => $game->getTotalScore(),
                'startedAt' => $game->getStartedAt()->format('Y-m-d H:i:s')
            ];
        }, $games);

        return new JsonResponse([
            'games' => $data,
            'totalGames' => count($data)
        ]);
    }
}