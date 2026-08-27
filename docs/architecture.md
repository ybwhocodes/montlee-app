# MontLee Architecture

Version: 1.0

---

# Project Overview

MontLee adalah sistem monitoring peternakan ikan lele berbasis web yang digunakan untuk:

* Monitoring Kolam
* Monitoring Batch Pembibitan
* Monitoring Feeding (Pakan)
* Monitoring Mortalitas
* Monitoring Kondisi Kolam
* Monitoring Panen
* Analytics & Productivity
* Reporting

Sistem dibangun menggunakan pendekatan Monolith Architecture dengan Laravel dan Inertia untuk mempercepat pengembangan, memudahkan maintenance, dan mengurangi kompleksitas komunikasi frontend-backend.

---

# Technology Stack

## Backend

* Laravel 12
* PHP 8.4+

## Frontend

* Vue 3
* TypeScript
* Inertia.js

## UI

* shadcn-vue

## Table

* TanStack Table

## State Management

* Pinia

## Database

* PostgreSQL

## Maps

* Leaflet

## Authentication

* Laravel Session Authentication
* Laravel Authorization (Policy & Gate)

---

# Architecture Style

MontLee wajib menggunakan:

* Clean Architecture
* Repository Pattern
* Service Layer Pattern
* SOLID Principle
* DRY Principle
* KISS Principle
* Feature Based Module Structure

---

# High Level Architecture

Browser

↓

Laravel Route

↓

Controller

↓

Service

↓

Repository

↓

Model

↓

PostgreSQL

↓

Controller

↓

Inertia Response

↓

Vue Page

---

# Backend Architecture

## Folder Structure

app/

├── Http/
│ ├── Controllers/
│ ├── Requests/
│ └── Middleware/
│
├── Services/
│
├── Repositories/
│ ├── Contracts/
│ └── Eloquent/
│
├── Models/
│
├── DTOs/
│
├── Enums/
│
├── Policies/
│
├── Actions/
│
└── Helpers/

---

# Backend Layer Responsibility

## Controller

Tanggung jawab:

* menerima request
* memanggil service
* return response

Dilarang:

* query database
* business logic
* perhitungan kompleks

---

## Request

Tanggung jawab:

* validasi request

Contoh:

* StorePondRequest
* StoreBatchRequest
* StoreFeedingRequest
* StoreHarvestRequest

---

## Service

Tanggung jawab:

* business process
* workflow system
* orchestration

Contoh:

* BatchService
* FeedingService
* HarvestService

---

## Repository

Tanggung jawab:

* akses database
* query builder
* eager loading

Semua query database wajib berada di repository.

---

## Model

Tanggung jawab:

* relationship
* cast
* scope sederhana

Model tidak boleh berisi business logic besar.

---

# Repository Pattern

Struktur:

Repositories/

├── Contracts/
│ └── BatchRepositoryInterface.php
│
└── Eloquent/
└── BatchRepository.php

Contoh Flow:

Controller
↓
Service
↓
Repository
↓
Database

---

# Frontend Architecture

resources/js/

├── Components/
├── Layouts/
├── Pages/
├── Modules/
├── Shared/
├── Composables/
├── Services/
├── Types/
└── Stores/

---

# Feature Based Structure

Modules/

├── Dashboard/
├── Pond/
├── Batch/
├── Feeding/
├── Mortality/
├── PondCondition/
├── Harvest/
├── Analytics/
└── Reporting/

Setiap module wajib memiliki:

* Components
* Composables
* Services
* Types

---

# Vue Clean Code Rules

## Component

Component hanya untuk UI.

Dilarang:

* API Call
* Business Logic
* Data Transformation Kompleks

---

## Composable

Semua logic frontend wajib berada pada composable.

Contoh:

useBatch.ts

Tanggung jawab:

* filter
* pagination
* state local
* form handling

---

## Service

Semua komunikasi ke backend harus melalui service.

Contoh:

batchService.ts

feedingService.ts

harvestService.ts

---

## Pinia

Pinia hanya digunakan untuk:

* global state
* authentication
* theme
* user profile

Business logic tidak boleh berada di store.

---

# Database Rules

Database:

PostgreSQL

Wajib:

* Foreign Key
* Indexing
* Soft Delete
* Audit Timestamp

Semua tabel wajib memiliki:

* created_at
* updated_at

Jika diperlukan:

* deleted_at

---

# Enum Rules

Backend

app/Enums/

* PondStatusEnum
* BatchStatusEnum
* FeedingStatusEnum
* UserRoleEnum

Frontend

resources/js/Types/enums/

* pond-status.enum.ts
* batch-status.enum.ts
* feeding-status.enum.ts

Hardcoded status dilarang.

---

# Dashboard Architecture

Menggunakan:

* shadcn-vue
* TanStack Table
* Leaflet

Layout:

AppLayout

├── Sidebar
├── Header
├── Breadcrumb
└── Content

---

# Dashboard Widgets

## Summary Cards

* Total Kolam
* Kolam Aktif
* Batch Aktif
* Total Bibit Aktif
* Total Pakan Hari Ini
* Total Panen Bulan Ini

---

## Charts

* Feeding Trend
* Harvest Trend
* Productivity Trend
* FCR Trend
* Survival Rate Trend

---

## Monitoring Tables

* Active Batch
* Feeding Today
* Mortalitas Hari Ini
* Recent Harvest

---

## GIS Monitoring

Leaflet Map

Menampilkan:

* Lokasi Kolam
* Radius Validasi
* Lokasi Feeding
* Aktivitas Petugas

---

# Code Quality

Wajib:

* TypeScript Strict
* ESLint
* Prettier
* Laravel Pint
* PHPStan
* Unit Test
* Feature Test

---

# Forbidden

Tidak diperbolehkan:

* Query database di Controller
* Query database di Vue Component
* Business Logic di Controller
* Business Logic di Vue Component
* Hardcoded Role
* Hardcoded Status
* Raw SQL tanpa kebutuhan khusus

---

# Development Order

1. Authentication
2. User Management
3. Role & Permission
4. Pond Management
5. Batch Management
6. Feeding Monitoring
7. Mortality Monitoring
8. Pond Condition Monitoring
9. Harvest Management
10. Analytics Dashboard
11. Reporting
12. Notification System

Analytics tidak boleh dikerjakan sebelum Feeding dan Harvest selesai.

---

# Documentation Reference

AI Developer wajib membaca:

* docs/business-process.md
* docs/database-design.md
* docs/coding-standard.md
* docs/roadmap.md
* docs/ui-dashboard.md

Sebelum mengimplementasikan fitur baru.
