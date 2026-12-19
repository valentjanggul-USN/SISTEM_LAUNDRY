# WEB SISTEM INFORMASI LAUNDRY

Aplikasi ini dibangun dengan CodeIgniter 4 dan MySQL. Skema utama mengikuti normalisasi 3NF pada `tugas_valenrevisi.xlsx`, yaitu `pelanggan`, `barang`, `transaksi`, `detail_transaksi`, `parfum`, dan `layanan`. Tabel `users` adalah tabel tambahan untuk login administrator.

## Fitur
- Setup akun administrator pertama kali dan login dengan password hash.
- Dashboard ringkasan transaksi, pendapatan, pelanggan, dan barang.
- CRUD master data pelanggan, barang, layanan, dan parfum.
- Input transaksi dengan berat desimal, detail jenis/jumlah pakaian, parfum, serta hitung total otomatis.
- Nomor nota dibuat otomatis.
- Riwayat dan detail transaksi.
- Bukti transaksi digital dengan tata letak cetak thermal 80 mm.
- Laporan transaksi dan pendapatan berdasarkan rentang tanggal.

## Prasyarat
- PHP 8.2 atau lebih baru dengan ekstensi `intl`, `mbstring`, `mysqli`, `json`, `mysqlnd`, dan `curl` aktif.
- Composer.
- MySQL Server dan database `db_laundry`.
- CodeIgniter 4.7.x.

## Instalasi di Windows (folder proyek saat ini)
1. Ekstrak ZIP ke folder proyek, misalnya `D:\SISTEM_LAUNDRY`.
2. Pastikan file `.env` mengarah ke database `db_laundry` dan kredensial MySQL lokal milikmu benar. Jangan bagikan file `.env` secara publik.
3. Pastikan database sudah berisi tujuh tabel sesuai rancangan: `pelanggan`, `barang`, `layanan`, `parfum`, `transaksi`, `detail_transaksi`, `users`.
4. Buka terminal di folder proyek dan jalankan:

   ```powershell
   php spark serve
   ```

5. Buka `http://localhost:8080`.
6. Pada kunjungan pertama, sistem akan membuka halaman **Setup Administrator**. Buat username dan password sendiri (minimal 8 karakter), lalu login.

## Menjalankan setelah ZIP dipasang
```powershell
cd D:\SISTEM_LAUNDRY
php spark serve
```

## Aturan data
- Total transaksi dihitung dari `berat × harga_per_kg` dan tidak ditambahkan sebagai kolom baru.
- Satu transaksi menggunakan satu parfum.
- Rincian pakaian disimpan pada `detail_transaksi` dengan primary key gabungan `no_nota + id_barang`.
- Tidak ada modul pembayaran terpisah, DP, cicilan, pembatalan, inventaris, ataupun status pengerjaan karena tidak termasuk skema 3NF yang disepakati.
- Hindari menghapus data master yang masih digunakan oleh transaksi karena foreign key akan menolak penghapusan.
- Harga/nama layanan yang sudah digunakan transaksi dikunci dari perubahan agar total struk transaksi lama tidak ikut berubah. Buat layanan baru dengan ID berbeda jika perlu menerapkan harga baru.

## Catatan keamanan
- Password admin disimpan menggunakan `password_hash()`.
- Form POST dilindungi CSRF.
- Pastikan `CI_ENVIRONMENT = development` hanya untuk penggunaan lokal. Untuk hosting, gunakan `production` dan jangan menampilkan error debug ke publik.
- `.env` berisi konfigurasi lokal dan mungkin kredensial database; bagikan ZIP ini secara pribadi.
