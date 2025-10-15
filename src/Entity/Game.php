<?php

namespace App\Entity;

use DateTime;

class Game
{
    private string $id;
    private string $homeTeam;
    private string $awayTeam;
    private int $homeScore;
    private int $awayScore;
    private DateTime $startedAt;

    public function __construct(string $homeTeam, string $awayTeam)
    {
        $this->id = uniqid('game_', true);
        $this->homeTeam = $homeTeam;
        $this->awayTeam = $awayTeam;
        $this->homeScore = 0;
        $this->awayScore = 0;
        $this->startedAt = new DateTime();
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getHomeTeam(): string
    {
        return $this->homeTeam;
    }

    public function getAwayTeam(): string
    {
        return $this->awayTeam;
    }

    public function getHomeScore(): int
    {
        return $this->homeScore;
    }

    public function getAwayScore(): int
    {
        return $this->awayScore;
    }

    public function getTotalScore(): int
    {
        return $this->homeScore + $this->awayScore;
    }

    public function getStartedAt(): DateTime
    {
        return $this->startedAt;
    }

    public function updateScore(int $homeScore, int $awayScore): void
    {
        if ($homeScore < 0 || $awayScore < 0) {
            throw new \InvalidArgumentException('Score cannot be negative');
        }

        $this->homeScore = $homeScore;
        $this->awayScore = $awayScore;
    }

    public function getScoreString(): string
    {
        return sprintf('%s %d - %s %d', $this->homeTeam, $this->homeScore, $this->awayTeam, $this->awayScore);
    }

    public function __toString(): string
    {
        return $this->getScoreString();
    }
}
