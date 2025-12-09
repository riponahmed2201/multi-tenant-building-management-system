# Multi-Tenant Building Management System

A robust, multi-tenant backend system for managing house owners, tenants, buildings, flats, and bills. Built with Laravel 11.

## Features

- **Multi-Tenant Isolation**: House Owners can only access their own data.
- **JWT Authentication**: Stateless authentication with role-based access control (Admin, Owner, Tenant).
- **Core Management**:
  - Admin: Manage Owners and Tenants.
  - House Owner: Manage Buildings, Flats, Bill Categories, and Bills.
  - Tenant: View assigned Flat and Bills.
- **Email Notifications**: Queued jobs for Bill Creation and Payment confirmations.

## Setup Instructions

### Prerequisites
- Docker & Docker Compose
- OR PHP 8.2+, Composer, MySQL local.

### Docker Setup (Recommended)
1. Clone the repository.
2. Run `docker-compose up -d --build`.
3. Enter the container: `docker-compose exec app sh` (or bash).
4. Install dependencies: `composer install`.
5. Copy env: `cp .env.example .env` (ensure DB_HOST=db, DB_CONNECTION=pgsql).
6. Generate key: `php artisan key:generate`.
7. Generate JWT Secret: `php artisan jwt:secret`.
8. Migrate and Seed: `php artisan migrate --seed`.
9. API is available at `http://localhost:8000/api`.

### Local Setup
1. `cd backend`
2. `composer install`
3. Configure `.env` with your MySQL credentials.
4. `php artisan migrate --seed`
5. `php artisan serve`

## System Architecture

### Diagram
```mermaid
graph TD
    Client[React/Vue Client] -->|JWT Auth| API[Laravel API]
    API -->|Auth Guard| JWT[JWT Provider]
    API -->|Read/Write| DB[(PostgreSQL Database)]
    API -->|Dispatch Jobs| Queue[Queue Worker]
    Queue -->|Send| Email[Email Service]
    
    subgraph Data Isolation
    OwnerA[House Owner A] -->|Access| DataA[Owner A Data]
    OwnerB[House Owner B] -->|Access| DataB[Owner B Data]
    DataA -.->|Restricted| OwnerB
    end
```

### Roles & Permissions
- **Admin**: Superuser. Can managing Users.
- **House Owner**: Can manage Buildings, Flats, Bills. Scoped to `owner_id`.
- **Tenant**: Read-only access to their assigned Flat and Bills.

## Scalability (1 Million Users)

To scale this system to 1 million users:

1. **Database Optimization**:
   - **Indexing**: Ensure `owner_id`, `tenant_id`, `building_id` are indexed (done in Schema).
   - **Sharding**: Shard the database by `owner_id`. Since data is isolated by owner, we can distribute owners across multiple database instances to reduce load.
   - **Read Replicas**: Use Read/Write splitting for high-traffic read operations (e.g., Tenants checking bills).

2. **Caching**:
   - Use **Redis** to cache frequent queries (e.g., Building lists, User profiles) and JWT tokens if needed (though JWT is stateless).
   - Cache API responses for static data (Bill Categories).

3. **Queue System**:
   - Offload all heavy tasks (Emails, PDF generation, Reporting) to RabbitMQ or Redis Queues.
   - Scale Queue Workers horizontally to handle bursts of bill generation at month-end.

4. **Load Balancing**:
   - Deploy backend behind a Load Balancer (AWS ALB / Nginx).
   - Run multiple instances of the Laravel App (Stateless) in containers (Kubernetes/ECS).

5. **Horizontal Scaling**:
   - Since the app is stateless (JWT), we can add more app servers indefinitely to handle request volume.
