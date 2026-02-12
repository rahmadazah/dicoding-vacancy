# Dicoding Vacancy Management System

This project is a full-stack Dicoding Vacancy Management System with:

- **Backend:** Laravel REST API
- **Frontend:** Next.js
- **Testing:**
  - Backend: Unit & Integration Tests (PHPUnit)
  - Frontend: End-to-End Tests (Playwright)

---

## 1. Backend Setup

1. Go to the backend folder:
cd dicoding-vacancy-api

2. Install dependencies:
composer install

3. Copy environment file and generate key:
cp .env.example .env
php artisan key:generate

4. Run database migrations:
php artisan migrate

5. Start Laravel server:
php artisan serve

6. Run backend tests:
php artisan test

## 2. Frontend Setup

1. Go to the frontend folder:
cd dicoding-vacancy-fe

2. Install dependencies:
npm install

3. Start development server:
npm run dev

4. Run end-to-end tests:
npx playwright test