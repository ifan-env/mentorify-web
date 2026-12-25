# Mentorify Web & API

> A Laravel 11 tutoring marketplace web platform and REST API connecting students and tutors for online mentoring, scheduling, Midtrans payments, real-time chat, and automated Google Meet sessions.

![Tech Stack](https://img.shields.io/badge/Stack-Laravel%2011%20%7C%20PHP%208.2-blue)
![Status](https://img.shields.io/badge/Status-Portfolio%20Archive%20(Decommissioned)-lightgrey)

## Overview & Problem Statement

Students looking for personalized online mentoring often face fragmented workflows: finding vetted tutors, checking real-time availability, paying for sessions, coordinating video call links, and exchanging feedback across separate tools. **Mentorify** centralizes this workflow into a single backend serving three web portals (public landing/learning materials, tutor workspace, and admin moderation panel) alongside a Sanctum-authenticated REST API for the companion Flutter mobile application.

## Key Features

- **Role-Based Web Portals & Mobile REST API:** Supports Admin, Tutor, and Student flows via Laravel Breeze session auth, Google OAuth (Socialite), email OTP verification, Laravel Sanctum API tokens, and a Flutter WebView onboarding bridge.
- **Tutor Schedule Management & Recurring Slots:** Web and mobile API CRUD for mentoring slots with date/month/year calendar filtering, booked-schedule edit/delete protection, and automatic 4-week recurring slot generation (`repeat_days`).
- **Tutor Analytics Dashboard:** Aggregates wallet balance, daily/weekly revenue, completed session counts, unique students, upcoming meetings, and rating summaries across both the web dashboard and mobile API.
- **Student Rating & Review System:** Restricts reviews to completed bookings (1–5 stars with comments), tracks star distribution percentages, and supports subject-grouped review filtering for tutors.
- **Payment & Automated Video Class Provisioning:** Integrates Midtrans Snap checkout with SHA-512 webhook signature verification and automated Google Meet link generation via the Google Calendar API.
- **Real-Time Chat & Multi-Channel Notifications:** Private WebSocket chat channels powered by Laravel Reverb, database notifications, Firebase Cloud Messaging (HTTP v1) push notifications, and an Artisan command/job for class completion reminders.
- **Tutor Onboarding with PDF CV Parsing & Admin Moderation:** Extracts structured profile details from uploaded PDF CVs (`CvParserService`), supports tutor approval workflows, wallet/withdrawal management, bilingual (`id`/`en`) landing pages, and learning materials search.

## My Role & Contributions

This was a **team project**. My personal contributions focused on:

- **Tutor Schedule Management (`Tutor\ScheduleController`, `Api\tutor\ScheduleController`):** Implemented schedule CRUD for both the web portal and Flutter mobile API, date/month/year calendar filtering, booked-slot modification guards, and 4-week recurring slot creation (`repeat_days`).
- **Tutor Dashboard (`Tutor\DashboardController`, `Api\tutor\DashboardController`):** Built tutor analytics endpoints and dashboard views aggregating wallet balances, daily/weekly earnings, completed session progress, unique student counts, upcoming booked classes, and recent feedback.
- **Rating & Review Module (`Tutor\ReviewController`, `Api\BookingController::review`):** Built the post-completion review submission flow and tutor review analytics with 1–5 star distribution percentages and subject-based filtering.
- **Selected REST API Endpoints (`routes/api.php`):** Built and integrated Sanctum-authenticated JSON endpoints consumed by the companion Flutter mobile application.

## Tech Stack

| Layer | Technology | Purpose |
| :--- | :--- | :--- |
| **Backend / API** | Laravel 11, PHP 8.2, Sanctum, Socialite, Breeze | Web portals, REST API, OAuth, OTP & token authentication |
| **Real-Time & Push** | Laravel Reverb, Laravel Echo, Pusher JS, FCM HTTP v1 | Private WebSocket chat channels and mobile push notifications |
| **Frontend** | Blade, Tailwind CSS, Alpine.js, Vite | Public landing pages, tutor workspace, and admin dashboard UI |
| **Database** | MySQL (`AFTER INSERT` trigger, Eloquent / Query Builder) | Relational storage for users, schedules, bookings, transactions, wallets, and reviews |
| **Integrations** | Midtrans Snap PHP SDK, Google Calendar/Meet API, Smalot PDF Parser | Payments, automated video meeting links, and PDF CV parsing |

## System Architecture

```mermaid
flowchart LR
    WebClient[Web Browser - Blade / Alpine.js] -->|Session Auth / Blade| Laravel[Laravel 11 Backend]
    MobileClient[Flutter Mobile App] -->|Sanctum REST API + Reverb WebSockets| Laravel
    Laravel --> DB[(MySQL Database)]
    Laravel -->|Snap Checkout| Midtrans[Midtrans Snap Payment Gateway]
    Midtrans -->|SHA-512 Webhook Callback| Laravel
    Laravel --> GMeet[Google OAuth & Calendar/Meet API]
    Laravel --> FCM[Firebase Cloud Messaging v1]
```

## Demo & Visuals

> **Deployment Status:** The live server has been **decommissioned**. This repository is maintained as a read-only portfolio archive reflecting the original team codebase.

- **Demo Video:** `[INSERT_LIVE_OR_VIDEO_LINK]`
- **Screenshots:**

| Tutor Dashboard | Schedule Management |
| :---: | :---: |
| ![Tutor Dashboard](docs/screenshots/tutor-dashboard.png) | ![Schedule Management](docs/screenshots/schedule-management.png) |

## Local Setup Instructions

```bash
# 1. Clone the repository
git clone https://github.com/ifan-env/mentorify-web.git
cd mentorify-web

# 2. Configure environment variables
cp .env.example .env
# Fill in your MySQL database, Midtrans, Google, Reverb, and Firebase credentials in .env

# 3. Install dependencies
composer install
npm install

# 4. Generate application key, migrate & seed database, and link storage
php artisan key:generate
php artisan migrate --seed
php artisan storage:link

# 5. Start local servers (in separate terminals)
php artisan serve
php artisan reverb:start
npm run dev
```

> **Setup Notes:**
> - **MySQL** is recommended over the default SQLite stub because migration `2026_04_26_122033_create_wallet_trigger_after_user_insert` uses MySQL `AFTER INSERT` trigger syntax.
> - `CvParserService`, `GoogleMeetService`, and `FcmNotificationService` reference `smalot/pdfparser`, `google/apiclient`, and `google/auth`, which are currently not listed in `composer.json`. Install them via Composer if you plan to run those integrations locally.

## Known Limitations & Future Improvements

This repository preserves the original team codebase as an archive. The following technical debt items were intentionally documented rather than refactored:

1. **Duplicate Unauthenticated Admin & Debug Routes (`routes/web.php`):** Duplicate `/admin/*` and `/admin/withdrawals/*` routes exist outside the `['auth', 'role:admin']` middleware group, alongside `/test-meet`, `/test-booking-meet/{id}`, and a leftover `dd()` in `WebviewTutorController::handle()`. **Future Improvement:** Consolidate all admin routes under `['auth', 'role:admin']` and remove debug routes and `dd()` calls.
2. **Payment Webhook Concurrency, Sync External Calls & Withdrawal Refund Gap:** `CheckoutController::notificationHandler()` updates transaction/wallet state without `DB::transaction()` and pessimistic row locking (`lockForUpdate()`), invokes Google Meet creation synchronously inside the webhook, hardcodes `Config::$isProduction = false`, and `Admin\WithdrawalController::reject()` does not refund the deducted tutor wallet balance. **Future Improvement:** Wrap financial mutations in atomic transactions with row locks, dispatch Google Meet provisioning to an async queue job, load `midtrans.is_production` via `config()`, and refund wallet balance atomically on withdrawal rejection.
3. **Dashboard Query Redundancy, Schedule Overlap & Review Aggregation Scalability:** `Tutor\DashboardController::index()` executes redundant queries per request (calling weekly income, weekly student, and rating helpers twice each), `Tutor\ReviewController::getOverviewStats()` loads all ratings into PHP memory (`pluck()`) without pagination, and `ScheduleController` lacks time-slot overlap validation and blocks editing schedules that only have canceled bookings. **Future Improvement:** Cache/consolidate dashboard aggregates, compute star distribution via SQL `GROUP BY`, paginate reviews, and enforce interval-overlap checks (`start_time < existing.end_time AND end_time > existing.start_time`).
4. **Direct `env()` Calls & Missing Composer Packages:** `CheckoutController` and `FcmNotificationService` call `env()` directly outside `config/` (which returns `null` when `php artisan config:cache` is active), and `smalot/pdfparser`, `google/apiclient`, and `google/auth` are omitted from `composer.json`. **Future Improvement:** Move all environment reads into `config/*.php` and declare all runtime packages in `composer.json`.
5. **Side Effects in `GET /api/my-schedules/{studentId}`:** `Api\BookingController::mySchedules()` scans and updates all expired `confirmed` bookings on every GET request. **Future Improvement:** Offload auto-completion to a scheduled Artisan command (`Schedule::command(...)`).
