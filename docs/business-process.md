# MontLee Business Process

Version: 1.0

---

# Business Overview

MontLee adalah sistem monitoring peternakan ikan lele yang digunakan untuk mengelola seluruh siklus budidaya dari pembibitan hingga panen.

Tujuan utama:

* Digitalisasi aktivitas budidaya
* Monitoring operasional harian
* Evaluasi produktivitas
* Pengendalian biaya
* Analisa profitabilitas

---

# Core Business Flow

Master Kolam

↓

Batch Pembibitan

↓

Monitoring Harian

↓

Feeding (Pakan)

↓

Mortalitas

↓

Monitoring Kondisi Kolam

↓

Panen

↓

Analitik Produktivitas

↓

Laporan

---

# User Roles

## Owner

Hak akses:

* Full Access
* Monitoring seluruh farm
* Dashboard
* Laporan
* Analytics
* Pengaturan

---

## Supervisor

Hak akses:

* Monitoring operasional
* Validasi aktivitas petugas
* Monitoring lokasi GPS
* Monitoring foto feeding
* Approval data tertentu

---

## Petugas

Hak akses:

* Input feeding
* Input mortalitas
* Input kondisi kolam
* Input panen

---

# Business Entity

## Pond (Kolam)

Tempat budidaya ikan.

Status:

* EMPTY
* ACTIVE
* MAINTENANCE
* BROKEN

---

## Batch

Periode budidaya.

Batch adalah pusat seluruh aktivitas produksi.

Semua data berikut terhubung ke Batch:

* Feeding
* Mortalitas
* Kondisi Kolam
* Panen
* Biaya

---

## Feeding

Aktivitas pemberian pakan.

Mencatat:

* sesi pakan
* jumlah pakan
* foto
* GPS
* waktu
* petugas

---

## Mortalitas

Pencatatan kematian ikan.

Digunakan untuk:

* survival rate
* evaluasi produksi

---

## Harvest

Data hasil panen.

Digunakan untuk:

* produktivitas
* revenue
* profit

---

# Process 1 - Master Kolam

## Tujuan

Mendaftarkan seluruh kolam budidaya.

---

## Actor

Admin

---

## Flow

1. Admin membuka menu Kolam.
2. Admin menambahkan kolam baru.
3. Sistem menyimpan data kolam.
4. Status awal kolam adalah EMPTY.

---

## Validation

* Kode kolam unik.
* Kapasitas wajib lebih besar dari nol.
* Latitude wajib valid.
* Longitude wajib valid.

---

## Output

Kolam siap digunakan untuk pembibitan.

---

# Process 2 - Membuat Batch

## Tujuan

Memulai siklus budidaya.

---

## Actor

Admin

---

## Flow

1. Admin membuat Batch.
2. Admin memilih kolam.
3. Admin mengisi jumlah bibit.
4. Sistem menghitung total bibit.
5. Sistem mengubah status kolam menjadi ACTIVE.
6. Sistem mengubah status batch menjadi ACTIVE.

---

## Validation

* Kolam harus EMPTY.
* Kolam tidak boleh digunakan batch aktif lain.
* Jumlah bibit tidak boleh melebihi kapasitas kolam.

---

## Output

Batch aktif dan siap dimonitor.

---

# Process 3 - Monitoring Harian

## Tujuan

Memastikan aktivitas budidaya berjalan sesuai jadwal.

---

## Actor

Supervisor
Petugas

---

## Aktivitas

* Feeding
* Mortalitas
* Kondisi Kolam

---

# Process 4 - Feeding

## Tujuan

Mencatat pemberian pakan.

---

## Actor

Petugas

---

## Flow

1. Petugas login.
2. Memilih kolam.
3. Sistem menemukan batch aktif.
4. Memilih sesi pakan.
5. Mengisi jumlah pakan.
6. Mengambil foto.
7. GPS otomatis diambil.
8. Data disimpan.

---

## Validation

* GPS wajib aktif.
* Foto wajib.
* Tidak boleh feeding ganda pada sesi yang sama.
* Radius validasi lokasi maksimal 50 meter.

---

## Status

* VALID
* LATE
* OUTSIDE_RADIUS

---

## Output

Riwayat feeding tersimpan.

---

# Process 5 - Mortalitas

## Tujuan

Mencatat kematian ikan.

---

## Actor

Petugas

---

## Flow

1. Pilih kolam.
2. Sistem mencari batch aktif.
3. Input jumlah ikan mati.
4. Input penyebab.
5. Upload foto (opsional).
6. Simpan data.

---

## Output

Estimasi populasi diperbarui.

---

# Process 6 - Monitoring Kondisi Kolam

## Tujuan

Monitoring kesehatan kolam.

---

## Actor

Petugas

---

## Data yang Dicatat

* pH Air
* Suhu Air
* Warna Air
* Oksigen
* Catatan

---

## Output

Riwayat kondisi kolam.

---

# Process 7 - Panen

## Tujuan

Mencatat hasil panen.

---

## Actor

Petugas
Supervisor

---

## Flow

1. Pilih batch.
2. Pilih kolam.
3. Input jumlah panen.
4. Input harga jual.
5. Upload foto panen.
6. Simpan data.

---

## Validation

* Kolam harus berada dalam batch.
* Batch harus aktif.
* Berat panen wajib lebih besar dari nol.

---

## Output

Data panen tercatat.

---

# Process 8 - Menutup Batch

## Flow

Jika seluruh kolam telah panen:

ACTIVE

↓

HARVEST_PARTIAL

↓

HARVEST_COMPLETED

---

## System Action

* Menutup batch.
* Mengubah status kolam menjadi EMPTY.
* Mengaktifkan analytics.

---

# Process 9 - Analytics

## Tujuan

Mengukur performa budidaya.

---

## Data yang Digunakan

* Total Bibit
* Total Pakan
* Mortalitas
* Total Panen
* Total Biaya

---

## KPI

### Survival Rate

((Bibit - Mortalitas) / Bibit) × 100

---

### Productivity

(Total Panen / Total Bibit) × 1000

Satuan:

kg per 1000 bibit

---

### FCR

Total Pakan / Total Panen

---

### Revenue

Total Penjualan

---

### Cost

Total Biaya Operasional

---

### Profit

Revenue - Cost

---

# Notification Rules

## Feeding

Kirim notifikasi jika:

* Feeding pagi belum dilakukan.
* Feeding siang belum dilakukan.
* Feeding sore belum dilakukan.

---

## Batch

Kirim notifikasi jika:

* Mendekati umur panen.
* Panen belum selesai.

---

## Kolam

Kirim notifikasi jika:

* Kolam kosong tersedia.
* Kolam membutuhkan perawatan.

---

# Reporting

## Laporan Kolam

Berisi:

* Daftar kolam
* Status kolam
* Kapasitas

---

## Laporan Batch

Berisi:

* Batch aktif
* Batch selesai
* Total bibit

---

## Laporan Feeding

Berisi:

* Riwayat pakan
* Foto
* GPS
* Petugas

---

## Laporan Panen

Berisi:

* Hasil panen
* Harga jual
* Revenue

---

## Laporan Produktivitas

Berisi:

* Productivity
* FCR
* Survival Rate
* Profit

---

# Development Dependency

Urutan pengerjaan wajib:

1. Authentication
2. User Management
3. Pond Management
4. Batch Management
5. Feeding
6. Mortalitas
7. Pond Condition
8. Harvest
9. Analytics
10. Reporting
11. Notification

Analytics tidak boleh dibuat sebelum Feeding dan Harvest selesai karena bergantung pada data operasional.
