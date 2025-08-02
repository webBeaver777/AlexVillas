# Alex Villas — Laravel Real Estate Booking Platform

A full-featured Laravel application built for managing villa rentals.

🌍 **Live demo:** [alexvillasgroup.com](https://alexvillasgroup.com)  
🔧 **Tech stack:** Laravel 10+, PHP 8.2+, TailwindCSS, Blade

---

## ✨ Features

- ✅ Custom admin dashboard with villa management
- 📅 Booking system with calendar & availability
- 🔐 User authentication with roles (admin / user)
- 🧾 Orders, Categories, Reviews — full CRUD
- 💌 Contact form with validation & feedback
- ⚙️ Clean MVC architecture & RESTful routing
- 🎨 TailwindCSS UI, responsive design

---

## 📸 Screenshots

### 🏠 Home Page
![Home Page](screenshots/homepage.png)

### 📚 Blog Page
![Blog Page](screenshots/blog.png)

---

## 🛠️ Installation

```bash
git clone https://github.com/D-Bobrikov/alex-villas.git
cd alex-villas
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
