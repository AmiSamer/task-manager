# Task Manager

A modern, user-friendly task management web application built with Laravel. Organize your tasks into projects, drag and drop to reorder priorities, and manage your workflow efficiently.

## Features

- Project Management: Create and organize tasks by projects
- Task Management: Add, edit, and delete tasks
- Drag & Drop: Reorder tasks by dragging and dropping
- Modern UI: Beautiful Bootstrap 5 interface with responsive design
- Filtering: Filter tasks by project
- Fast & Lightweight: Built with Laravel 11 and optimized for performance

## Requirements

Before you begin, ensure you have the following installed on your system:

- PHP version >= 8.3
- Composer
- Node.js >= 18.x


## Installation

### Step 1: Download uploaded zip


### Step 2: Install PHP Dependencies

```bash
composer install
```
### Step 4: Environment Configuration

Set up .env file

### Step 5: Configure Database

update the `.env` file:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager_db
DB_USERNAME=your_username
DB_PASSWORD=your_password


### Step 6: Run Migrations

Create the database tables:

```bash
php artisan migrate
```

## Running the Application

### Development Server

Start the Laravel development server:

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`


## Deployment

### Production Deployment Steps

#### 1. Server Requirements

- PHP >= 8.3
- Web server (Apache)
- Database (MySQL)

#### 2. Prepare the Application

```bash
# Install dependencies
composer install --optimize-autoloader --no-dev


# Set environment to production
php artisan key:generate
```

#### 3. Configure Environment Variables

Edit `.env` file for production:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager_db
DB_USERNAME=your_username
DB_PASSWORD=your_secure_password
```

#### 4. Optimize Application

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize
```

#### 5. Run Migrations

```bash
php artisan migrate --force
```

#### Shared Hosting (cPanel)

1. Upload files via FTP/SFTP
2. Set document root to `public` folder
3. Configure database in cPanel
4. Update `.env` with database credentials
5. Run migrations via SSH or cPanel terminal



## Project Structure

```
task-manager/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── TaskController.php
│   │       └── ProjectController.php
│   └── Models/
│       ├── Task.php
│       └── Project.php
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_projects_table.php
│   │   └── 2024_01_01_000002_create_tasks_table.php
│   └── database.sqlite
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php
│   │   └── tasks/
│   │       └── index.blade.php
│   ├── css/
│   └── js/
├── routes/
│   └── web.php
├── public/
└── .env
```

## Technologies Used

- **Backend**: Laravel 11
- **Frontend**: Bootstrap 5, Bootstrap Icons
- **JavaScript**: SortableJS (for drag & drop)
- **Database**:  MySQL

## API Routes

- `GET /` - Display tasks index page
- `POST /projects` - Create a new project
- `POST /tasks` - Create a new task
- `PUT /tasks/{id}` - Update a task
- `DELETE /tasks/{id}` - Delete a task
- `POST /tasks/reorder` - Reorder tasks (AJAX)


## Support

For issues and questions, please contact me.

---

**Happy Task Managing! 🚀**
