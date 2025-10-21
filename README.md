# Football World Cup Score Board

A simple live football score board that displays matches and scores for the FIFA World Cup. This application runs entirely in Docker, so you don't need PHP installed on your machine.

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

Open your browser and go to `http://localhost:8085`

## Requirements

- Docker Desktop (Windows/Mac) or Docker Engine (Linux)
- Docker Compose
- About 2GB of available RAM

## Installation

### Using Docker (Recommended)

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

# Test the endpoints
curl http://localhost:8085/scoreboard
curl http://localhost:8085/scoreboard/api/summary
```

### Local Development

If you prefer to run the application locally:

**Requirements:**
- PHP 8.1 or higher

**Setup:**
```bash
php -S localhost:8000 -t public public/simple-scoreboard.php
```

Then open `http://localhost:8000` in your browser.

## Features

The scoreboard supports these basic operations:

1. **Start a game** - Initialize a match between two teams with score 0-0
2. **Update score** - Modify the current score for any active game
3. **Finish game** - Remove a completed match from the board
4. **Get summary** - View all games sorted by total score, then by start time

## API Endpoints

The application provides three endpoints:

- `GET /scoreboard` - Main scoreboard page (HTML)
- `GET /scoreboard/demo` - Same as above, shows sample data
- `GET /scoreboard/api/summary` - Game data in JSON format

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

# Test all endpoints
curl http://localhost:8085/scoreboard
curl http://localhost:8085/scoreboard/demo
curl http://localhost:8085/scoreboard/api/summary
```

All endpoints should return HTTP 200. The `/scoreboard` and `/scoreboard/demo` endpoints return HTML, while `/scoreboard/api/summary` returns JSON data.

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
