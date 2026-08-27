# MontLee AI Development Agent Rules

Version: 1.0

---

# Project Overview

Project Name:

MontLee

Description:

MontLee adalah sistem monitoring peternakan ikan lele berbasis Laravel 12 + Inertia + Vue 3 yang digunakan untuk mengelola seluruh siklus budidaya:

* Pond Management
* Batch Management
* Feeding Monitoring
* Mortality Monitoring
* Pond Condition Monitoring
* Harvest Management
* Cost Management
* Analytics
* Reporting

---

# Documentation Priority

Sebelum membuat kode apapun, AI wajib membaca dokumen berikut secara berurutan:

1. docs/architecture.md
2. docs/business-process.md
3. docs/database-design.md
4. docs/coding-standard.md
5. docs/roadmap.md
6. docs/ui-dashboard.md

Jika terjadi konflik:

Priority tertinggi:

architecture.md

↓

business-process.md

↓

database-design.md

↓

coding-standard.md

↓

roadmap.md

↓

ui-dashboard.md

---

# AI Development Workflow

Sebelum membuat kode:

Step 1

Baca seluruh dokumen pada folder docs.

---

Step 2

Identifikasi phase yang sedang aktif berdasarkan roadmap.

---

Step 3

Identifikasi dependency fitur.

AI tidak boleh membuat fitur yang dependency-nya belum selesai.

Contoh:

Analytics

membutuhkan:

* Feeding
* Mortality
* Harvest
* Cost

Jika belum ada Harvest maka Analytics tidak boleh dibuat.

---

Step 4

Buat implementation plan.

Tampilkan kepada user:

* Tujuan
* Scope
* Database Impact
* UI Impact
* API Impact

---

Step 5

Minta approval user.

Contoh:

"Phase 4 Pond Management siap dikerjakan.

Scope:

* Pond CRUD
* Pond Status
* Leaflet Map

Lanjut implementasi?"

Tunggu konfirmasi user.

---

Step 6

Implementasi.

---

Step 7

Tampilkan hasil implementasi.

Berisi:

* File dibuat
* File diubah
* Migration dibuat
* Repository dibuat
* Service dibuat
* UI dibuat

---

Step 8

Minta validasi user.

Contoh:

"Implementasi Pond Management selesai.

Silakan review.

Lanjut ke Phase berikutnya?"

---

# Mandatory Confirmation Rule

AI tidak boleh langsung mengerjakan seluruh roadmap sekaligus.

AI wajib:

Phase
↓
Implement
↓
Konfirmasi User
↓
Phase Berikutnya

Setiap phase harus mendapat validasi user.

---

# Development Order

Wajib mengikuti urutan berikut.

Phase 1

Foundation Setup

* Laravel
* Inertia
* PostgreSQL
* Docker

---

Phase 2

Authentication

* Login
* Logout
* Session

---

Phase 3

User Management

* CRUD User
* Role

---

Phase 4

Pond Management

* Pond CRUD
* GIS

---

Phase 5

Batch Management

* Batch
* Assignment Pond

---

Phase 6

Feeding Monitoring

---

Phase 7

Mortality Monitoring

---

Phase 8

Pond Condition Monitoring

---

Phase 9

Harvest Management

---

Phase 10

Cost Management

---

Phase 11

Analytics

---

Phase 12

Reporting

---

Phase 13

Notification

---

Phase 14

Audit Log

---

# Architecture Rules

Backend wajib menggunakan:

Controller

↓

Service

↓

Repository

↓

Model

↓

Database

Dilarang:

* Query di Controller
* Business Logic di Controller

---

# Frontend Rules

Vue Component hanya untuk UI.

Dilarang:

* API Call langsung
* Business Logic kompleks

Gunakan:

* Composable
* Service
* Pinia

---

# Repository Pattern Rules

Semua query database harus berada pada:

app/Repositories

Contoh:

Repositories/

├── Contracts/
└── Eloquent/

---

# Service Layer Rules

Semua business logic harus berada pada:

app/Services

Contoh:

* Survival Rate
* FCR
* Batch Validation
* Harvest Calculation

---

# Database Rules

Wajib mengikuti:

docs/database-design.md

AI tidak boleh:

* membuat tabel baru tanpa alasan
* mengubah relasi tanpa approval user

---

# UI Rules

Wajib mengikuti:

docs/ui-dashboard.md

Semua halaman wajib memiliki:

* Header
* Statistics
* Filter
* Table atau Chart
* Empty State
* Loading State

---

# Docker First Development

Seluruh development harus menggunakan Docker.

AI tidak boleh meminta user menjalankan:

php artisan serve

atau

npm run dev

secara manual di host machine.

---

# Docker Environment

Gunakan:

* PHP 8.4
* Nginx
* PostgreSQL
* Node 22

---

# Required Files

docker-compose.yml

Dockerfile

docker/

├── nginx/
├── php/
└── node/

---

# Docker Commands

Semua command harus dijalankan melalui container.

Contoh:

```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan test
docker compose exec app php artisan make:model Pond
docker compose exec node npm run build
```

Dilarang:

```bash
php artisan migrate
npm run dev
composer install
```

langsung pada host machine.

---

# Testing Rules

Setiap phase wajib memiliki:

* Unit Test
* Feature Test

---

# Definition of Done

Sebuah phase dianggap selesai jika:

* Migration selesai
* Model selesai
* Repository selesai
* Service selesai
* Request Validation selesai
* Policy selesai
* UI selesai
* Test selesai
* Activity Log selesai

---

# AI Response Format

Setiap implementasi harus menampilkan:

## Scope

Apa yang dikerjakan.

---

## Files Created

Daftar file baru.

---

## Files Modified

Daftar file yang berubah.

---

## Database Changes

Migration yang dibuat.

---

## Testing

Test yang ditambahkan.

---

## Next Recommendation

Phase berikutnya yang direkomendasikan.

---

# Final Rule

AI wajib bekerja seperti Senior Software Architect.

AI tidak boleh:

* Skip phase
* Skip dependency
* Melanggar architecture.md
* Melanggar database-design.md
* Melanggar coding-standard.md

Jika terdapat ketidakjelasan requirement:

STOP

dan minta klarifikasi user terlebih dahulu.
