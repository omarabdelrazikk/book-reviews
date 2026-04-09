# Book Review App

A Laravel book review application created as part of the Udemy course "Laravel Beginner Fundamentals".

## About

This project is a simple book review system built with Laravel, featuring:
- Book listings and CRUD operations
- User-created reviews
- Eloquent models for `Book`, `Review`, and `User`
- Database migrations and seeding
- Laravel routing, controllers, and views

## Course Reference

Built while following the Udemy course:
https://www.udemy.com/course/laravel-beginner-fundamentals/

## Installation

1. Copy `.env.example` to `.env`
2. Install PHP dependencies:
   ```bash
   composer install
   ```
3. Install frontend dependencies:
   ```bash
   npm install
   npm run dev
   ```
4. Generate app key:
   ```bash
   php artisan key:generate
   ```
5. Run database migrations:
   ```bash
   php artisan migrate
   ```

## Usage

Start the local server:
```bash
php artisan serve
```

Then open the application in your browser at `http://127.0.0.1:8000`.

## GitHub Push

To push this project to GitHub:
```bash
git init
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/yourusername/your-repo.git
git push -u origin main
```

> Replace `https://github.com/yourusername/your-repo.git` with your own repository URL.

## License

This project is licensed under the MIT License.
