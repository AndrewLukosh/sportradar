# Football World Cup Score Board

A simple implementation of a live football score board that shows matches and scores.

## Installation

```bash
composer install
```

### Local Development

```bash
php -S localhost:8000 -t public/
```

### Docker

```bash
docker-compose up -d --build
```

Access the application at `http://localhost:8080`

## Features

The score board supports the following operations:

1. **Start a game** - Captures home and away team with initial score 0-0
2. **Update score** - Updates the score for a specific game
3. **Finish game** - Removes a match from the scoreboard
4. **Get summary** - Returns games ordered by total score (desc) and most recently added (desc)

## API Endpoints

- `GET /scoreboard` - View the score board
- `GET /scoreboard/demo` - Demo with sample data
- `GET /scoreboard/api/summary` - JSON API for game summary
