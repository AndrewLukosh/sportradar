<!DOCTYPE html>
<html>
<head>
    <title>Football World Cup Score Board - API Demo</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1000px; margin: 0 auto; }
        h1 { color: #333; text-align: center; }
        .stats { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #007bff; }
        .games-list { margin: 20px 0; }
        .game-item { display: flex; align-items: center; padding: 15px; background: white; gap: 15px; border-radius: 5px; margin-bottom: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .position { font-weight: bold; color: #007bff; min-width: 30px; }
        .teams { font-weight: bold; flex: 1; }
        .total-score { color: #28a745; font-weight: bold; }
        .api-info { background: white; padding: 20px; border-radius: 5px; margin: 20px 0; }
        .api-info h3 { color: #007bff; }
        .api-info pre { background: #f4f4f4; padding: 10px; border-radius: 4px; overflow-x: auto; }
        .api-link { margin-top: 30px; text-align: center; }
        .api-link a { color: #007bff; text-decoration: none; font-weight: bold; padding: 10px 20px; border: 2px solid #007bff; border-radius: 5px; }
    </style>
</head>
<body>
<div class="container">
    <h1>⚽ Football World Cup Score Board</h1>

    <div class="stats">
        <p><strong>Total Active Games:</strong> <?= $totalGames ?></p>
    </div>

    <?php if (count($games) > 0): ?>
        <h2>📊 Current Games Summary (Ordered by Total Score & Recent)</h2>
        <div class="games-list">
            <?php foreach ($games as $index => $game): ?>
                <div class="game-item">
                    <span class="position"><?= $index + 1 ?>.</span>
                    <span class="teams"><?= htmlspecialchars($game->getScoreString()) ?></span>
                    <span class="total-score">(Total: <?= $game->getTotalScore() ?>)</span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="api-info">
        <h3>📡 API Endpoints</h3>
        <p><strong>GET /api/summary</strong> - Get all games summary</p>
        <pre>curl http://localhost:8085/api/summary</pre>

        <p><strong>POST /api/start</strong> - Start a new game</p>
        <pre>curl -X POST http://localhost:8085/api/start \
  -d "home_team=Brazil" \
  -d "away_team=Argentina"</pre>

        <p><strong>POST /api/update</strong> - Update game score</p>
        <pre>curl -X POST http://localhost:8085/api/update \
  -d "game_id=GAME_ID_HERE" \
  -d "home_score=3" \
  -d "away_score=1"</pre>

        <p><strong>POST /api/finish</strong> - Finish a game</p>
        <pre>curl -X POST http://localhost:8085/api/finish \
  -d "game_id=GAME_ID_HERE"</pre>
    </div>

    <div class="api-link">
        <a href="/api/summary" target="_blank">View JSON API Response</a>
    </div>
</div>
</body>
</html>