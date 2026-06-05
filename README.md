# Hospital Management System

Full-stack HMS starter built with Laravel 12, React, Vite, Tailwind CSS, and MySQL.

## Modules Included

- Public site for visitors to request appointments without logging in
- Admin panel with demo login
- Doctor panel with demo login, patient request messages, scheduling, and rescheduling
- Department and doctor management schema
- Patient registration API and React form
- Appointment booking API and React form
- Rooms, admissions, medical records, prescriptions, invoices, and payments tables
- Seed data for doctors, departments, patients, rooms, appointments, admissions, records, and billing
- Dashboard API with live hospital counts and today's appointments

## Setup

Create a MySQL database:

```bash
mysql -u root -p -e "CREATE DATABASE hms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Update `.env` if your MySQL username or password is different:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hms
DB_USERNAME=root
DB_PASSWORD=
```

Install dependencies and prepare the database:

```bash
composer install
npm install
php artisan key:generate
php artisan migrate:fresh --seed
```

Run the app:

```bash
php artisan serve
npm run dev
```

Open `http://127.0.0.1:8000`.

## Panels

- Public site: `http://127.0.0.1:8000`
- Admin panel: `http://127.0.0.1:8000/admin`
- Doctor panel: `http://127.0.0.1:8000/doctor`

Demo logins:

```text
Admin:  admin@hms.test / password
Doctor: asha.mehta@hms.test / password
```

## Test

```bash
php artisan test
npm run build
```
