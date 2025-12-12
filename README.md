# MyTask — Modern Personal Task Manager Built with Laravel 12

![Laravel 12](https://img.shields.io/badge/Laravel-12-ff2d20?style=for-the-badge&logo=laravel)
![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.4-06B6D4?style=for-the-badge&logo=tailwind-css)
![Alpine.js](https://img.shields.io/badge/Alpine.js-v3-06b6d4?style=for-the-badge&logo=alpine.js)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql)

A clean, beautiful, and fully functional **personal task management web app** built as a final year project using the latest Laravel stack (December 2025).

## Features

- Modern authentication (Register, Login, Email Verification) — Laravel Breeze customized
- Profile photo upload with hover effect
- Beautiful responsive dashboard with:
  - Real-time task statistics (Pending, Completed, High Priority)
  - Task list with priority color coding
  - One-click "Mark as Complete" toggle
  - Inline Edit & Delete actions
- Full CRUD for tasks (Create, Read, Update, Delete)
- Elegant modal for creating & editing tasks (Alpine.js powered)
- Task ownership protection using Laravel Policies
- Mobile-first & fully responsive design
- Clean, modern UI with Tailwind CSS + soft shadows + gradients

## Tech Stack & Architecture

| Layer              | Technology                          | Description                                    |
|--------------------|-------------------------------------|------------------------------------------------|
| Backend            | Laravel 12                          | Latest Laravel (2025)                          |
| Frontend           | Blade + Tailwind CSS + Alpine.js v3  | Lightweight, no heavy framework                |
| Database           | MySQL 8.0                           | Relational database                            |
| Authentication     | Laravel Breeze (heavily customized) | Secure auth with clean UI                      |
| File Storage       | Laravel Filesystem                  | Avatar upload to `public/storage/avatars`       |
| Styling            | Tailwind CSS 3.4 + custom design    | Modern, elegant, professional look             |
| Interactivity      | Alpine.js                           | Smooth modals & hover effects without Livewire  |
| Security           | Laravel Policies & Gates            | Users can only manage their own tasks          |

## Database Schema

```sql
users
├── id
├── name
├── email
├── password
├── avatar (nullable, default: default.jpg)
├── email_verified_at
├── remember_token
└── created_at, updated_at

tasks
├── id
├── user_id → users.id (foreign key, on delete cascade)
├── title
├── description (nullable)
├── due_date (datetime)
├── priority (enum: low, medium, high)
├── status (enum: pending, completed)
└── created_at, updated_at
