# Example PHP Project

A minimal PHP project with Composer, PHPUnit, and Docker Compose.

## Requirements

- Docker & Docker Compose
- Or: PHP 8.5+ and Composer (for local development)

## Quick Start

### Using Docker

```bash
# Install dependencies (first time only)
docker compose run --rm app composer install

# Run tests
docker compose --profile test run --rm phpunit
```

For an interactive shell in a running container:
```bash
docker compose up -d
docker compose exec app composer install  # or any other command
```

### Using PHP locally

```bash
# Install dependencies
composer install

# Run tests
./vendor/bin/phpunit
```

## Project Structure

```
├── src/           # Application source code
├── tests/         # PHPUnit tests
├── composer.json  # PHP dependencies
├── phpunit.xml    # PHPUnit configuration
├── Dockerfile     # PHP 8.5 + Composer image
└── docker-compose.yml
```

## Running Tests

| Environment | Command |
|-------------|---------|
| Docker | `docker compose --profile test run --rm phpunit` |
| Local | `./vendor/bin/phpunit` |
