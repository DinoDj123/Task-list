
# Task List App

A simple Task Management application built with **Laravel 12** and **Tailwind CSS**.  
This app allows you to create, view, edit, and manage tasks easily.

## Features

- CRUD operations for tasks:
  - **Create** new tasks
  - **Read** task details
  - **Update** existing tasks
- Task list with a numbered display
- Basic validation for task fields
- Responsive UI using **Tailwind CSS**
- Flash messages for successful actions

## Requirements

- PHP >= 8.1
- Composer
- Laravel 12
- Node.js & NPM (for Vite & Tailwind)
- Database (MySQL, SQLite, PostgreSQL, etc.)

## Installation

1. Clone the repository:

```bash
git clone https://github.com/yourusername/task-list.git
cd task-list
````

2. Install PHP dependencies:

```bash
composer install
```

3. Install Node.js dependencies:

```bash
npm install
npm run dev
```

4. Copy the `.env` file and generate an application key:

```bash
cp .env.example .env
php artisan key:generate
```

5. Set up your database in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

6. Run migrations:

```bash
php artisan migrate
```

## Usage

1. Start the development server:

```bash
php artisan serve
```

2. Open your browser and navigate to:

```
http://127.0.0.1:8000
```

3. You can now:

    * View the list of tasks
    * Create a new task
    * Edit existing tasks
    * Click on a task to see details
