# Dockerization Plan for Ariba SOC Admin

## 1. Executive Summary
This document outlines the architecture and steps to containerize the Ariba SOC Admin application using Docker. The goal is to provide a consistent, portable development and production environment that supports Laravel 11, MySQL, Redis, and real-time WebSockets (Reverb).

## 2. Architecture

We will use **Docker Compose** to orchestrate the following services:

```mermaid
graph TD
    User([User Request]) --> Nginx[Nginx Gateway]
    Nginx -- "HTTP :80" --> App[App Service (PHP-FPM)]
    Nginx -- "WS :8080" --> Reverb[Reverb Service (WebSockets)]
    App --> MySQL[(MySQL Database)]
    App --> Redis[(Redis Cache/Queue)]
    Reverb --> Redis
    Worker[Queue Worker] --> Redis
    Scheduler[Task Scheduler] --> MySQL
    Scheduler --> App
```

### Services Breakdown

| Service | Image | Purpose | Ports |
| :--- | :--- | :--- | :--- |
| **nginx** | `nginx:alpine` | Web Server & Reverse Proxy | 80, 443 |
| **app** | `php:8.2-fpm` (Custom) | Main Application Logic | 9000 (Internal) |
| **mysql** | `mysql:8.0` | Primary Database | 3306 (Internal) |
| **redis** | `redis:alpine` | Cache, Session, Queues | 6379 (Internal) |
| **reverb** | `php:8.2-fpm` (Custom) | Real-time WebSocket Server | 8080 (Internal) |
| **worker** | `php:8.2-fpm` (Custom) | Background Queue Processing | N/A |
| **scheduler** | `php:8.2-fpm` (Custom) | Cron Job Runner | N/A |

> **Note**: For optimization, `app`, `reverb`, `worker`, and `scheduler` will share the same custom Docker image/build context to save space, but run different entry commands.

## 3. Implementation Steps

### Step 1: Create Docker Configuration Config
We will create a `docker/` directory to house configuration files.

- `docker/php/Dockerfile`: Multi-stage build (potentially) or dev build installing PHP extensions (`pdo_mysql`, `redis`, `pcntl`, `bcmath`, `gd`, `zip`).
- `docker/nginx/default.conf`: Nginx configuration to handle PHP-FPM proxying and WebSocket upgrade headers for Reverb.
- `docker/entrypoint.sh`: Script to handle permission fixing and startup commands.

### Step 2: Create `docker-compose.yml`
Define the services, networks, and volumes.
- **Volumes**:
  - `mysqldata`: Persist database.
  - `redisdata`: Persist cache (optional).
  - `.` -> `/var/www/html`: Bind mount for development to allow live code editing.

### Step 3: Environment Configuration
- Update `.env` to use Docker service names as hostnames:
  - `DB_HOST=mysql`
  - `REDIS_HOST=redis`
  - `WAZUH_API_URL` (Needs to be reachable from inside container, or use host networking if Wazuh is external).

### Step 4: Build and Run
```bash
docker-compose up -d --build
docker-compose exec app npm install && npm run build
docker-compose exec app php artisan migrate
```

## 4. Proposed File Structure

```text
/
├── docker/
│   ├── nginx/
│   │   └── default.conf
│   └── php/
│       ├── Dockerfile
│       └── local.ini
├── docker-compose.yml
└── ... (Project Files)
```

## 5. Prerequisities & Caveats
- **Wazuh Connection**: If Wazuh Manager is running on the host machine or another server, ensure the container can reach it. If on host, use `host.docker.internal` (Windows/Mac) or the host IP.
- **Reverb Config**: Ensure `REVERB_HOST` is set to `0.0.0.0` inside the container so it accepts external connections from the Nginx proxy.

## 6. Verification Plan
- [ ] Build containers successfully.
- [ ] Verify `localhost` loads the login page.
- [ ] Test Login (Database connectivity).
- [ ] Test WebSocket connection (Reverb) via dashboard real-time updates.
- [ ] Test Background Jobs (Queue Worker).
