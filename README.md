## Rentinis Project

This is a rental project that I created using Laravel 11. It is a project that allows homeowner to manage their rental property and tenant to rent the property. This project is still in development and will be updated from time to time.

- Homeowner can add their property to the system.
- Payroll.

## Main Objective

- Mobile Application For Homeowner and Tenant
- Admin Portal
- Payroll System

## Project Structure

- For Controller both Mobile and Admin Portal
  - directory For Mobile `app/Http/Controllers/Api/Mobile/Version/`
  - directory For Backend `app/Http/Controllers/Backend/Version/`
- For Model
  - directory For Mobile `app/Models`
  - directory For Backend `app/Models`
- For Route
  - directory For Mobile 
    - `routes/mobile/{{version}}/auth.php`
    - `routes/mobile/{{version}}/no_auth.php`
  - directory For Backend
    - `routes/backend/{{version}}/auth.php`
    - `routes/mobile/{{version}}/no_auth.php`
- For Middleware
  - directory For Mobile `app/Http/Middleware/Api/Mobile/Version/`
  - directory For Backend `app/Http/Middleware/Backend/Version/`
- For Request
  - directory For Mobile `app/Http/Requests/Api/Mobile/Version/`
  - directory For Backend `app/Http/Requests/Backend/Version/`
- For Resource
  - directory For Mobile `app/Http/Resources/Api/Mobile/Version/`
  - directory For Backend `app/Http/Resources/Backend/Version/`
- For Service
  - directory For Mobile `app/Services/{{main}}` 
    - example: /Attendances
- For Service Repository
  - directory For Mobile `app/Repositories/Api/Mobile/verison/`
  - directory For Backend `app/Repositories/Backend/verison/`
    - For divided method from controller to repository

## Project Setup and Installation

1. Clone Project `git clone {{repository}}`.
2. Run `Composer Install` or Update.
3. Run `npm install` or `yarn install`. is we use npm
4. Copy `.env.example` to `.env` and configure your database.
5. Is new run `php artisan migration` to create table.
6. Run `php artisan db:seed` to seed data.
7. Required `docker to install`
8. Run `docker compose up --build` to start the docker

## Project Host and Deployment

--- 
TO BE CONTINUED
---
