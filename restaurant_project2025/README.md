🍽️ Restaurant Management System

This is a Laravel-based Restaurant Management System that includes user authentication, admin dashboard, and integrated Stripe  payments.

🚀 Features

👥 User & Admin Authentication — Secure & Ready

Smooth, role-based auth out of the box:
- Register, login & logout for customers
- Password reset & email verification flows
- Admin account pre-seeded for immediate dashboard access
- Role-based access control: admins manage the system, users access customer features

Use the default seeded admin to explore the admin panel quickly (credentials listed below).

📋 Menu Management (CRUD for meals).

🛒 Reservations & Orders with dynamic management.

💳 Stripe (Test)  Integration for payments.

📊 Admin Dashboard to manage reservations, users, and notifications.

🔔 Notifications System for users (controlled by Admin).

🛠️ Installation Guide


Install Dependencies
composer install
npm install

Setup Environment File

Copy .env.example to .env

cp .env.example .env


Update your .env file:

APP_NAME="Restaurant"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant
DB_USERNAME=root
DB_PASSWORD=



4️⃣ Run Migrations & Seeders

This will create all tables and seed the Admin account.

php artisan migrate:fresh --seed


✅ Default Admin Credentials:

Email: admin@restaurant.com

Password: password123

5️⃣ Start the Development Server
php artisan serve

6️⃣ Compile Frontend Assets
npm run dev

👤 Creating a New User

You can register a user normally via the registration page.

💳 Stripe Test Card

Use the following card for testing payments:

Card Number: 4242 4242 4242 4242

Expiry Date: Any future date (e.g., 12/30)

CVC: Any 3 digits (e.g., 123)

Postal Code: Any 5 digits (e.g., 12345)

🧑‍💻 Development Commands
Command	Description
php artisan migrate:fresh --seed	Reset database & seed admin
php artisan serve	Start Laravel server
npm run dev	Compile assets
npm run build	Compile assets for production