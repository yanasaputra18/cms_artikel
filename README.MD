# CMS Artikel Fullstack (Laravel + Vue.js)

CMS (Content Management System) sederhana untuk mengelola artikel, dibangun menggunakan Laravel sebagai backend API dan Vue.js (Vite) sebagai frontend.

---

## Tech Stack

### Backend

- Laravel
- MySQL
- Laravel Sanctum (Authentication)
- File Storage (Upload Image)

### Frontend

- Vue 3 (Vite)
- Vue Router
- Axios
- Bootstrap

---

## Fitur Utama

### User (Frontend)

- Menampilkan daftar artikel
- Detail artikel
- Search artikel
- Pagination
- Tampilan responsive
- Thumbnail gambar artikel

### Admin Panel

- Login admin
- Dashboard artikel
- Tambah artikel (Create)
- Edit artikel (Update)
- Hapus artikel (Delete)
- Upload gambar artikel
- Status artikel (Draft / Published)

---

# CARA INSTALL & MENJALANKAN

## 1. BACKEND (Laravel)

### Clone Project

```bash
git clone https://github.com/username/cms-backend.git
cd cms-backend

Install Dependency
composer install

Generate Key
php artisan key:generate

DB_DATABASE=cms_artikel
DB_USERNAME=root
DB_PASSWORD=

Migrasi Database
php artisan migrate

Storage Link (WAJIB untuk gambar)
php artisan storage:link

Jalankan Server
php artisan serve


FRONTEND (Vue.js)
Clone Project
git clone https://github.com/username/cms-frontend.git
cms-frontend
Install Dependency
npm install

Jalankan Project
npm run dev

Frontend akan berjalan di:
http://localhost:5173


Admin Panel
Login:
http://localhost:5173/admin

```
