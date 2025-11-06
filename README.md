# Inventory Management API

REST API untuk sistem manajemen inventori dengan JWT Authentication menggunakan Laravel 11.

# Link Collection Postman :
https://api-inventory.postman.co/workspace/Inventory-API~3d06b174-6dc3-413c-ac54-61aad0259f26/collection/27593626-8481de59-3b45-404d-b9ad-926c3df420e1?action=share&creator=27593626&active-environment=27593626-efc01c31-bb79-4846-9f33-97367dd19975


## 📋 Deskripsi Project

API ini menyediakan fitur lengkap untuk manajemen inventori meliputi:

- ✅ Autentikasi dengan JWT (Login, Register, Logout, Refresh Token)
- ✅ CRUD User Management
- ✅ CRUD Produk
- ✅ CRUD Lokasi
- ✅ Manajemen Produksi Lokasi (Stok per Lokasi)
- ✅ Mutasi Stok (Masuk/Keluar)
- ✅ History Mutasi per Produk
- ✅ History Mutasi per User
- ✅ Transfer Stok antar Lokasi

## 🛠️ Tech Stack

- **Framework:** Laravel 11
- **Authentication:** JWT Auth (tymon/jwt-auth v2.2)
- **Database:** MySQL 8.0
- **PHP:** 8.2+
- **Docker:** Docker & Docker Compose

## 📦 Requirements

### Untuk Development Lokal

- PHP >= 8.2
- Composer
- MySQL >= 8.0
- Git

### Untuk Docker

- Docker
- Docker Compose

## 🚀 Instalasi

### Option 1: Development Lokal (Tanpa Docker)

#### 1. Clone Repository

```bash
git clone https://github.com/username/inventory-management-api.git
cd inventory-management-api
```

#### 2. Install Dependencies

```bash
composer install
```

#### 3. Setup Environment

```bash
# Copy file .env
cp .env.example .env

# Generate Application Key
php artisan key:generate

# Generate JWT Secret
php artisan jwt:secret
```

#### 4. Konfigurasi Database

Edit file `.env` dan sesuaikan dengan konfigurasi database Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

#### 5. Buat Database

```bash
# Login ke MySQL
mysql -u root -p

# Buat database
CREATE DATABASE inventory_db;
exit;
```

#### 6. Jalankan Migration dan Seeder

```bash
# Jalankan migration
php artisan migrate

# Jalankan seeder untuk data dummy
php artisan db:seed

# Atau jalankan sekaligus (fresh migration + seed)
php artisan migrate:fresh --seed
```

#### 7. Jalankan Server

```bash
php artisan serve
```

API akan berjalan di: `http://localhost:8000`

---

### Option 2: Menggunakan Docker

#### 1. Clone Repository

```bash
git clone https://github.com/username/inventory-management-api.git
cd inventory-management-api
```

#### 2. Setup Environment untuk Docker

```bash
# Copy file .env
cp .env.example .env
```

Edit file `.env` dan sesuaikan:

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=inventory_db
DB_USERNAME=inventory_user
DB_PASSWORD=inventory_pass
```

#### 3. Build dan Jalankan Docker Container

```bash
# Build dan jalankan container
docker-compose up -d --build

# Tunggu beberapa saat sampai container ready
```

#### 4. Setup Laravel di Docker Container

```bash
# Masuk ke container
docker exec -it inventory_app bash

# Install dependencies (jika belum)
composer install

# Generate Application Key
php artisan key:generate

# Generate JWT Secret
php artisan jwt:secret

# Jalankan migration dan seeder
php artisan migrate:fresh --seed

# Keluar dari container
exit
```

#### 5. Akses Aplikasi

- **API:** `http://localhost:8000/api`
- **PHPMyAdmin:** `http://localhost:8080`
  - Server: `db`
  - Username: `inventory_user`
  - Password: `inventory_pass`

#### 6. Docker Commands

```bash
# Melihat status container
docker ps

# Melihat logs
docker logs inventory_app

# Stop container
docker-compose down

# Stop dan hapus volume (data akan hilang)
docker-compose down -v

# Restart container
docker-compose restart

# Masuk ke container
docker exec -it inventory_app bash

# Menjalankan artisan command dari luar container
docker exec inventory_app php artisan migrate
```

