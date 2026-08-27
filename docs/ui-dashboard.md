# MontLee UI Dashboard Design

Version: 1.0

---

# UI Design Principles

Dashboard harus:

* Cepat dibaca
* Mobile Friendly
* Clean
* Minimalis
* Data Driven
* Monitoring Oriented

Referensi:

* Shadcn Dashboard
* Linear
* Vercel Dashboard
* Supabase Dashboard

---

# Layout Structure

AppLayout

├── Sidebar
├── Header
├── Breadcrumb
├── Content
└── Footer

---

# Sidebar Menu

## Dashboard

* Overview

---

## Master Data

* Users
* Roles
* Ponds

---

## Production

* Batches
* Feedings
* Mortalities
* Pond Conditions

---

## Harvest

* Harvest Entry
* Harvest History

---

## Financial

* Operational Costs

---

## Analytics

* Productivity
* FCR
* Survival Rate
* Profit Analysis

---

## Reports

* Pond Report
* Batch Report
* Feeding Report
* Harvest Report

---

## Settings

* Profile
* Preferences

---

# Header

Header wajib memiliki:

## Left

* Breadcrumb

## Right

* Search
* Notification
* User Menu

---

# Dashboard Overview

Dashboard adalah halaman pertama setelah login.

Tujuan:

Menampilkan kondisi farm secara real-time.

---

# Section 1

Summary KPI Cards

Jumlah:

6 Cards

---

## Card 1

Total Ponds

Data:

* Total Kolam

Icon:

* Warehouse

---

## Card 2

Active Ponds

Data:

* Kolam Aktif

Icon:

* Fish

---

## Card 3

Active Batches

Data:

* Batch Aktif

Icon:

* Layers

---

## Card 4

Total Seeds

Data:

* Total Bibit Aktif

Icon:

* Package

---

## Card 5

Today's Feed

Data:

* Total Pakan Hari Ini

Icon:

* Utensils

---

## Card 6

Monthly Harvest

Data:

* Total Panen Bulan Ini

Icon:

* TrendingUp

---

# Section 2

Production Analytics

Layout:

2 Columns

---

## Feeding Trend

Chart Type:

Area Chart

Data:

* Tanggal
* Total Pakan

Range:

* 7 Hari
* 30 Hari
* 90 Hari

---

## Harvest Trend

Chart Type:

Bar Chart

Data:

* Tanggal
* Total Panen

---

# Section 3

Farm Productivity

Layout:

3 Cards

---

## Productivity

Menampilkan:

kg / 1000 bibit

---

## Survival Rate

Menampilkan:

%

---

## FCR

Menampilkan:

Feed Conversion Ratio

---

# Section 4

Financial Overview

Layout:

3 Cards

---

## Revenue

---

## Cost

---

## Profit

---

# Section 5

Map Monitoring

Component:

Leaflet

---

## Menampilkan

* Lokasi Kolam
* Lokasi Feeding
* Lokasi Petugas

---

## Marker Color

Green

* Feeding Valid

Yellow

* Late

Red

* Outside Radius

---

# Section 6

Monitoring Tables

Layout:

2 Columns

---

## Active Batch Table

Kolom:

* Batch Code
* Pond
* Seed Qty
* Current Population
* Status

---

## Today's Feeding Table

Kolom:

* Time
* Pond
* Feed Qty
* User
* Status

---

# Section 7

Recent Activity

Timeline

Menampilkan:

* Feeding
* Mortalitas
* Harvest
* Login
* Export

---

# Pond Page

## Statistics

Cards:

* Total Pond
* Active
* Empty
* Maintenance

---

## Table

Kolom:

* Code
* Name
* Capacity
* Status
* Location

---

## Actions

* Detail
* Edit
* Delete

---

## Map View

Leaflet Map

Menampilkan seluruh kolam.

---

# Batch Page

## Summary

* Total Batch
* Active Batch
* Completed Batch

---

## Table

Kolom:

* Code
* Seed Date
* Total Seed
* Status

---

## Detail Page

Tab:

* Overview
* Feedings
* Mortalities
* Pond Conditions
* Harvests
* Costs

---

# Feeding Page

## Statistics

* Total Feeding Today
* Total Feed Used

---

## Filter

* Date
* Pond
* Batch

---

## Table

Kolom:

* Date
* Session
* Pond
* Feed Type
* Feed Qty
* User
* Status

---

## Detail Drawer

Menampilkan:

* Foto
* GPS
* Catatan

---

# Mortality Page

## Statistics

* Total Mortality
* Survival Rate

---

## Table

Kolom:

* Date
* Pond
* Dead Count
* Cause

---

# Pond Condition Page

## Statistics

* Average pH
* Average Temperature

---

## Table

Kolom:

* Date
* Pond
* pH
* Temperature
* Oxygen

---

# Harvest Page

## Statistics

* Total Harvest
* Revenue

---

## Table

Kolom:

* Harvest Date
* Pond
* Weight
* Fish Count
* Revenue

---

# Cost Page

## Statistics

* Total Cost
* Feed Cost
* Labor Cost

---

## Table

Kolom:

* Date
* Category
* Amount

---

# Analytics Page

## Productivity Dashboard

Chart:

* Productivity Trend

---

## Survival Dashboard

Chart:

* Survival Rate Trend

---

## FCR Dashboard

Chart:

* FCR Trend

---

## Profit Dashboard

Chart:

* Revenue vs Cost vs Profit

---

# Reports Page

## Filters

* Date Range
* Pond
* Batch

---

## Export

* Excel
* PDF

---

# Table Standards

Semua table menggunakan:

TanStack Table

Fitur wajib:

* Search
* Filter
* Sort
* Pagination
* Column Visibility
* Export

---

# Form Standards

Semua form menggunakan:

* Shadcn Form
* Zod Validation

---

# Modal Standards

Gunakan:

* Sheet
* Dialog

Untuk:

* Create
* Update
* Delete

---

# Loading State

Wajib:

* Skeleton Loader

Tidak boleh:

* Blank Screen

---

# Empty State

Jika data kosong tampilkan:

* Icon
* Judul
* Deskripsi
* CTA Button

---

# Responsive Rules

Desktop

≥ 1280px

* 4-6 columns

---

Tablet

≥ 768px

* 2 columns

---

Mobile

< 768px

* 1 column

---

# Color Guidelines

Success

* Green

Warning

* Yellow

Danger

* Red

Info

* Blue

---

# UI Development Rules

Setiap halaman wajib memiliki:

1. Header
2. Statistics Card
3. Filter
4. Table atau Chart
5. Action Button
6. Loading State
7. Empty State
8. Error State

Tidak boleh membuat halaman yang hanya berisi tabel tanpa konteks KPI dan filter.
