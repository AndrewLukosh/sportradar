<?php

namespace App\Exception;

use Exception;

class GameNotFoundException extends Exception
{
    public function __construct(string $gameId)
    {
        parent::__construct(sprintf('Game with ID "%s" not found', $gameId));
    }
}
