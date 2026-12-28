# Task Manager

A lightweight task management application built with **Laravel 13**, **PHP (8.5)**, **MySQL**, and **Bootstrap 5**. The application allows users to create, organize, update, delete, and reorder tasks, with project-based filtering and persistent task priorities.

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Technology Stack](#technology-stack)
- [System Requirements](#system-requirements)
- [Installation and Setup](#installation-and-setup)
- [Database Configuration](#database-configuration)
- [Running the Application](#running-the-application)
- [Using the Application](#using-the-application)
- [Project Structure](#project-structure)
- [Production Build](#production-build)
- [License](#license)

## Overview

The Task Manager provides a simple interface for managing tasks across multiple projects. Users can create tasks, assign them to projects or leave them unassigned, filter the task list, and change task priorities through drag-and-drop interaction.

Task information and ordering are stored in the database, so changes remain available after refreshing the application.

## Features

### Task Management
- Create new tasks.
- View all existing tasks.
- Edit task names and project assignments.
- Delete tasks.
- Automatically record task creation and update timestamps.

### Project Organization
- Assign tasks to existing projects.
- Keep tasks unassigned when no project is selected.
- Filter tasks by individual project.
- View all tasks across projects.
- View unassigned tasks separately.

### Drag-and-Drop Prioritization
- Reorder tasks using drag-and-drop functionality.
- Automatically update task priorities after reordering.
- Persist the updated order in the database.
- Reordering is enabled when viewing an individual project or the unassigned task list.

### User Interface
- Responsive layout for desktop and mobile devices.
- Bootstrap-based styling.
- Form validation and user-friendly feedback messages.
- Confirmation before deleting a task.

## Technology Stack

| Component | Technology |
|---|---|
| Backend Framework | Laravel 13 |
| Programming Language | PHP 8.5 |
| Database | MySQL |
| Frontend | HTML5, CSS3, JavaScript |
| CSS Framework | Bootstrap 5 |
| Drag-and-Drop | SortableJS |
| Asset Bundler | Vite |
| Package Management | Composer and npm |

## System Requirements

Ensure the following software is installed:

- PHP 8.5 or higher
- Composer
- MySQL 8.0 or a compatible MySQL version
- Node.js and npm
- Laravel 13 compatible PHP extensions

## Installation and Setup

Follow these steps to set up the application locally.

### 1. Clone or Extract the Project

If using Git:

```bash
git clone https://github.com/mi-prakash/task-manager.git
cd task-manager
```

Alternatively, extract the submitted project ZIP file and open a terminal in the project directory.

### 2. Install PHP Dependencies

Install the Laravel dependencies using Composer:

```bash
composer install
```

### 3. Configure Environment Variables

Create your local environment configuration file:

```bash
cp .env.example .env
```

Generate the application encryption key:

```bash
php artisan key:generate
```

### 4. Install Frontend Dependencies

Install the required JavaScript packages:

```bash
npm install
```

### 5. Configure the Database

Create a MySQL database for the application.

For example:

```sql
CREATE DATABASE task_manager;
```

Update the database settings in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
```

Replace the database username and password with the credentials configured on your local machine.

### 6. Run Database Migrations and Seeders

Create the required database tables and insert the initial project records:

```bash
php artisan migrate --seed
```

The database seeder creates the following sample projects:

- Website Development
- Mobile Application
- Personal

The seeder uses `firstOrCreate`, so running it again will not create duplicate records for these project names.

### 7. Build Frontend Assets

Compile the frontend assets:

```bash
npm run build
```

The application is now ready to run.

## Running the Application

Start the Laravel development server:

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

To access the task list directly:

```text
http://127.0.0.1:8000/tasks
```

Keep the development server running while using the application.

## Using the Application

### Create a Task

1. Open the Task Manager.
2. Select **Add New Task**.
3. Enter a task name.
4. Select a project or choose **No Project (Unassigned)**.
5. Click **Create Task**.

### Filter Tasks

Use the project filter on the task list to display:

- All Projects
- An individual project
- Unassigned Tasks

### Edit a Task

1. Locate the task in the task list.
2. Click **Edit**.
3. Update the task name or project assignment.
4. Click **Save Changes**.

### Delete a Task

1. Locate the task.
2. Click **Delete**.
3. Confirm the deletion when prompted.

### Reorder Tasks

1. Select an individual project or **Unassigned Tasks** from the project filter.
2. Locate the drag handle beside a task.
3. Drag the task to its desired position.
4. The application automatically saves the new order and updates the corresponding priorities.

The **All Projects** view displays tasks from multiple projects together. Drag-and-drop reordering is intentionally disabled in this view to keep priority ordering scoped to a single project or the unassigned task list.

## Project Structure

The application follows Laravel's standard directory structure.

```text
task-manager/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── TaskController.php
│   │   │   └── TaskOrderController.php
│   │   └── Requests/
│   │       ├── StoreTaskRequest.php
│   │       └── UpdateTaskRequest.php
│   └── Models/
│       ├── Project.php
│       └── Task.php
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── ProjectSeeder.php
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       └── tasks/
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── index.blade.php
├── routes/
│   └── web.php
├── .env.example
├── composer.json
├── package.json
└── README.md
```

## Production Build

To compile optimized frontend assets for deployment:

```bash
npm run build
```

For a production deployment:

1. Configure the production environment variables.
2. Install PHP dependencies using `composer install --no-dev --optimize-autoloader`.
3. Install frontend dependencies and run the production build.
4. Run database migrations using `php artisan migrate --force`.
5. Configure the web server document root to point to Laravel's `public` directory.
6. Ensure the `storage` and `bootstrap/cache` directories are writable by the web server.
7. Set `APP_ENV=production` and `APP_DEBUG=false` in the production environment.

Refer to the official Laravel deployment documentation for additional deployment configuration:

https://laravel.com/docs/13.x/deployment

## License

This project was developed as a task management application assessment. All rights reserved by the respective project author.