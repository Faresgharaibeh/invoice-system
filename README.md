# Invoice Management System

A full-featured Invoice Management System built with Laravel.

## 🚀 Features

- User Authentication (Login / Register / Reset Password)
- Role-based Access (Admin / Staff)
- Client Management (CRUD)
- Invoice Management (CRUD)
- Invoice Items (dynamic)
- Payments system (partial & full payments)
- Invoice status tracking (Unpaid / Partial / Paid / Overdue)
- Reports dashboard with statistics
- Monthly Sales & Collections charts
- PDF invoice download
- Search & filtering
- Seeded demo data

---

## 🛠️ Tech Stack

- Laravel
- Blade (Frontend)
- Bootstrap 5
- MySQL / phpMyAdmin
- Chart.js
- DomPDF

---

## ⚙️ Installation

```bash
git clone https://github.com/YOUR_USERNAME/invoice-management-system.git
cd invoice-management-system

composer install
npm install

cp .env.example .env
php artisan key:generate

# Setup database in .env

php artisan migrate --seed

npm run dev
php artisan serve