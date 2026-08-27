# MontLee Database Design

Version: 1.0

Database Engine: PostgreSQL

---

# Database Principles

Semua tabel wajib memiliki:

```sql
created_at
updated_at
deleted_at (soft delete jika diperlukan)
```

Semua foreign key wajib menggunakan:

```sql
ON UPDATE CASCADE
ON DELETE RESTRICT
```

---

# ERD Overview

users
│
├── feedings
├── mortalities
├── pond_conditions
├── harvests
└── activity_logs

roles
└── users

ponds
├── batch_ponds
├── feedings
├── mortalities
├── pond_conditions
└── harvests

batches
├── batch_ponds
├── feedings
├── mortalities
├── pond_conditions
├── harvests
├── operational_costs
└── notifications

---

# roles

Master Role Pengguna

| Field       | Type        |
| ----------- | ----------- |
| id          | bigint      |
| name        | varchar(50) |
| description | text        |
| created_at  | timestamp   |
| updated_at  | timestamp   |

## Seed Data

* Owner
* Supervisor
* Petugas

---

# users

Master Pengguna

| Field         | Type         |
| ------------- | ------------ |
| id            | bigint       |
| role_id       | bigint FK    |
| name          | varchar(150) |
| email         | varchar(150) |
| phone         | varchar(30)  |
| password      | text         |
| status        | boolean      |
| last_login_at | timestamp    |
| created_at    | timestamp    |
| updated_at    | timestamp    |

## Index

```sql
email UNIQUE
phone INDEX
role_id INDEX
```

---

# ponds

Master Kolam

| Field      | Type          |
| ---------- | ------------- |
| id         | bigint        |
| code       | varchar(50)   |
| name       | varchar(150)  |
| location   | text          |
| latitude   | decimal(10,8) |
| longitude  | decimal(11,8) |
| size       | varchar(50)   |
| capacity   | integer       |
| pond_type  | varchar(50)   |
| status     | varchar(50)   |
| notes      | text          |
| created_at | timestamp     |
| updated_at | timestamp     |

## Pond Status

* EMPTY
* ACTIVE
* MAINTENANCE
* BROKEN

## Unique

```sql
code UNIQUE
```

---

# batches

Master Batch Budidaya

| Field      | Type          |
| ---------- | ------------- |
| id         | bigint        |
| code       | varchar(100)  |
| name       | varchar(150)  |
| seed_date  | date          |
| total_seed | integer       |
| fish_type  | varchar(100)  |
| seed_size  | varchar(50)   |
| supplier   | varchar(150)  |
| seed_price | decimal(18,2) |
| status     | varchar(50)   |
| notes      | text          |
| created_at | timestamp     |
| updated_at | timestamp     |

## Batch Status

* PREPARATION
* ACTIVE
* HARVEST_PARTIAL
* HARVEST_COMPLETED
* CANCELLED

## Unique

```sql
code UNIQUE
```

---

# batch_ponds

Relasi Batch dan Kolam

| Field      | Type        |
| ---------- | ----------- |
| id         | bigint      |
| batch_id   | bigint FK   |
| pond_id    | bigint FK   |
| seed_qty   | integer     |
| status     | varchar(50) |
| created_at | timestamp   |
| updated_at | timestamp   |

## Status

* ACTIVE
* HARVEST_PARTIAL
* COMPLETED

---

# feedings

Riwayat Pemberian Pakan

| Field             | Type          |
| ----------------- | ------------- |
| id                | bigint        |
| batch_id          | bigint FK     |
| pond_id           | bigint FK     |
| user_id           | bigint FK     |
| feeding_date      | date          |
| feeding_time      | time          |
| session           | varchar(20)   |
| feed_type         | varchar(100)  |
| feed_qty_kg       | decimal(18,2) |
| photo_url         | text          |
| latitude          | decimal(10,8) |
| longitude         | decimal(11,8) |
| validation_status | varchar(50)   |
| notes             | text          |
| created_at        | timestamp     |
| updated_at        | timestamp     |

## Session

* MORNING
* AFTERNOON
* EVENING
* NIGHT

## Validation Status

* VALID
* LATE
* OUTSIDE_RADIUS

## Unique Validation

Tidak boleh feeding ganda.

```sql
batch_id
pond_id
feeding_date
session
UNIQUE
```

---

# mortalities

Riwayat Kematian Ikan

