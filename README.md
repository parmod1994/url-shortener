

---

## ✔ Requirements Coverage

This project satisfies:

- Multi-company architecture
- Each company has multiple users
- User roles: SuperAdmin, Admin, Member
- Authentication using Laravel Breeze
- Role-based access using Spatie
- SuperAdmin creates new company + Admin
- Admin invites Admin/Member in same company
- Public redirect for short URLs
- Click tracking enabled

---

## 🧩 Tech Stack

- Laravel 12 (PHP 8.2)
- MySQL
- Laravel Breeze
- Spatie Roles & Permissions
- Blade + Tailwind CSS

---

## 🚀 Setup Instructions

Clone:
git clone https://github.com/parmod1994/laravel-url-shortener.git
cd <your-project-folder>

Install dependencies:
composer install
npm install
npm run build

Environment setup:
cp .env.example .env
php artisan key:generate

Update .env:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sembark
DB_USERNAME=root
DB_PASSWORD=

---

### 🛡️ Authentication & Roles Setup

Install Laravel Breeze:
composer require laravel/breeze --dev
php artisan breeze:install
npm install
npm run build
php artisan migrate

Install Spatie Permission:
composer require spatie/laravel-permission

Publish Spatie config:
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

Run migrations:
php artisan migrate

Seed roles and SuperAdmin:
php artisan db:seed

(OR full reset with seed)
php artisan migrate:fresh --seed

---

### ▶ Start Server

php artisan serve
Application URL: http://localhost:8000

---

## 🔑 Default SuperAdmin Login

Email: superadmin@sembark.test
Password: helloworld

---

## 🏛 Data Model (ERD)

Company (1) — (∞) Users (1) — (∞) URLs

Company:
- hasMany Users
- hasMany URLs

User:
- belongsTo Company
- hasMany URLs

Url:
- belongsTo Company
- belongsTo User

---

## 🔐 Role Rules

SuperAdmin:
- Invite only Admin
- Cannot create short URLs
- Can see all URLs

Admin:
- Invite Admin or Member in same company
- Cannot create short URLs
- Can see URLs NOT from their company

Member:
- Cannot invite
- Cannot create short URLs
- Can see URLs NOT created by themselves

---

## ✉️ Invitation Flow

SuperAdmin → Creates company + Admin  
Admin → Invites Admin/Member (same company)  
Member → No invitation access

---

## 🔗 URL Shortener Rules
- Short URL creation disabled for all roles (per assignment)
- Public redirect allowed without login
- Click count increments
- Random 8-character short code

Redirect Example:
GET /s/{code}

---

## 📊 Clients / Dashboard

SuperAdmin:
- View list of all client companies
- See total users, URLs, clicks

Admin:
- View team members in own company
- See member role, URL count, URL hits

---

## 🧪 Required Test Scenarios

- Admin & Member cannot create short URLs
- SuperAdmin cannot create short URLs
- SuperAdmin sees all companies' URLs
- Admin sees only URLs not from their own company
- Member sees URLs not created by themselves
- Public redirect should work without login

---



## 👨‍💻 Developer Info

Name: Parmod Sharma  
Role: Laravel Backend Developer  
Project: Sembark Tech Assignment

---

## 🔁 Common Commands Cheat Sheet

php artisan optimize:clear  
php artisan migrate:fresh --seed  
php artisan serve  

---



AI tools like ChatGPT were used for requirement analysis,
documentation formatting, and best-practice validation.
All architectural decisions, coding, debugging,
and final review were implemented manually.

