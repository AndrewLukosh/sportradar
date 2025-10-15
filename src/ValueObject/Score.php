<?php

namespace App\ValueObject;

class Score
{
    private int $home;
    private int $away;

    public function __construct(int $home, int $away)
    {
        if ($home < 0 || $away < 0) {
            throw new \InvalidArgumentException('Score values cannot be negative');
        }

        $this->home = $home;
        $this->away = $away;
    }

    public function getHome(): int
    {
        return $this->home;
    }

    public function getAway(): int
    {
        return $this->away;
    }

    public function getTotal(): int
    {
        return $this->home + $this->away;
    }

    public function isValid(): bool
    {
        return $this->home >= 0 && $this->away >= 0;
    }

    public function equals(Score $other): bool
    {
        return $this->home === $other->home && $this->away === $other->away;
    }

    public function __toString(): string
    {
        return sprintf('%d - %d', $this->home, $this->away);
    }
}
