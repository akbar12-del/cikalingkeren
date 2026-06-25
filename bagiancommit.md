# Urutan Commit & Pembagian Tugas Developer

Dokumen ini menjelaskan **urutan kronologis commit (commit sequence)** serta **perintah git (git code)** untuk memudahkan 3 developer (2 Backend, 1 Frontend) berkolaborasi tanpa mengalami conflict besar.

---

## 👥 Pengenalan Tim Developer
*   **Developer 1 (BE-1 - Core & Transaksi)**: Autentikasi, core transaksi database, log aktivitas.
*   **Developer 2 (BE-2 - Inventori & Laporan)**: CRUD backend, tata letak rak, kalkulasi metrik laporan keuangan, PDF data export.
*   **Developer 3 (FE - UI/UX & Interaktivitas)**: Layout utama, CSS Tailwind, state management Alpine.js, rancangan UI dashboard/form.

---

## 📅 Urutan Commit & Perintah Git (Chronological Order)

Berikut adalah urutan langkah demi langkah penggabungan fitur ke branch utama, lengkap dengan file yang di-stage dan pesan commit-nya:

### 1. [BE-1] Commit 1: Infrastruktur Autentikasi & Keamanan
*   **Tujuan**: Menyediakan login & role middleware sebelum UI dan fitur lainnya dikembangkan.
*   **Git Code**:
    ```bash
    git add app/Http/Controllers/AuthController.php app/Models/User.php database/migrations/*_create_users_table.php routes/web.php
    git commit -m "feat: auth controller and user database migration with role middleware"
    ```

### 2. [FE] Commit 2: Design System, Layout Utama & Login UI
*   **Tujuan**: Menyiapkan template utama agar semua view nantinya seragam menggunakan style ini.
*   **Git Code**:
    ```bash
    git add resources/css/app.css resources/views/layouts/app.blade.php resources/views/auth/login.blade.php package-lock.json
    git commit -m "design: establish green minimal design system, app layouts, and login view"
    ```

### 3. [BE-2] Commit 3: Management Produk & Alert Stok Backend
*   **Tujuan**: Menyiapkan API & Controller untuk Produk serta warning stok minimum.
*   **Git Code**:
    ```bash
    git add app/Http/Controllers/ProductController.php app/Http/Controllers/StokController.php app/Models/Product.php app/Models/StockAlert.php database/migrations/*_create_products_table.php database/migrations/*_create_stock_alerts_table.php
    git commit -m "feat: product and stock alerts controller, database migrations, and models"
    ```

### 4. [FE] Commit 4: UI Management Produk & Alert Stok
*   **Tujuan**: Membuat halaman tabel produk, edit limit stok, dan modal form.
*   **Git Code**:
    ```bash
    git add resources/views/produk/ resources/views/stok/
    git commit -m "style: responsive templates for product CRUD and stock minimum configure views"
    ```

### 5. [BE-2] Commit 5: Restocking & Tata Letak Rak Backend
*   **Tujuan**: Logic input barang baru dengan validasi penempatan rak serta skema penataan rak.
*   **Git Code**:
    ```bash
    git add app/Http/Controllers/InputBarangController.php app/Http/Controllers/RakController.php app/Models/Rack.php app/Models/Category.php database/migrations/*_create_categories_table.php database/migrations/*_create_racks_table.php
    git commit -m "feat: restocking algorithm with rack recommendation and rack database schema"
    ```

### 6. [FE] Commit 6: Visualisasi Peta Rak Interaktif & Form Restock
*   **Tujuan**: Implementasi layout grid peta rak interaktif (Alpine.js) dan form input barang baru.
*   **Git Code**:
    ```bash
    git add resources/views/rak/index.blade.php resources/views/input-barang/create.blade.php
    git commit -m "feat: interactive rack layout map UI and stock replenishment interface"
    ```

### 7. [BE-1] Commit 7: Logic Inti Transaksi Kasir & Log Aktivitas
*   **Tujuan**: Menyediakan penampung transaksi pembayaran, update stok otomatis, pemicu alert, dan log audit keamanan.
*   **Git Code**:
    ```bash
    git add app/Http/Controllers/TransactionController.php app/Models/Transaction.php app/Models/TransactionItem.php app/Models/ActivityLog.php database/migrations/*_create_transactions_table.php database/migrations/*_create_transaction_items_table.php database/migrations/*_add_pembayaran_to_transactions_table.php
    git commit -m "feat: core checkout processing, stock decrement triggers, and activity log database transactions"
    ```

