# 🎓 Mentorify - Tutoring & Mentorship Platform

![Mentorify Banner](https://via.placeholder.com/1200x400/6D28D9/FFFFFF?text=Mentorify+Web+%26+Mobile)

Mentorify is a comprehensive, dual-platform (Web & Mobile) application designed to connect students with expert tutors. It features real-time scheduling, instant notifications, and a seamless dashboard for tutors to manage their classes and earnings.

## ✨ Features

* **Dual Platform:** Accessible via Web (Tutor/Admin Dashboard) and Mobile App (Student/Tutor App).
* **Real-time Notifications:** Powered by Laravel Reverb for instant booking alerts and updates.
* **Tutor Dashboard:** Comprehensive management of schedules, wallet balances, student history, and performance ratings.
* **Seamless Scheduling:** Easy-to-use booking system with calendar integration.
* **Modern UI/UX:** Built with Tailwind CSS and Alpine.js on the web for a highly responsive and interactive experience.

---

## 🛠️ Tech Stack

### Web & Backend (API)
* **Framework:** [Laravel 11](https://laravel.com/)
* **Frontend styling:** [Tailwind CSS](https://tailwindcss.com/)
* **Interactivity:** [Alpine.js](https://alpinejs.dev/)
* **WebSockets:** [Laravel Reverb](https://laravel.com/docs/reverb) (Real-time events)
* **Database:** MySQL

### Mobile Application
* **Framework:** [Flutter](https://flutter.dev/)
* **State Management:** [Riverpod](https://riverpod.dev/)
* **API Integration:** RESTful APIs connected to the Laravel Backend

---

## 🚀 Getting Started

Follow these instructions to get a copy of the project up and running on your local machine for development and testing purposes.

### Prerequisites
Make sure you have the following installed:
* PHP >= 8.2 & Composer
* Node.js & NPM
* Flutter SDK (for mobile)
* MySQL

### 1. Web & Backend Setup (Laravel)

```bash
# Clone the repository
git clone [https://github.com/yourusername/mentorify.git](https://github.com/yourusername/mentorify.git)

# Go into the backend directory
cd mentorify/backend

# Install PHP dependencies
composer install

# Install NPM dependencies
npm install

# Copy the environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure your database in the .env file, then run migrations & seeders
php artisan migrate --seed

# Build frontend assets
npm run build

# Start the Laravel development server
php artisan serve

# Start the Reverb WebSocket server (for real-time notifications)
php artisan reverb:start
