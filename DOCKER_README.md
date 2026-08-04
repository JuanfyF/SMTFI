# Docker Configuration for SDFEI

This directory contains Docker configuration files to run the SDFEI project locally.

## Prerequisites

- Docker
- Docker Compose

## Quick Start

```bash
# Build and start all containers
make up

# Or manually
docker-compose up -d
```

## Available Services

| Service | Container | Port | Description |
|---------|-----------|------|-------------|
| PHP-FPM | sdfei-php | 9000 | PHP application server |
| MySQL | sdfei-mysql | 3306 | Database server |
| Nginx | sdfei-nginx | 80 | Web server (entry point) |

## Access Points

- **Main Application**: http://localhost
- **Legacy App (TIENDA)**: http://localhost/legacy/TIENDA/
- **Database**: localhost:3306 (root/secret)

## Make Commands

```bash
make up          # Start containers in background
make down        # Stop containers
make restart     # Restart containers
make build       # Rebuild containers (no cache)
make logs        # View container logs
make install     # Install PHP dependencies
make migrate     # Run database migrations
make seed        # Seed database
make test        # Run tests
make shell       # Access PHP container shell
make mysql       # Access MySQL CLI
make legacy      # Show legacy app URL
```

## First Time Setup

```bash
# 1. Build containers
make build

# 2. Start services
make up

# 3. Install dependencies and generate app key
make install

# 4. Run migrations (if applicable)
make migrate
```

## Environment Variables

Copy `.env.docker` to `laravel-app/.env` and adjust as needed:

```bash
cp .env.docker laravel-app/.env
```

## Stopping Services

```bash
make down

# To remove volumes (deletes database data)
docker-compose down -v
```
