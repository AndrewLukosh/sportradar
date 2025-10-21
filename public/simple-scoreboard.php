<?php
// Simple Football Scoreboard Implementation
// This is a fallback implementation when Symfony dependencies are not available

class Game {
    public function __construct(
        public string $homeTeam,
        public string $awayTeam,
        public int $homeScore = 0,
        public int $awayScore = 0,
        public int $startTime = 0
    ) {
        if ($this->startTime === 0) {
            $this->startTime = time();
        }
    }
    
    public function getTotalScore(): int {
        return $this->homeScore + $this->awayScore;
    }
}

class ScoreBoard {
    private array $games = [];
    
    public function startGame(string $homeTeam, string $awayTeam): void {
        $key = $homeTeam . ' vs ' . $awayTeam;
        $this->games[$key] = new Game($homeTeam, $awayTeam);
    }
    
    public function updateScore(string $homeTeam, string $awayTeam, int $homeScore, int $awayScore): void {
        $key = $homeTeam . ' vs ' . $awayTeam;
        if (isset($this->games[$key])) {
            $this->games[$key]->homeScore = $homeScore;
            $this->games[$key]->awayScore = $awayScore;
        }
    }
    
    public function finishGame(string $homeTeam, string $awayTeam): void {
        $key = $homeTeam . ' vs ' . $awayTeam;
        unset($this->games[$key]);
    }
    
    public function getSummary(): array {
        $games = $this->games;
        
        // Sort by total score (desc) and most recently added (desc)
        uasort($games, function($a, $b) {
            $totalA = $a->getTotalScore();
            $totalB = $b->getTotalScore();
            
            if ($totalA === $totalB) {
                return $b->startTime <=> $a->startTime;
            }
            
            return $totalB <=> $totalA;
        });
        
        return $games;
    }
    
    public function getGamesCount(): int {
        return count($this->games);
    }
}

// Initialize scoreboard with sample data
$scoreboard = new ScoreBoard();
$scoreboard->startGame('Mexico', 'Canada');
$scoreboard->updateScore('Mexico', 'Canada', 0, 5);

$scoreboard->startGame('Spain', 'Brazil');
$scoreboard->updateScore('Spain', 'Brazil', 10, 2);

$scoreboard->startGame('Germany', 'France');
$scoreboard->updateScore('Germany', 'France', 2, 2);

$scoreboard->startGame('Uruguay', 'Italy');
$scoreboard->updateScore('Uruguay', 'Italy', 6, 6);

$scoreboard->startGame('Argentina', 'Australia');
$scoreboard->updateScore('Argentina', 'Australia', 3, 1);

// Handle different routes
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($path) {
    case '/scoreboard/api/summary':
        header('Content-Type: application/json');
        echo json_encode([
            'games' => array_values($scoreboard->getSummary()),
            'totalGames' => $scoreboard->getGamesCount()
        ]);
        break;
        
    case '/scoreboard/demo':
    case '/scoreboard':
    default:
        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Football World Cup Score Board</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; text-align: center; margin-bottom: 30px; }
        .game { display: flex; justify-content: space-between; align-items: center; padding: 15px; margin: 10px 0; background: #ecf0f1; border-radius: 5px; border-left: 4px solid #3498db; }
        .teams { font-weight: bold; font-size: 18px; }
        .score { font-size: 24px; font-weight: bold; color: #e74c3c; }
        .total { font-size: 14px; color: #7f8c8d; margin-left: 10px; }
        .stats { text-align: center; margin-top: 30px; padding: 20px; background: #34495e; color: white; border-radius: 5px; }
        .footer { text-align: center; margin-top: 20px; color: #7f8c8d; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏆 Football World Cup Score Board</h1>
        
        <?php if ($scoreboard->getGamesCount() > 0): ?>
            <?php foreach ($scoreboard->getSummary() as $key => $game): ?>
                <div class="game">
                    <div class="teams"><?= htmlspecialchars($game->homeTeam) ?> vs <?= htmlspecialchars($game->awayTeam) ?></div>
                    <div>
                        <span class="score"><?= $game->homeScore ?> - <?= $game->awayScore ?></span>
                        <span class="total">(Total: <?= $game->getTotalScore() ?>)</span>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <div class="stats">
                <strong>Total Games: <?= $scoreboard->getGamesCount() ?></strong>
            </div>
        <?php else: ?>
            <p style="text-align: center; color: #7f8c8d; font-size: 18px;">No games currently in progress.</p>
        <?php endif; ?>
        
        <div class="footer">
            <p><strong>Available Endpoints:</strong></p>
            <p>
                <a href="/scoreboard" style="color: #3498db;">/scoreboard</a> | 
                <a href="/scoreboard/demo" style="color: #3498db;">/scoreboard/demo</a> | 
                <a href="/scoreboard/api/summary" style="color: #3498db;">/scoreboard/api/summary</a>
            </p>
        </div>
    </div>
</body>
</html>
        <?php
        break;
}
?>
