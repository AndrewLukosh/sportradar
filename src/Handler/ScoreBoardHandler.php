<?php

namespace App\Handler;

use App\Service\ScoreBoardService;

class ScoreBoardHandler {
    private static ?ScoreBoardService $scoreBoardService = null;

    public function __construct() {
        // Use a static instance to persist across requests in the same PHP process
        if (self::$scoreBoardService === null) {
            self::$scoreBoardService = new ScoreBoardService();
            $this->initializeSampleData();
        }
    }

    private function initializeSampleData(): void {
        try {
            $game1 = self::$scoreBoardService->startGame('Mexico', 'Canada');
            self::$scoreBoardService->updateScore($game1, 0, 5);

            $game2 = self::$scoreBoardService->startGame('Spain', 'Brazil');
            self::$scoreBoardService->updateScore($game2, 10, 2);

            $game3 = self::$scoreBoardService->startGame('Germany', 'France');
            self::$scoreBoardService->updateScore($game3, 2, 2);

            $game4 = self::$scoreBoardService->startGame('Uruguay', 'Italy');
            self::$scoreBoardService->updateScore($game4, 6, 6);

            $game5 = self::$scoreBoardService->startGame('Argentina', 'Australia');
            self::$scoreBoardService->updateScore($game5, 3, 1);
        } catch (\Exception $e) {
            // Sample data already exists
        }
    }

    public function showScoreboard(): void {
        $games = self::$scoreBoardService->getSummary();
        $totalGames = self::$scoreBoardService->getGamesCount();
        $allGames = self::$scoreBoardService->getAllGames();

        include __DIR__ . '/../../templates/interactive-scoreboard.php';
    }

    public function startGame(): void {
        try {
            $homeTeam = trim($_POST['home_team'] ?? '');
            $awayTeam = trim($_POST['away_team'] ?? '');

            if (empty($homeTeam) || empty($awayTeam)) {
                throw new \InvalidArgumentException('Team names cannot be empty');
            }

            $gameId = self::$scoreBoardService->startGame($homeTeam, $awayTeam);

            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'gameId' => $gameId, 'message' => 'Game started successfully']);
        } catch (\Exception $e) {
            header('Content-Type: application/json');
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function finishGame(): void {
        try {
            $gameId = $_POST['game_id'] ?? '';

            if (empty($gameId)) {
                throw new \InvalidArgumentException('Game ID is required');
            }

            self::$scoreBoardService->finishGame($gameId);

            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Game finished successfully']);
        } catch (\Exception $e) {
            header('Content-Type: application/json');
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function updateScore(): void {
        try {
            $gameId = $_POST['game_id'] ?? '';
            $homeScore = (int) ($_POST['home_score'] ?? 0);
            $awayScore = (int) ($_POST['away_score'] ?? 0);

            if (empty($gameId)) {
                throw new \InvalidArgumentException('Game ID is required');
            }

            self::$scoreBoardService->updateScore($gameId, $homeScore, $awayScore);

            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Score updated successfully']);
        } catch (\Exception $e) {
            header('Content-Type: application/json');
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function apiSummary(): void {
        $games = self::$scoreBoardService->getSummary();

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

        header('Content-Type: application/json');
        echo json_encode([
            'games' => $data,
            'totalGames' => count($data)
        ], JSON_PRETTY_PRINT);
    }
}