# Project Overview

This is the InfixLMS application, a learning management system built with the Laravel framework. It appears to be a multi-tenant application, allowing for multiple institutions to use the same platform. The frontend is built using a mix of Vue.js and React, with assets compiled by Laravel Mix. The application has a rich feature set, including course and class management, quizzes, subscriptions, and payment processing.

# Building and Running

The project uses Composer for PHP dependencies and npm for frontend dependencies.

## Installation

1.  **Clone the repository:**
    ```bash
    git clone <repository-url>
    ```
2.  **Navigate to the project directory:**
    ```bash
    cd InfixLMS_v9.3.0 Application - Fresh Installation/upload
    ```
3.  **Install PHP dependencies:**
    ```bash
    composer install
    ```
4.  **Install frontend dependencies:**
    ```bash
    npm install
    ```
5.  **Create the `.env` file:**
    ```bash
    cp .env.example .env
    ```
6.  **Generate an application key:**
    ```bash
    php artisan key:generate
    ```
7.  **Run database migrations:**
    ```bash
    php artisan migrate
    ```

## Running the Application

*   **Development Server:**
    ```bash
    php artisan serve
    ```
*   **Frontend Development:**
    *   `npm run dev`: Compile assets for development.
    *   `npm run watch`: Watch for changes and recompile assets.
    *   `npm run prod`: Compile assets for production.

# Development Conventions

## Backend

*   The application follows the standard Laravel project structure.
*   The business logic is organized into modules, which can be found in the `Modules` directory.
*   Routes are defined in the `routes` directory, with `web.php` and `tenant.php` being the main entry points.

## Frontend

*   The frontend is built using a combination of Vue.js and React.
*   The main JavaScript entry point is `resources/js/app.js`.
*   SASS is used for styling, with the main file being `resources/sass/backend/app.scss`.
*   Frontend assets are compiled using Laravel Mix, with the configuration in `webpack.mix.js`.

## Database

*   The database schema is managed through Laravel migrations, located in the `database/migrations` directory.
*   The application uses a wide range of tables to support its features, including users, courses, lessons, quizzes, and subscriptions.
