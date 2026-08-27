# roadmap.md

# MontLee Development Roadmap

Version: 1.0

---

# Objective

Roadmap ini menjadi panduan resmi pengembangan MontLee.

Tujuan:

* Menentukan urutan pengerjaan fitur
* Menghindari dependency error
* Memudahkan AI Developer
* Memastikan fitur dibangun berdasarkan prioritas bisnis

---

# Development Strategy

MontLee menggunakan pendekatan:

Foundation First

↓

Master Data

↓

Operational Module

↓

Production Module

↓

Analytics

↓

Reporting

↓

Automation

---

# Dependency Diagram

Authentication

↓

User Management

↓

Role & Permission

↓

Pond Management

↓

Batch Management

↓

Feeding

↓

Mortality

↓

Pond Condition

↓

Harvest

↓

Analytics

↓

Reporting

↓

Notification

---

# PHASE 1

Foundation Setup

Priority: Critical

Status: Wajib Pertama

---

## Goal

Menyiapkan pondasi aplikasi.

---

## Tasks

### Laravel Setup

* Laravel 12
* PostgreSQL
* Inertia
* Vue 3
* TypeScript
* Shadcn Vue

---

### Project Structure

Implement:

* Repository Pattern
* Service Layer
* DTO
* Enum
* Policy

---

### Code Quality

Setup:

* Laravel Pint
* ESLint
* Prettier
* PHPStan

---

## Deliverables

* Authentication berjalan
* Struktur project final
* CI/CD siap

---

# PHASE 2

Authentication & Authorization

Priority: Critical

---

## Features

### Authentication

* Login
* Logout
* Session Management

---

### Authorization

* Policy
* Gate

---

### Role

* Owner
* Supervisor
* Petugas

---

## Deliverables

* User dapat login
* Role dapat digunakan

---

# PHASE 3

User Management

Dependency:

Authentication

---

## Features

### User CRUD

* Create User
* Edit User
* Delete User
* Detail User

---

### Role Assignment

* Assign Role
* Change Role

---

### User Status

* Active
* Inactive

---

## Deliverables

User Management selesai.

---

# PHASE 4

Pond Management

Dependency:

User Management

---

## Features

### Pond CRUD

* Create Pond
* Update Pond
* Delete Pond
* Detail Pond

---

### GIS

* Latitude
* Longitude
* Leaflet Integration

---

### Pond Status

* EMPTY
* ACTIVE
* MAINTENANCE
* BROKEN

---

## Deliverables

Master kolam selesai.

---

# PHASE 5

Batch Management

Dependency:

Pond Management

---

## Features

### Batch CRUD

* Create Batch
* Update Batch
* Detail Batch

---

### Assign Pond

* Pilih kolam
* Input bibit

---

### Batch Status

* PREPARATION
* ACTIVE
* HARVEST_PARTIAL
* HARVEST_COMPLETED

---

## Deliverables

Batch aktif dapat dibuat.

---

# PHASE 6

Feeding Monitoring

Dependency:

Batch Management

---

## Features

### Feeding Entry

* Pilih Batch
* Pilih Kolam
* Input Pakan

---

### Feeding Session

* Morning
* Afternoon
* Evening
* Night

---

### GPS Validation

* Ambil Lokasi
* Radius Check

---

### Photo Validation

* Upload Foto

---

### Feeding History

* Filter
* Export

---

## Deliverables

Aktivitas pakan berjalan.

---

# PHASE 7

Mortality Monitoring

Dependency:

Feeding Monitoring

---

## Features

### Mortality Entry

* Input Jumlah Mati
* Penyebab

---

### Mortality History

* Filter
* Export

---

## Deliverables

Data mortalitas tersedia.

---

# PHASE 8

Pond Condition Monitoring

Dependency:

Batch Management

---

## Features

### Water Monitoring

* pH
* Temperature
* Oxygen
* Water Color

---

### Condition History

* Monitoring Harian

---

## Deliverables

Monitoring kualitas kolam berjalan.

---

# PHASE 9

Harvest Management

Dependency:

Feeding
Mortality

---

## Features

### Harvest Entry

* Berat Panen
* Jumlah Ikan
* Harga Jual

---

### Harvest History

* Detail
* Export

---

### Batch Closing

* Tutup Batch
* Kosongkan Kolam

---

## Deliverables

Data panen tersedia.

---

# PHASE 10

Cost Management

Dependency:

Harvest

---

## Features

### Operational Cost

* Feed Cost
* Seed Cost
* Labor Cost
* Electricity
* Maintenance

---

### Cost History

* Filter
* Export

---

## Deliverables

Semua biaya tercatat.

---

# PHASE 11

Dashboard Analytics

Dependency:

Harvest
Cost Management

---

## Features

### KPI Dashboard

* Total Pond
* Active Pond
* Active Batch

---

### Production KPI

* Survival Rate
* Productivity
* FCR

---

### Financial KPI

* Revenue
* Cost
* Profit

---

### Charts

* Feeding Trend
* Harvest Trend
* Cost Trend

---

## Deliverables

Analytics siap digunakan.

---

# PHASE 12

Reporting

Dependency:

Analytics

---

## Features

### Pond Report

### Batch Report

### Feeding Report

### Mortality Report

### Harvest Report

### Cost Report

### Productivity Report

---

## Export

* Excel
* PDF

---

## Deliverables

Seluruh laporan tersedia.

---

# PHASE 13

Notification System

Dependency:

Analytics

---

## Features

### Feeding Reminder

* Pagi
* Siang
* Sore

---

### Harvest Reminder

### Pond Alert

### System Notification

---

## Deliverables

Notifikasi otomatis berjalan.

---

# PHASE 14

Audit & Activity Log

Dependency:

Semua Modul

---

## Features

### User Activity

* Login
* Logout
* Create
* Update
* Delete

---

### Export Activity

---

## Deliverables

Audit trail lengkap.

---

# Future Roadmap

Version 2.0

---

## IoT Integration

* Sensor pH
* Sensor Suhu
* Sensor Oksigen

---

## Mobile App

* Android
* iOS

---

## Multi Farm

Satu akun dapat mengelola banyak farm.

---

## Multi Company

Satu aplikasi dapat digunakan banyak perusahaan.

---

## AI Recommendation

Analisis:

* Jadwal pakan
* Prediksi panen
* Prediksi mortalitas

---

# Definition of Done

Setiap fitur dianggap selesai jika:

* Migration selesai
* Model selesai
* Repository selesai
* Service selesai
* Validation selesai
* Authorization selesai
* UI selesai
* Activity Log selesai
* Unit Test selesai
* Feature Test selesai
* Dokumentasi selesai

Jika salah satu belum selesai maka fitur belum dianggap selesai.

---

# AI Development Rules

Sebelum membuat fitur:

1. Baca architecture.md
2. Baca business-process.md
3. Baca database-design.md
4. Baca coding-standard.md

AI tidak boleh melompati dependency phase.

Contoh:

Analytics tidak boleh dibuat sebelum Harvest selesai.

Reporting tidak boleh dibuat sebelum Analytics selesai.