### 8. [FE] Commit 8: UI Aplikasi Kasir (Cart System) & Desain Nota
*   **Tujuan**: Membuat POS screen interaktif (pencarian produk, keranjang belanja dinamis, nota cetak kasir).
*   **Git Code**:
    ```bash
    git add resources/views/transaksi/index.blade.php resources/views/transaksi/nota.blade.php
    git commit -m "feat: dynamic checkout page with Alpine.js cart system and layout printing bill style"
    ```

### 9. [BE-2] Commit 9: Kalkulasi Laporan Keuangan & Kelola Karyawan Backend
*   **Tujuan**: Logic perhitungan laba/rugi, margin profit, pengelompokan transaksi detail, dan pengelolaan karyawan.
*   **Git Code**:
    ```bash
    git add app/Http/Controllers/LaporanController.php app/Http/Controllers/KaryawanController.php app/Http/Controllers/DashboardController.php
    git commit -m "feat: financial reports metrics calculations, karyawan manager, and dashboard query engine"
    ```

### 10. [FE] Commit 10: UI Dashboard, Ringkasan Laporan & Manajemen Karyawan
*   **Tujuan**: Menghubungkan dashboard charts, tabel rincian transaksi detail per periode, format print laporan PDF, dan form karyawan.
*   **Git Code**:
    ```bash
    git add resources/views/dashboard/index.blade.php resources/views/laporan/index.blade.php resources/views/laporan/pdf.blade.php resources/views/karyawan/
    git commit -m "style: dashboard metrics UI, financial detailed transaction table, PDF stylesheet, and employee lists"
    ```

### 11. [BE & FE] Commit 11: Fitur Backup Excel & Peran Admin Baru
*   **Tujuan**: Mengintegrasikan fitur pencadangan (backup) dan pemulihan (restore) database menggunakan file Excel, serta menambahkan peran Admin dengan hak akses setara Pemilik dan kemampuan mengubah password seluruh akun.
*   **Git Code**:
    ```bash
    git add composer.json composer.lock app/Http/Controllers/BackupController.php app/Http/Controllers/KaryawanController.php app/Http/Middleware/CheckRole.php app/Http/Controllers/AuthController.php database/migrations/*_add_admin_role_to_users_table.php database/seeders/DatabaseSeeder.php routes/web.php resources/views/layouts/app.blade.php resources/views/backup/index.blade.php resources/views/karyawan/index.blade.php resources/views/rak/index.blade.php resources/views/errors/403.blade.php resources/views/errors/404.blade.php tests/Feature/ExampleTest.php
    git commit -m "feat: database excel backup and admin role with password reset capabilities"
    ```

---

## 📈 Rangkuman Keseimbangan Beban Kerja

| Pengembang | Jumlah Commit | Tanggung Jawab Utama | Kompleksitas |
| :--- | :---: | :--- | :---: |
| **Developer 1 (BE-1)** | 2 Commit | Keamanan, Autentikasi, Transaksi Database Inti | Tinggi (Konsistensi & Integritas Data) |
| **Developer 2 (BE-2)** | 3 Commit | Bisnis Logic CRUD, Perhitungan Laporan, Algoritma Rak | Tinggi (Kalkulasi metrik & integrasi data) |
| **Developer 3 (FE)** | 5 Commit | Layouting CSS, State dinamis Alpine.js, Interaktivitas Rak/Kasir | Tinggi (Visualisasi data & dynamic DOM) |
| **Developer Tambahan (Backup & Admin)** | 1 Commit | Backup/Import Excel, Peran Admin, Reset Password | Tinggi (Manipulasi data I/O Excel & Keamanan Peran) |

---

## 📌 Alur Kerja Git (Best Practices)
1. **Branching**: Selalu buat branch khusus untuk tugas Anda sendiri dari `main` (contoh: `git checkout -b feat-laporan-be`).
2. **Pulling**: Lakukan `git pull origin main` secara berkala untuk memperbarui kode lokal Anda dengan commit terbaru rekan tim.
3. **Merging**: Sebelum merge ke branch `main`, pastikan file `npm run dev` dan `php artisan serve` berjalan normal dan telah lolos tes lokal untuk meminimalkan conflict.