## 👥 Default User Accounts

Setelah menjalankan seeder, tersedia akun default:

| Role    | Email                    | Password     |
|---------|--------------------------|--------------|
| Admin   | admin@inventory.com      | password123  |
| Manager | manager@inventory.com    | password123  |
| Staff 1 | staff1@inventory.com     | password123  |
| Staff 2 | staff2@inventory.com     | password123  |

## 📚 API Documentation

### Base URL

```
http://localhost:8000/api
```

### Authentication

Semua endpoint (kecuali Login dan Register) memerlukan JWT Token di header:

```
Authorization: Bearer {your_token}
```

### Endpoints

#### 🔐 Authentication

| Method | Endpoint          | Description                    | Auth Required |
|--------|-------------------|--------------------------------|---------------|
| POST   | /auth/register    | Register user baru             | ❌            |
| POST   | /auth/login       | Login dan generate token       | ❌            |
| GET    | /auth/profile     | Get user profile               | ✅            |
| POST   | /auth/refresh     | Refresh token                  | ✅            |
| POST   | /auth/logout      | Logout                         | ✅            |

#### 👤 Users

| Method | Endpoint              | Description                    | Auth Required |
|--------|-----------------------|--------------------------------|---------------|
| GET    | /users                | Get all users                  | ✅            |
| POST   | /users                | Create user                    | ✅            |
| GET    | /users/{id}           | Get user detail                | ✅            |
| PUT    | /users/{id}           | Update user                    | ✅            |
| DELETE | /users/{id}           | Delete user                    | ✅            |
| GET    | /users/{id}/mutasi    | Get mutation history           | ✅            |

#### 📦 Produk

| Method | Endpoint               | Description                    | Auth Required |
|--------|------------------------|--------------------------------|---------------|
| GET    | /produks               | Get all products               | ✅            |
| POST   | /produks               | Create product                 | ✅            |
| GET    | /produks/{id}          | Get product detail             | ✅            |
| PUT    | /produks/{id}          | Update product                 | ✅            |
| DELETE | /produks/{id}          | Delete product                 | ✅            |
| GET    | /produks/{id}/mutasi   | Get mutation history           | ✅            |

#### 📍 Lokasi

| Method | Endpoint              | Description                    | Auth Required |
|--------|-----------------------|--------------------------------|---------------|
| GET    | /lokasis              | Get all locations              | ✅            |
| POST   | /lokasis              | Create location                | ✅            |
| GET    | /lokasis/{id}         | Get location detail            | ✅            |
| PUT    | /lokasis/{id}         | Update location                | ✅            |
| DELETE | /lokasis/{id}         | Delete location                | ✅            |
| GET    | /lokasis/{id}/stock   | Get stock summary              | ✅            |

#### 🏭 Produksi Lokasi

| Method | Endpoint                      | Description                    | Auth Required |
|--------|-------------------------------|--------------------------------|---------------|
| GET    | /produksi-lokasis             | Get all                        | ✅            |
| POST   | /produksi-lokasis             | Assign produk ke lokasi        | ✅            |
| GET    | /produksi-lokasis/{id}        | Get detail                     | ✅            |
| PUT    | /produksi-lokasis/{id}        | Update stock                   | ✅            |
| DELETE | /produksi-lokasis/{id}        | Delete                         | ✅            |
| POST   | /produksi-lokasis/transfer    | Transfer stock                 | ✅            |

#### 📊 Mutasi

| Method | Endpoint              | Description                    | Auth Required |
|--------|-----------------------|--------------------------------|---------------|
| GET    | /mutasis              | Get all mutations              | ✅            |
| POST   | /mutasis              | Create mutation                | ✅            |
| GET    | /mutasis/{id}         | Get detail                     | ✅            |
| PUT    | /mutasis/{id}         | Update mutation                | ✅            |
| DELETE | /mutasis/{id}         | Delete mutation                | ✅            |
| GET    | /mutasis-summary      | Get summary report             | ✅            |

#### 🏥 Health Check

| Method | Endpoint   | Description          | Auth Required |
|--------|------------|----------------------|---------------|
| GET    | /health    | Check API status     | ❌            |
