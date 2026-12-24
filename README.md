# Placement Job Portal

A web-based Job and Application Tracker Portal built with Laravel, Vue 3, Inertia.js, and Tailwind CSS.

## Technology Stack

- **Backend:** PHP 8.3+
- **Framework:** Laravel 13
- **Frontend:** Vue 3
- **Frontend Integration:** Inertia.js
- **Styling:** Tailwind CSS
- **Database:** MySQL
- **Dependency Management:** Composer and npm

## Prerequisites

Install the following tools before setting up the project:

- Laragon (with PHP 8.3+, MySQL, and Composer)
- Node.js 18+
- Git
- Visual Studio Code (recommended)

## Installation and Setup

### 1. Clone the Repository

```bash
git clone https://github.com/sanieya316/placement-job-portal.git
cd placement-job-portal
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Configure Environment

Create your local environment file:

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Configure MySQL Database

Start MySQL through Laragon.

Create a database named:

```text
placement_job_portal
```

Update the database settings in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=placement_job_portal
DB_USERNAME=root
DB_PASSWORD=
```

Use the username and password configured in your local MySQL installation.

Run migrations:

```bash
php artisan migrate
```

### 5. Install Frontend Dependencies

```bash
npm install
```

### 6. Build Frontend Assets

```bash
npm run build
```

### 7. Run the Application

Start the Laravel development server:

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

For frontend development with Vite, open another terminal and run:

```bash
npm run dev
```

## Project Structure

```text
placement-job-portal/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── .github/
├── .env.example
├── artisan
├── composer.json
└── package.json
```

## Git Branching Strategy

- `main` — Main project branch.
- `develop` — Development integration branch.
- `feat/w1-project-bootstrap` — Week 1 project setup and bootstrap work.

## Security Notes

- Never commit your `.env` file.
- Do not share passwords, API keys, or other secret credentials.
- The `vendor/` and `node_modules/` directories should not be committed.

## License

This project is developed for educational purposes.