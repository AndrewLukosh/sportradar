<?php

namespace App\Exception;

use Exception;

class InvalidScoreException extends Exception
{
    public function __construct(string $message = 'Invalid score provided')
    {
        parent::__construct($message);
    }
}
