# Docker Setup for Tech School Management

This document explains how to run the Tech School Management application using Docker.

## Prerequisites

- Docker
- Docker Compose

## Quick Start

1. **Clone the repository and navigate to the project directory**

2. **Copy environment file**
   ```bash
   cp .env.example .env
   ```

3. **Update the .env file with Docker database settings**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=db
   DB_PORT=3306
   DB_DATABASE=tech_school
   DB_USERNAME=root
   DB_PASSWORD=password
   ```

4. **Build and start the containers**
   ```bash
   docker-compose up -d --build
   ```

5. **Generate application key**
   ```bash
   docker-compose exec app php artisan key:generate
   ```

6. **Run database migrations**
   ```bash
   docker-compose exec app php artisan migrate
   ```

7. **Seed the database (optional)**
   ```bash
   docker-compose exec app php artisan db:seed
   ```

8. **Set proper permissions**
   ```bash
   docker-compose exec app chown -R www-data:www-data storage bootstrap/cache
   ```

## Access the Application

- **Web Application**: http://localhost:8000
- **Database**: localhost:3306 (root/password)

## Useful Commands

**View logs:**
```bash
docker-compose logs -f app
```

**Stop containers:**
```bash
docker-compose down
```

**Rebuild containers:**
```bash
docker-compose up -d --build
```

**Access container shell:**
```bash
docker-compose exec app bash
```

**Run artisan commands:**
```bash
docker-compose exec app php artisan [command]
```

**Clear cache:**
```bash
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan route:clear
docker-compose exec app php artisan view:clear
```

## Development

For development, you can use the watch mode for assets:

```bash
docker-compose exec app npm run watch
```

## Production

For production deployment:

1. Update the `.env` file with production settings
2. Build with production optimizations:
   ```bash
   docker-compose -f docker-compose.prod.yml up -d --build
   ```

## Troubleshooting

**If you get permission errors:**
```bash
docker-compose exec app chmod -R 775 storage bootstrap/cache
```

**If the database connection fails:**
- Make sure the database container is running: `docker-compose ps`
- Check database logs: `docker-compose logs db`

**If assets are not loading:**
- Rebuild assets: `docker-compose exec app npm run prod`
- Clear cache: `docker-compose exec app php artisan cache:clear` 