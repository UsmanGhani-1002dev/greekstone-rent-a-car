# Greekstones Rent a Car 🚗

![Laravel](https://img.shields.io/badge/laravel-%23FF2D20.svg?style=for-the-badge&logo=laravel&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/tailwindcss-%2338B2AC.svg?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Vite](https://img.shields.io/badge/vite-%23646CFF.svg?style=for-the-badge&logo=vite&logoColor=white)
![PHP](https://img.shields.io/badge/php-%23777BB4.svg?style=for-the-badge&logo=php&logoColor=white)

Greekstones Rent a Car is a premium web application developed for a family-run car rental business based in **Kefalonia (Cephalonia), Greece**. The platform provides a seamless booking experience for tourists and locals, featuring a dynamic fleet management system and secure payment integration.

---

## ✨ Key Features

-   **Dynamic Reservation System**: Multi-step booking process with real-time availability and location-based logic (Airport, Port, Bus Stations).
-   **Fleet Management**: Categorized car listings with specifications (Automatic/Manual, AC, Doors, etc.).
-   **Seasonal Pricing**: Fully automated pricing engine based on seasons and car categories.
-   **CMS & Website Management**: Manage banners, menus, informational pages, and uploads directly from the admin panel.
-   **Secure Payments**: Integrated with **Stripe** for safe and reliable transaction processing.
-   **Discount Engine**: Support for special discount codes and Greekstones Club member benefits.
-   **Multilingual Support**: Fully localized in English and Greek.
-   **Modern UI**: Responsive design built with **Tailwind CSS** and interactive elements using **Swiper.js**.

---

## 🛠️ Tech Stack

-   **Framework**: [Laravel 11](https://laravel.com/)
-   **Frontend**: [Tailwind CSS](https://tailwindcss.com/), [Vite](https://vitejs.dev/), [Swiper.js](https://swiperjs.com/)
-   **Language**: PHP 8.2+
-   **Database**: MySQL / PostgreSQL
-   **Payments**: [Stripe PHP SDK](https://github.com/stripe/stripe-php)

---

## 🚀 Installation & Setup

Follow these steps to get the project running locally:

### 1. Prerequisities
-   PHP 8.2 or higher
-   Composer
-   Node.js & NPM
-   MySQL

### 2. Clone the Repository
```bash
git clone https://github.com/msolomos/greekstones-rentacar.git
cd greekstone
```

### 3. Install Dependencies
```bash
composer install
npm install
```

### 4. Environment Configuration
Copy the example environment file and configure your database:
```bash
cp .env.example .env
```
Open `.env` and update the following:
-   `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
-   `STRIPE_KEY`, `STRIPE_SECRET` (Optional for local testing)

### 5. Generate Application Key
```bash
php artisan key:generate
```

### 6. Run Migrations & Seeders
```bash
php artisan migrate --seed
```

### 7. Compile Assets
```bash
npm run dev
```

### 8. Start the Server
```bash
php artisan serve
```

---

## 📁 Key Directories

-   `app/Models`: Contains business logic for Cars, Bookings, Seasons, and CMS.
-   `resources/views`: Blade templates for the frontend (Home, Fleet, Booking flow).
-   `routes/web.php`: Defines all web-accessible routes and reservation logic.
-   `public/storage`: Asset storage for car images and banners.

---

## 📄 License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT). This project's custom logic and design are proprietary to Greekstones Rent a Car.

---

*Developed by **Usman Ghani** & **ReviewBooster Team***

