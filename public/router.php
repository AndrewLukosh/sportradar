<?php

// Simple API Router - Football World Cup Score Board

// Include required classes
require_once __DIR__ . '/../src/Entity/Game.php';
require_once __DIR__ . '/../src/Exception/GameNotFoundException.php';
require_once __DIR__ . '/../src/Exception/DuplicateGameException.php';
require_once __DIR__ . '/../src/Exception/InvalidScoreException.php';
require_once __DIR__ . '/../src/Service/ScoreBoardService.php';
require_once __DIR__ . '/../src/Handler/ScoreBoardHandler.php';

use App\Handler\ScoreBoardHandler;

// Initialize handler
$handler = new ScoreBoardHandler();

// Get the request URI and method
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Simple API routing
switch ($requestUri) {
    case '/':
    case '/scoreboard':
        $handler->showScoreboard();
        break;

    case '/api/summary':
    case '/scoreboard/api/summary':
        $handler->apiSummary();
        break;

    case '/api/start':
        if ($method === 'POST') {
            $handler->startGame();
        }
        break;

    case '/api/finish':
        if ($method === 'POST') {
            $handler->finishGame();
        }
        break;

    case '/api/update':
        if ($method === 'POST') {
            $handler->updateScore();
        }
        break;

    default:
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => '404 - Endpoint not found']);
        break;
}