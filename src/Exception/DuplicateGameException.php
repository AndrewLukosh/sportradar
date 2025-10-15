<?php

namespace App\Exception;

use Exception;

class DuplicateGameException extends Exception
{
    public function __construct(string $homeTeam, string $awayTeam)
    {
        parent::__construct(sprintf('Game between "%s" and "%s" already exists', $homeTeam, $awayTeam));
    }
}
