# Event-Based Task Management System

A Laravel-based task management system with event-driven architecture, role-based access control, and RESTful API.

## Features

- ✅ **Authentication & Authorization**: User registration, login, and role-based access control (Admin/User)
- ✅ **Task Management**: Full CRUD operations for tasks with status tracking
- ✅ **Event-Driven Architecture**: Laravel Events & Listeners for task lifecycle
- ✅ **Queue System**: Background job processing for email notifications
- ✅ **RESTful API**: Sanctum-protected API endpoints
- ✅ **Frontend**: Modern Blade-based UI with Bootstrap 5
- ✅ **Database Logging**: Automatic logging of task events
- ✅ **Validation**: Comprehensive form and API validation
- ✅ **Error Handling**: Proper exception handling for API and web routes

## Requirements

- PHP >= 8.2
- Composer
- Node.js & NPM (for frontend assets)
- SQLite (default) or MySQL/PostgreSQL

## Installation

1. **Clone the repository** (or navigate to the project directory)

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database** (Edit `.env` file)
   ```env
   DB_CONNECTION=sqlite
   DB_DATABASE=/absolute/path/to/database/database.sqlite
   ```
   Or create the SQLite database:
   ```bash
   touch database/database.sqlite
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Seed the database** (optional, creates sample users and tasks)
   ```bash
   php artisan db:seed
   ```

7. **Install frontend dependencies** (if needed)
   ```bash
   npm install
   npm run build
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

9. **Start the queue worker** (in a separate terminal)
   ```bash
   php artisan queue:work
   ```

## Default Credentials

After seeding the database, you can use these credentials:

**Admin:**
- Email: `admin@example.com`
- Password: `password`

**User:**
- Email: `john@example.com`
- Password: `password`

## Project Structure

```
app/
├── Events/
│   ├── TaskCreated.php
│   └── TaskCompleted.php
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   └── TaskController.php
│   └── Requests/
│       ├── LoginRequest.php
│       ├── RegisterRequest.php
│       ├── StoreTaskRequest.php
│       └── UpdateTaskRequest.php
├── Jobs/
│   ├── SendTaskCreatedNotification.php
│   └── SendTaskCompletedNotification.php
├── Listeners/
│   ├── LogTaskCreated.php
│   ├── SendTaskCreatedEmail.php
│   └── SendTaskCompletedEmail.php
├── Models/
│   ├── Task.php
│   ├── TaskLog.php
│   └── User.php
└── Providers/
    └── EventServiceProvider.php

database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 2024_01_01_000001_create_tasks_table.php
│   └── 2024_01_01_000002_create_task_logs_table.php
└── seeders/
    └── DatabaseSeeder.php

resources/
└── views/
    ├── auth/
    │   ├── login.blade.php
    │   └── register.blade.php
    ├── layouts/
    │   └── app.blade.php
    ├── tasks/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   ├── edit.blade.php
    │   └── show.blade.php
    └── dashboard.blade.php

routes/
├── api.php
└── web.php
```

## API Endpoints

### Authentication

**POST** `/api/login`
- Description: Login and get API token
- Body: `{ "email": "user@example.com", "password": "password" }`
- Response: `{ "token": "...", "user": {...} }`

### Tasks (Protected - Requires Sanctum Token)

**GET** `/api/tasks`
- Description: Get all tasks (user's own tasks, or all tasks for admin)
- Headers: `Authorization: Bearer {token}`
- Response: `{ "success": true, "data": [...] }`

**POST** `/api/tasks`
- Description: Create a new task
- Headers: `Authorization: Bearer {token}`
- Body: `{ "title": "...", "description": "...", "status": "pending", "due_date": "2024-12-31" }`
- Response: `{ "success": true, "message": "...", "data": {...} }`

**PUT** `/api/tasks/{id}`
- Description: Update a task
- Headers: `Authorization: Bearer {token}`
- Body: `{ "title": "...", "status": "completed", ... }`
- Response: `{ "success": true, "message": "...", "data": {...} }`

**DELETE** `/api/tasks/{id}`
- Description: Delete a task
- Headers: `Authorization: Bearer {token}`
- Response: `{ "success": true, "message": "..." }`

## Web Routes

- `/` - Redirects to login
- `/login` - Login page
- `/register` - Registration page
- `/dashboard` - User dashboard
- `/tasks` - List all tasks
- `/tasks/create` - Create new task
- `/tasks/{id}` - View task details
- `/tasks/{id}/edit` - Edit task
- `/tasks/{id}/status` - Update task status (Admin only)

## Events & Listeners

### TaskCreated Event
Triggered when a new task is created.

**Listeners:**
- `SendTaskCreatedEmail`: Dispatches queued job to send email notification
- `LogTaskCreated`: Logs the event to `task_logs` table

### TaskCompleted Event
Triggered when a task status changes to "completed".

**Listeners:**
- `SendTaskCompletedEmail`: Dispatches queued job to send completion email

## Queue Configuration

The application uses database queues by default. Make sure to:

1. Run migrations (creates `jobs` table)
2. Start queue worker: `php artisan queue:work`

Queue configuration is in `config/queue.php` (default: `database`).

## Database Schema

### users
- `id` (primary key)
- `name`
- `email` (unique)
- `password` (hashed)
- `role` (enum: 'admin', 'user')
- `timestamps`

### tasks
- `id` (primary key)
- `title`
- `description` (nullable)
- `status` (enum: 'pending', 'in_progress', 'completed')
- `due_date` (nullable)
- `created_by` (foreign key -> users.id)
- `timestamps`

### task_logs
- `id` (primary key)
- `task_id` (foreign key -> tasks.id)
- `event_type` (string)
- `description` (nullable)
- `timestamps`

## Role-Based Access Control

### User Role
- Can create, view, edit, and delete their own tasks
- Cannot view or modify other users' tasks
- Cannot change task status directly (must use edit form)

### Admin Role
- Can view all users' tasks
- Can change task status directly via dropdown
- Can manage any task

## Testing

Run the test suite:
```bash
php artisan test
```

## Requirements Checklist

✅ **Authentication & Roles**
- User registration and login
- Two roles: Admin and User
- Role-based access control

✅ **Task Management (CRUD)**
- Create, Read, Update, Delete tasks
- Task fields: Title, Description, Status, Due Date, Created By
- Users can view their own tasks
- Admins can view all tasks and change status

✅ **Event-Based Process**
- TaskCreated event with listeners (email + logging)
- TaskCompleted event with listener (email notification)
- Events logged to task_logs table

✅ **Queue & Jobs**
- Database queue configured
- Email sending queued
- Background jobs implemented

✅ **REST API**
- POST /api/login
- GET /api/tasks
- POST /api/tasks
- PUT /api/tasks/{id}
- DELETE /api/tasks/{id}
- Sanctum authentication
- JSON responses with proper HTTP status codes

✅ **Frontend**
- Login/Register pages
- Dashboard showing task list
- Task creation form
- Status update option (for admins)

✅ **Database Design**
- Tables: users, tasks, task_logs
- Migrations and seeders
- Proper foreign keys

✅ **Validation & Error Handling**
- Form validation using Laravel Form Requests
- API validation responses
- Basic exception handling

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For issues or questions, please open an issue on the repository.
