# Football World Cup Score Board

A simple live football score board library that manages matches and scores for the FIFA World Cup. This application provides a clean API for scoreboard operations and runs entirely in Docker - no local PHP installation required.

## Quick Start

The easiest way to run this application is with Docker:

```bash
# Clone the repository
git clone <repository-url>
cd sportradar

# Start the application
docker-compose up -d --build

# Check that it's running
docker-compose ps
```

Open your browser and go to `http://localhost:8085` to see the scoreboard and API documentation.

## Requirements

- Docker Desktop (Windows/Mac) or Docker Engine (Linux)
- Docker Compose
- About 2GB of available RAM

## Installation

### Using Docker (Recommended - 100% Containerized)

This is the simplest way to run the application since it doesn't require any local PHP setup:

```bash
docker-compose up -d --build
```

To verify everything is working:

```bash
# Check container status
docker-compose ps

# View logs if needed
docker-compose logs scoreboard

# Test the API
curl http://localhost:8085/api/summary
```

## Features

The scoreboard library supports these operations:

1. **Start a game** - Initialize a match between two teams with initial score 0-0
2. **Update score** - Modify the current score for any active game
3. **Finish game** - Remove a completed match from the scoreboard
4. **Get summary** - Retrieve all games ordered by:
   - Total score (descending)
   - Most recently started (for games with same total score)

## API Endpoints

### GET /api/summary
Get all active games with their current scores, ordered by total score (desc) and start time (desc).

**Example:**
```bash
curl http://localhost:8085/api/summary
```

**Response:**
```json
{
  "games": [
    {
      "id": "game_123abc",
      "homeTeam": "Uruguay",
      "awayTeam": "Italy",
      "homeScore": 6,
      "awayScore": 6,
      "totalScore": 12,
      "startedAt": "2025-10-27 12:00:00"
    }
  ],
  "totalGames": 5
}
```

### POST /api/start
Start a new game with initial score 0-0.

**Parameters:**
- `home_team` (required) - Name of the home team
- `away_team` (required) - Name of the away team

**Example:**
```bash
curl -X POST http://localhost:8085/api/start \
  -d "home_team=Brazil" \
  -d "away_team=Argentina"
```

**Response:**
```json
{
  "success": true,
  "gameId": "game_123abc",
  "message": "Game started successfully"
}
```

### POST /api/update
Update the score of an existing game.

**Parameters:**
- `game_id` (required) - ID of the game to update
- `home_score` (required) - New home team score
- `away_score` (required) - New away team score

**Example:**
```bash
curl -X POST http://localhost:8085/api/update \
  -d "game_id=game_123abc" \
  -d "home_score=3" \
  -d "away_score=1"
```

**Response:**
```json
{
  "success": true,
  "message": "Score updated successfully"
}
```

### POST /api/finish
Finish a game and remove it from the scoreboard.

**Parameters:**
- `game_id` (required) - ID of the game to finish

**Example:**
```bash
curl -X POST http://localhost:8085/api/finish \
  -d "game_id=game_123abc"
```

**Response:**
```json
{
  "success": true,
  "message": "Game finished successfully"
}
```

### GET /scoreboard
View the scoreboard web interface with API documentation.

## Sample Data

The application includes some sample games to demonstrate functionality:

- Spain vs Brazil (10-2)
- Uruguay vs Italy (6-6)
- Mexico vs Canada (0-5)
- Germany vs France (2-2)
- Argentina vs Australia (3-1)

Games are displayed in order of total score (highest first), with ties broken by most recent start time.

## Troubleshooting

### Common Issues

**Container won't start:**
```bash
# Check the logs
docker-compose logs scoreboard

# Check if port 8085 is already in use
netstat -tulpn | grep :8085  # Linux/Mac
netstat -an | findstr :8085  # Windows
```

**Port conflicts:**
If port 8085 is already in use, you can change it in `docker-compose.yml`:
```yaml
ports:
  - "8086:8000"  # Use a different port
```

**Build issues:**
```bash
# Clean rebuild
docker-compose down
docker-compose build --no-cache
docker-compose up -d
```

**Container health check fails:**
```bash
# Check container status
docker-compose ps

# View detailed logs
docker-compose logs scoreboard

# Restart the container
docker-compose restart scoreboard
```

## Testing

To verify the application is working correctly:

```bash
# Quick health check
curl -I http://localhost:8085/scoreboard

# Test the API summary endpoint
curl http://localhost:8085/api/summary

# Test starting a new game
curl -X POST http://localhost:8085/api/start \
  -d "home_team=Brazil" \
  -d "away_team=Argentina"

# Get the game ID from the response, then test updating the score
curl -X POST http://localhost:8085/api/update \
  -d "game_id=GAME_ID_HERE" \
  -d "home_score=2" \
  -d "away_score=1"

# Test finishing a game
curl -X POST http://localhost:8085/api/finish \
  -d "game_id=GAME_ID_HERE"
```

All endpoints should return HTTP 200 (or 400 for validation errors). The `/scoreboard` endpoint returns HTML, while all `/api/*` endpoints return JSON data.

## Docker Commands

Common commands for managing the application:

```bash
# Start the application
docker-compose up -d

# Stop the application
docker-compose down

# View logs
docker-compose logs scoreboard

# Rebuild and restart
docker-compose up -d --build

# Check container status
docker-compose ps

# Clean up everything
docker-compose down --volumes --remove-orphans
```

## Technical Notes

- The application runs on PHP 8.2 with a built-in development server
- No external dependencies or databases required
- Container includes health checks for reliability
- Uses port 8085 by default to avoid conflicts with common development ports