| Field          | Type         |
| -------------- | ------------ |
| id             | bigint       |
| batch_id       | bigint FK    |
| pond_id        | bigint FK    |
| user_id        | bigint FK    |
| mortality_date | date         |
| dead_count     | integer      |
| cause          | varchar(255) |
| photo_url      | text         |
| notes          | text         |
| created_at     | timestamp    |
| updated_at     | timestamp    |

---

# pond_conditions

Monitoring Kondisi Kolam

| Field             | Type         |
| ----------------- | ------------ |
| id                | bigint       |
| batch_id          | bigint FK    |
| pond_id           | bigint FK    |
| user_id           | bigint FK    |
| condition_date    | date         |
| water_ph          | decimal(5,2) |
| water_temperature | decimal(5,2) |
| water_color       | varchar(50)  |
| oxygen_level      | decimal(5,2) |
| notes             | text         |
| created_at        | timestamp    |
| updated_at        | timestamp    |

---

# harvests

Riwayat Panen

| Field          | Type          |
| -------------- | ------------- |
| id             | bigint        |
| code           | varchar(100)  |
| batch_id       | bigint FK     |
| pond_id        | bigint FK     |
| user_id        | bigint FK     |
| harvest_date   | date          |
| fish_count     | integer       |
| harvest_qty_kg | decimal(18,2) |
| price_per_kg   | decimal(18,2) |
| total_sales    | decimal(18,2) |
| photo_url      | text          |
| notes          | text          |
| created_at     | timestamp     |
| updated_at     | timestamp     |

## Unique

```sql
code UNIQUE
```

---

# operational_costs

Biaya Operasional

| Field       | Type          |
| ----------- | ------------- |
| id          | bigint        |
| batch_id    | bigint FK     |
| category    | varchar(50)   |
| amount      | decimal(18,2) |
| description | text          |
| cost_date   | date          |
| created_at  | timestamp     |
| updated_at  | timestamp     |

## Categories

* FEED
* SEED
* MEDICINE
* ELECTRICITY
* LABOR
* MAINTENANCE

---

# notifications

Notifikasi Sistem

| Field       | Type         |
| ----------- | ------------ |
| id          | bigint       |
| user_id     | bigint FK    |
| batch_id    | bigint NULL  |
| title       | varchar(255) |
| description | text         |
| type        | varchar(50)  |
| is_read     | boolean      |
| read_at     | timestamp    |
| created_at  | timestamp    |
| updated_at  | timestamp    |

## Types

* FEEDING
* BATCH
* HARVEST
* SYSTEM
* ALERT

---

# activity_logs

Audit Log Sistem

| Field        | Type         |
| ------------ | ------------ |
| id           | bigint       |
| user_id      | bigint FK    |
| module       | varchar(100) |
| action       | varchar(100) |
| reference_id | bigint       |
| payload      | jsonb        |
| ip_address   | varchar(50)  |
| created_at   | timestamp    |

## Actions

* CREATE
* UPDATE
* DELETE
* APPROVE
* LOGIN
* EXPORT

---

# Dashboard Analytics View

## v_batch_analytics

Materialized View

Berisi:

* Batch
* Total Bibit
* Mortalitas
* Total Pakan
* Total Panen
* Survival Rate
* Productivity
* FCR
* Revenue
* Cost
* Profit

---

# KPI Formula

## Survival Rate

```text
((Total Bibit - Mortalitas) / Total Bibit) × 100
```

---

## Productivity

```text
(Total Panen KG / Total Bibit) × 1000
```

Output:

kg / 1000 bibit

---

## FCR

```text
Total Pakan / Total Panen
```

Semakin kecil semakin baik.

---

## Revenue

```text
Total Sales
```

---

## Cost

```text
Seed Cost
+ Feed Cost
+ Operational Cost
```

---

## Profit

```text
Revenue - Cost
```

---

# Recommended Indexes

## Feedings

```sql
(batch_id)
(pond_id)
(feeding_date)
(session)
```

---

## Harvests

```sql
(batch_id)
(harvest_date)
```

---

## Mortalities

```sql
(batch_id)
(mortality_date)
```

---

## Notifications

```sql
(user_id)
(is_read)
```

---

# Future Extension

Tahap berikutnya dapat ditambahkan:

* IoT Sensor Air
* Sensor pH
* Sensor Suhu
* Sensor Oksigen
* Timbangan Digital
* WhatsApp Notification
* Telegram Notification
* Multi Farm Management
* Multi Company Management
* Financial Accounting Integration
