<?php

namespace App\Service;

use App\Entity\Game;
use App\Exception\GameNotFoundException;
use App\Exception\DuplicateGameException;
use App\Exception\InvalidScoreException;

class ScoreBoardService
{
    /**
     * @var Game[] In-memory storage for games
     */
    private array $games = [];

    /**
     * Start a new game with initial score 0-0
     */
    public function startGame(string $homeTeam, string $awayTeam): string
    {
        // Validate input
        if (empty($homeTeam) || empty($awayTeam)) {
            throw new InvalidScoreException('Team names cannot be empty');
        }

        if ($homeTeam === $awayTeam) {
            throw new InvalidScoreException('Home and away teams cannot be the same');
        }

        // Check for duplicate games
        foreach ($this->games as $game) {
            if (($game->getHomeTeam() === $homeTeam && $game->getAwayTeam() === $awayTeam) ||
                ($game->getHomeTeam() === $awayTeam && $game->getAwayTeam() === $homeTeam)) {
                throw new DuplicateGameException($homeTeam, $awayTeam);
            }
        }

        $game = new Game($homeTeam, $awayTeam);
        $this->games[$game->getId()] = $game;

        return $game->getId();
    }

    /**
     * Finish a game and remove it from the scoreboard
     */
    public function finishGame(string $gameId): void
    {
        if (!isset($this->games[$gameId])) {
            throw new GameNotFoundException($gameId);
        }

        unset($this->games[$gameId]);
    }

    /**
     * Update the score of an existing game
     */
    public function updateScore(string $gameId, int $homeScore, int $awayScore): void
    {
        if (!isset($this->games[$gameId])) {
            throw new GameNotFoundException($gameId);
        }

        if ($homeScore < 0 || $awayScore < 0) {
            throw new InvalidScoreException('Score cannot be negative');
        }

        $this->games[$gameId]->updateScore($homeScore, $awayScore);
    }

    /**
     * Get a summary of games ordered by total score (desc) and then by most recently started (desc)
     * 
     * @return Game[]
     */
    public function getSummary(): array
    {
        $games = array_values($this->games);

        // Sort by total score (descending) and then by start time (descending - most recent first)
        usort($games, function (Game $a, Game $b) {
            $totalScoreComparison = $b->getTotalScore() <=> $a->getTotalScore();
            
            if ($totalScoreComparison === 0) {
                // If total scores are equal, sort by start time (most recent first)
                return $b->getStartedAt() <=> $a->getStartedAt();
            }
            
            return $totalScoreComparison;
        });

        return $games;
    }

    /**
     * Get all active games
     * 
     * @return Game[]
     */
    public function getAllGames(): array
    {
        return array_values($this->games);
    }

    /**
     * Get a specific game by ID
     */
    public function getGame(string $gameId): Game
    {
        if (!isset($this->games[$gameId])) {
            throw new GameNotFoundException($gameId);
        }

        return $this->games[$gameId];
    }

    /**
     * Get the count of active games
     */
    public function getGamesCount(): int
    {
        return count($this->games);
    }

    /**
     * Clear all games (useful for testing)
     */
    public function clearAllGames(): void
    {
        $this->games = [];
    }
}
