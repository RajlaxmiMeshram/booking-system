# 🌸 Aura Luxury Spa — Appointment Management System

A complete, production-ready **Spa Appointment Management System** built on Laravel, Livewire, and Tailwind CSS. The platform enables multi-branch reservation workflows, dynamic therapist schedule roster templates, automated WhatsApp bot client interactions, and dynamic business configuration profiles.

---

## 🛠️ Technology Stack

### Backend Core
* **Framework**: Laravel 12.x
* **Language**: PHP 8.2+
* **Database**: MySQL 8.x (Handles relational structures, indexes, and transactional integrity)
* **Caching & Queue Management**: Redis (via `predis/predis` package)
* **Queue Monitor**: Laravel Horizon (Advanced dashboard for background worker queues, retries, and job status)

### Frontend Core
* **UI reactivity**: Livewire 3.x (Server-driven dynamic templates without page reloads)
* **Styling**: Tailwind CSS 3.x (Compiled via Vite 6.x)
* **Interactive Canvas**: Alpine.js (Inline micro-interactions)
* **Appointment Calendar**: FullCalendar.js v6 (Handles scheduling, event loading, drag-and-drop rescheduling)
* **Drag & Drop**: Interact.js (Enables smooth visual rescheduling blocks)

### Communication Integrations
* **WhatsApp Cloud API**: Meta Business Graph API integration (API version `v25.0`)
* **SMS Gateway**: Twilio SMS (Configured dynamically in Settings)
* **Map Services**: Google Maps API Integration

---

## 📦 Installed Composer Packages

The project utilizes the following key packages:
1. `livewire/livewire` - Front-end component reactivity.
2. `spatie/laravel-permission` - Role-based authorization (`admin`, `therapist` guards).
3. `spatie/laravel-settings` - Database-driven configuration manager.
4. `laravel/horizon` - Redis queue monitoring dashboard.
5. `predis/predis` - Redis client adapter for PHP.
6. `intervention/image` - Image optimization and profile photo management.

---

## 🔑 Authentication & Seeded Credentials

The system seeds three default therapist profiles and a primary director/admin account. Run the database seeders (`php artisan db:seed`) to create these accounts.

### 1. Director / Administrator Account
* **Role**: `admin`
* **Email**: `admin@auraspa.com`
* **Password**: `password`
* **Access**: Can access all settings (business configuration, SMTP, Twilio API keys, WhatsApp API keys), branches, treatment catalog, therapist rosters, client database, and drag-and-drop scheduler.

### 2. Default Therapist Accounts
Therapists can also register themselves using the self-signup page. The seeded defaults are:
* **Role**: `therapist`
* **Password**: `password` (for all accounts)
* **Seeded Roster Profiles**:
  * **Ananya Sharma** | `ananya@auraspa.com` | *Senior Massage Therapist*
  * **Priya Patel** | `priya@auraspa.com` | *Aesthetic Skincare Specialist*
  * **Rohan Mehta** | `rohan@auraspa.com` | *Deep Tissue & Sports Therapist*
* **Access**: Accesses the dedicated Therapist Dashboard to check individual appointments, adjust weekly shift templates, and request leave periods/holidays.

---

## 🖥️ Platform Roles & Modules

### 1. Guest Booking Wizard (`/booking`)
* Step-by-step reservation wizard (Branch ➔ Treatment Category & Service ➔ Therapist ➔ Date & Time ➔ Details & Confirm).
* Checks real-time qualified therapist availability, weekly shift limits, and conflicting appointments.
* Dynamic currency symbol output based on settings.

### 2. Admin Scheduler Portal (`/admin/appointments`)
* Visual, color-coded weekly calendar view.
* Drag-and-drop bookings to instantly reschedule appointments (dispatches WhatsApp update notices).
* Management forms for branches, service catalogs, therapist profiles, and guest records.
* **Simulated WhatsApp Sandbox (`/admin/whatsapp/sandbox`)**: Simulated smartphone chat UI to interact with the booking bot (`Hi` or `Start` to test), inspect bot sessions, and monitor outgoing logs.
* **Visual Settings Dashboard**:
  * *General Settings*: Brand Name, Currency Symbol, Timezone, Contact Email/Phone.
  * *Third-Party APIs*: Google Maps Key, Twilio Account SID, Auth Token, Twilio Phone.
  * *Mail SMTP*: Mail Host, Port, Username/Password, Encryption, and Sender details.
  * *WhatsApp Credentials*: Meta Bearer Token, Phone ID, Webhook Verify Token.
  * *WhatsApp Templates*: Custom template values with supported variables.

### 3. Therapist Panel (`/therapist/dashboard`)
* Guarded dashboard allowing therapists to check their specific schedule bookings.
* Weekly Availability editor (toggle work days and set start/end times).
* Holiday Planner to register or cancel holidays and leaves.

### 4. Therapist Self-Registration (`/therapist/register`)
* Public signup portal allowing therapists to add themselves to the roster, select qualified treatments, choose their color identifier, and immediately start accepting bookings.

---

## 🚀 Local Installation & Configuration

### Prerequisites
* PHP 8.2+
* Composer
* Node.js & NPM
* MySQL 8
* Redis Server

### Steps to Run
1. **Clone & Install Dependencies**:
   ```bash
   composer install
   npm install
   ```

2. **Configure Environment File**:
   Copy `.env.example` to `.env` and fill out your database, Redis configurations.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Run Migrations & Seed Database**:
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Start Web Server & Compile Assets**:
   Run these in separate terminal windows:
   ```bash
   php artisan serve
   npm run dev
   ```

5. **Start Redis Queue Workers (via Horizon)**:
   ```bash
   php artisan horizon
   ```

6. **Expose Local Webhook (for Live WhatsApp Integration)**:
   Use Ngrok to tunnel the application port (`8000` by default):
   ```bash
   ngrok http 8000
   ```
   Add the public tunnel URL to your Meta Developer dashboard webhook configuration, targeting the `/webhook/whatsapp` endpoint.

---

## 🧪 Testing and Verification Flows
1. **Dynamic Config Verification**: Sign in as admin, go to settings, change the Spa Brand Name to "Mystic Aura Spa" and Currency to `$`. Check the booking wizard at `/booking` to confirm the brand title and price labels reflect the updates immediately.
2. **Availability Exclusions**: Sign in as a therapist, go to "Weekly Shift Availability", mark Sunday as unavailable, and register a holiday for next Friday. Open `/booking` and confirm that your profile is blocked and time-slots are omitted for those dates.
3. **Conversational Bot Simulation**: Go to `/admin/whatsapp/sandbox`, type `Hi`, select a branch, a treatment, a therapist, and a date/time to book a dynamic slot via simulated SMS chats.
