# Laravel Task Management

A small Laravel 11 task manager with MySQL persistence, project assignment, filtering, CRUD actions, completion status, and browser drag-and-drop prioritization.

## Requirements

- PHP 8.3 or newer with the `pdo_mysql` extension
- Composer 2
- MySQL 8 or MariaDB 10.6+
- Node.js 20+ and npm (only needed when rebuilding frontend assets)

## Local Setup

1. Clone the repository and enter the project directory.
2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Create the environment file and application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows PowerShell, use `Copy-Item .env.example .env`.

4. Create a MySQL database, then update `.env`:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=task_management
   DB_USERNAME=root
   DB_PASSWORD=your-password
   ```

5. Run migrations and optional seed data:

   ```bash
   php artisan migrate --seed
   ```

6. Start the application:

   ```bash
   php artisan serve
   ```

   Open `http://127.0.0.1:8000`.

## Features

- Create, edit, and delete tasks.
- Assign tasks to projects from a dropdown.
- Filter the task list by project and completion status.
- Drag tasks to reorder them; priorities are persisted as `1, 2, 3...` within the selected project.
- Toggle completion status without reloading the page.
- Create, edit, and delete projects. Deleting a project also soft-deletes its tasks.

## Production Deployment

1. Configure a production `.env` with `APP_ENV=production`, `APP_DEBUG=false`, a generated `APP_KEY`, and production MySQL credentials.
2. Install optimized dependencies and build assets if needed:

   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   ```

3. Run the database migration:

   ```bash
   php artisan migrate --force
   php artisan optimize
   ```

4. Point the web server document root at the `public/` directory. Ensure `storage/` and `bootstrap/cache/` are writable by the web-server user.
5. Configure the server to route requests through `public/index.php`. For queue or scheduled work, configure the appropriate Laravel worker and scheduler for the hosting environment.

## Testing

Run the test suite with:

```bash
php artisan test
```

