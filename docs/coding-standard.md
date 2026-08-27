# MontLee Coding Standards

Version: 1.0

---

# Objective

Dokumen ini mendefinisikan standar pengembangan yang wajib diikuti oleh seluruh developer dan AI Coding Agent.

Tujuan:

* Konsistensi kode
* Mudah maintenance
* Mudah testing
* Mudah scaling
* Mengurangi technical debt

---

# General Principles

Seluruh kode wajib mengikuti:

* SOLID Principle
* DRY (Don't Repeat Yourself)
* KISS (Keep It Simple Stupid)
* Clean Code
* Clean Architecture
* Repository Pattern
* Service Layer Pattern

---

# Clean Code Rules

Kode harus:

* Mudah dibaca
* Mudah dipahami
* Mudah diuji
* Mudah dimodifikasi

---

# Naming Convention

Nama harus deskriptif.

GOOD

```php
$totalFeedWeight
$currentBatch
$activePond
```

BAD

```php
$x
$data
$temp
$a
```

---

# Function Rules

Satu function hanya memiliki satu tanggung jawab.

GOOD

```php
calculateSurvivalRate()
```

BAD

```php
processData()
```

---

# Maximum Function Length

Maksimal:

```text
30 Lines
```

Jika lebih:

Pisahkan menjadi method baru.

---

# Maximum Class Length

Maksimal:

```text
300 Lines
```

Jika lebih:

Pisahkan menjadi service atau action.

---

# Comment Rules

Jangan menjelaskan apa yang dilakukan kode.

Komentar hanya digunakan untuk:

* alasan bisnis
* keputusan arsitektur
* workaround

GOOD

```php
// Survival rate mengikuti standar budidaya nasional.
```

BAD

```php
// increment variable
$i++;
```

---

# Laravel Standards

## Architecture Flow

Controller

↓

Service

↓

Repository

↓

Model

↓

Database

---

# Controller Rules

Controller hanya bertugas:

* menerima request
* memanggil service
* return response

Dilarang:

* query database
* business logic
* perhitungan

BAD

```php
User::all();
```

GOOD

```php
$this->userService->getAll();
```

---

# Service Rules

Semua business logic wajib berada di Service.

Contoh:

* hitung FCR
* hitung survival rate
* validasi batch aktif
* validasi kapasitas kolam

---

# Repository Rules

Semua query database wajib berada di Repository.

Dilarang:

```php
Batch::query()
```

di Controller.

---

# Request Validation

Semua validasi wajib menggunakan Form Request.

Contoh:

```php
StoreBatchRequest
UpdateBatchRequest
StoreFeedingRequest
```

Dilarang:

```php
$request->validate(...)
```

langsung di controller.

---

# Model Rules

Model hanya berisi:

* Relationship
* Scope sederhana
* Cast

Dilarang:

* Business Logic
* Workflow

---

# Enum Rules

Semua status wajib menggunakan Enum.

GOOD

```php
BatchStatusEnum::ACTIVE
```

BAD

```php
'ACTIVE'
```

---

# DTO Rules

Gunakan DTO untuk data kompleks.

Contoh:

```php
CreateBatchDTO
CreateHarvestDTO
```

---

# Transaction Rules

Gunakan Transaction untuk:

* Create Batch
* Harvest
* Approval
* Multi Insert

GOOD

```php
DB::transaction(function () {
});
```

---

# Error Handling

Gunakan Exception khusus.

Contoh:

```php
BatchNotFoundException
InvalidPondException
```

Dilarang:

```php
throw new Exception();
```

---

# API Response Standard

Success

```json
{
  "success": true,
  "message": "Success",
  "data": {}
}
```

Error

```json
{
  "success": false,
  "message": "Validation Error",
  "errors": {}
}
```

---

# Vue Standards

Framework:

* Vue 3
* TypeScript
* Inertia.js

---

# Component Rules

Component hanya berisi:

* Template
* UI Logic Ringan

Dilarang:

* API Call
* Business Logic
* Query Manipulation

---

# Composable Rules

Semua logic frontend berada di:

```text
Composables
```

Contoh:

```text
useBatch.ts
useHarvest.ts
useDashboard.ts
```

---

# Service Rules

Semua request backend harus melalui:

```text
Services
```

Contoh:

```text
batchService.ts
feedingService.ts
harvestService.ts
```

---

# State Management

Gunakan:

```text
Pinia
```

Store hanya digunakan untuk:

* Auth
* User
* Theme
* Global State

Dilarang menaruh business logic kompleks.

---

# TypeScript Rules

Dilarang:

```typescript
any
```

Gunakan:

```typescript
interface
type
```

---

# Folder Naming

Gunakan:

```text
PascalCase
```

Untuk:

* Components
* Pages

Contoh:

```text
BatchTable.vue
HarvestForm.vue
```

---

# File Naming

Gunakan:

```text
camelCase
```

Untuk:

* service
* composable

Contoh:

```text
batchService.ts
useBatch.ts
```

---

# Database Standards

## Foreign Key

Wajib menggunakan FK.

---

## Index

Wajib pada:

* code
* status
* batch_id
* pond_id
* user_id

---

## Soft Delete

Gunakan untuk:

* Master Data
* User
* Pond
* Batch

---

# Logging Standards

Semua aktivitas penting harus dicatat.

Contoh:

* Login
* Logout
* Create Batch
* Update Batch
* Harvest
* Export

Gunakan:

```php
ActivityLogService
```

---

# Security Standards

Wajib:

* Authorization Policy
* CSRF Protection
* Rate Limiting
* Password Hashing
* Request Validation

---

# Testing Standards

## Unit Test

Wajib untuk:

* Service
* Repository
* Formula Analytics

---

## Feature Test

Wajib untuk:

* Authentication
* CRUD
* Harvest
* Batch

---

# Code Formatting

Backend:

* Laravel Pint

Frontend:

* ESLint
* Prettier

---

# Forbidden

Tidak diperbolehkan:

* Query di Controller
* Query di Vue Component
* Business Logic di Controller
* Business Logic di Component
* Hardcoded Role
* Hardcoded Status
* Hardcoded Permission
* Raw SQL tanpa alasan kuat
* TypeScript any
* God Class
* God Component

---

# Definition of Done

Sebuah fitur dianggap selesai jika:

* Requirement selesai
* Validation selesai
* Authorization selesai
* Repository selesai
* Service selesai
* UI selesai
* Testing selesai
* Activity Log selesai
* Dokumentasi selesai

Jika salah satu belum selesai maka fitur dianggap belum selesai.

---

# AI Development Rules

AI Developer wajib:

* Membaca architecture.md
* Membaca business-process.md
* Membaca database-design.md

Sebelum membuat fitur baru.

AI Developer tidak boleh membuat struktur yang bertentangan dengan dokumen tersebut.
