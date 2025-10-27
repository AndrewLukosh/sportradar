<!DOCTYPE html>
<html>
<head>
    <title>Football World Cup Score Board</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        h1 { color: #333; text-align: center; margin-bottom: 30px; }
        .stats {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #007bff;
        }
        .stats strong { color: #007bff; }
        .games-list { margin: 20px 0; }
        .game-item {
            display: flex;
            align-items: center;
            padding: 15px;
            background: white;
            border-bottom: 1px solid #eee;
            gap: 15px;
            border-radius: 5px;
            margin-bottom: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .position { font-weight: bold; color: #007bff; min-width: 30px; }
        .teams { font-weight: bold; flex: 1; }
        .total-score { color: #28a745; font-weight: bold; }
        .no-games {
            text-align: center;
            padding: 40px;
            background: #f8f9fa;
            border-radius: 5px;
            color: #666;
            font-style: italic;
            border: 2px dashed #ddd;
        }
        .api-link {
            margin-top: 30px;
            text-align: center;
            padding: 20px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .api-link a {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
            padding: 10px 20px;
            border: 2px solid #007bff;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .api-link a:hover {
            background: #007bff;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Football World Cup Score Board</h1>

        <div class="stats">
            <p><strong>Total Active Games:</strong> <?= $totalGames ?></p>
        </div>

        <?php if (count($games) > 0): ?>
            <h2>Current Games Summary</h2>
            <div class="games-list">
                <?php foreach ($games as $index => $game): ?>
                    <div class="game-item">
                        <span class="position"><?= $index + 1 ?>.</span>
                        <span class="teams"><?= htmlspecialchars($game->getScoreString()) ?></span>
                        <span class="total-score">(Total: <?= $game->getTotalScore() ?>)</span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-games">
                <p>No active games at the moment.</p>
                <p>Games will appear here when they are started.</p>
            </div>
        <?php endif; ?>

        <div class="api-link">
            <a href="/scoreboard/api/summary">View JSON API</a>
        </div>
    </div>
</body>
</html>
