# Queue Management System - Backend

Laravel-based backend API with real-time WebSocket support using Reverb.

## Tech Stack
- Laravel 11
- MySQL
- Laravel Reverb (WebSockets)
- Broadcasting Events

## Features
- REST API for queue management
- Real-time broadcasting
- Multi-counter support
- Service type management
- Queue statistics

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
```

## Running
```bash
# Terminal 1
php artisan serve

# Terminal 2
php artisan reverb:start
```

## API Endpoints
- `GET /api/queues` - List queues
- `POST /api/queues` - Create queue
- `POST /api/queues/call-next` - Call next
- `GET /api/counters` - List counters

## Related Projects
- [Admin Panel](https://github.com/humphreyobure/queue-admin)
- [Kiosk Interface](https://github.com/humphreyobure/queue-kiosk)
- [Display System](https://github.com/humphreyobure/queue-management-display)