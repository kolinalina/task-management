# Task Management

A full-stack task management application for creating, assigning, updating, commenting on, and exporting tasks.

## Built With

- Frontend: Next.js, React, Tailwind CSS
- Backend: Laravel, JWT authentication
- Database: SQLite
- Real-time: Laravel Reverb

## Features

- User login and JWT authentication
- Task creation and assignment
- Task status, priority, due date, and detail management
- Task comments and file attachments
- Bulk task updates and report export
- Real-time task and comment updates

## Requirements

- PHP 8.3+
- Composer
- Node.js and npm
- SQLite

## Backend Setup

```powershell
cd backend
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
php artisan serve
```

The API will run at `http://localhost:8000`.

For real-time updates, start Reverb in a second terminal:

```powershell
cd backend
php artisan reverb:start
```

For queued jobs, start the queue worker in a third terminal:

```powershell
cd backend
php artisan queue:work
```

## Frontend Setup

Create `frontend/.env.local`:

```env
NEXT_PUBLIC_REVERB_APP_KEY=your-reverb-app-key
NEXT_PUBLIC_REVERB_HOST=localhost
NEXT_PUBLIC_REVERB_PORT=8080
```

Then start the frontend:

```powershell
cd frontend
npm install
npm run dev
```

Open `http://localhost:3000`.

## Demo Account

If the database is seeded:

- Email: `admin@test.com`
- Password: `password123`

Other seeded users use the same password.

## Tests

```powershell
cd backend
php artisan test
```

![alt text](images/image.png)
![alt text](images/image-1.png)
![alt text](images/image-2.png)
![alt text](images/image-3.png)