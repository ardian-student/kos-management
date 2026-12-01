# PRD — Sistem Manajemen Kos

| | |
|---|---|
| **Versi** | 1.0 (Draft) |
| **Tanggal** | 1 Desember 2026 |
| **Status** | Draft untuk review |
| **Platform** | Web app (responsif, mobile-first) |

---

## 1. Ringkasan

Sistem Manajemen Kos adalah aplikasi web untuk membantu **pemilik kos** mengelola data **kamar, penghuni, dan pembayaran** secara terpusat, menggantikan pencatatan manual (buku, chat, atau spreadsheet yang tercecer).

Sistem hanya berfokus pada **sisi pemilik kos**. Calon penyewa **tidak memiliki akun**; mereka hanya dapat melihat informasi kamar melalui halaman publik dan memesan lewat **tautan direct WhatsApp** ke pemilik.

## 2. Latar Belakang & Masalah

Pemilik kos umumnya mengalami kesulitan berikut:

1. **Data kamar tidak terpusat** — sulit mengetahui kamar mana yang kosong, terisi, atau sedang perbaikan.
2. **Data penghuni tersebar** — identitas, kontak, tanggal masuk, dan kontrak tidak tercatat rapi.
3. **Pembayaran sulit dilacak** — tidak jelas siapa yang sudah bayar, belum bayar, atau menunggak; rawan salah hitung.
4. **Penagihan manual** — pemilik harus mengingat jatuh tempo tiap penghuni.
5. **Promosi kamar kosong tidak efisien** — calon penyewa bertanya berulang-ulang soal harga, fasilitas, dan ketersediaan.

## 3. Tujuan

### 3.1 Tujuan Produk
- Memberikan satu tempat untuk mengelola kamar, penghuni, dan pembayaran.
- Mengurangi waktu dan kesalahan pencatatan administrasi kos.
- Memudahkan calon penyewa melihat kamar tersedia dan menghubungi pemilik langsung.

### 3.2 Metrik Keberhasilan
| Metrik | Target |
|---|---|
| Pemilik dapat menambahkan kamar & penghuni pertama | < 10 menit sejak login pertama |
| Pencatatan satu pembayaran | < 30 detik |
| Akurasi status pembayaran (lunas/menunggak) vs pencatatan nyata | 100% |
| Waktu rekap pendapatan bulanan | < 1 menit (dari sebelumnya manual) |
| Klik tombol "Pesan via WhatsApp" dari halaman publik | Dipantau sebagai indikator minat |

## 4. Ruang Lingkup

### 4.1 In Scope
- Autentikasi pemilik kos.
- Manajemen kamar (CRUD, status, harga, fasilitas, foto).
- Manajemen penghuni (CRUD, riwayat hunian).
- Manajemen pembayaran (tagihan, pencatatan, status, riwayat).
- Dashboard ringkasan dan laporan sederhana.
- Halaman publik katalog kamar (read-only) dengan tombol direct WhatsApp.

### 4.2 Out of Scope (versi 1.0)
- Akun, login, atau dashboard untuk penyewa/penghuni.
- Pemesanan atau booking langsung di dalam sistem.
- Payment gateway / pembayaran online otomatis.
- Pengiriman pesan WhatsApp otomatis (WhatsApp Business API). Pengingat hanya berupa tautan yang dibuka manual oleh pemilik.
- Dukungan multi-pemilik / multi-cabang (kemungkinan fase berikutnya).
- Aplikasi mobile native.

## 5. Pengguna

| Peran | Deskripsi | Akses |
|---|---|---|
| **Pemilik Kos** (user utama) | Mengelola seluruh data kos | Login, akses penuh ke semua fitur |
| **Calon Penyewa** (pengunjung publik) | Mencari informasi kamar | Tanpa login, hanya halaman katalog publik + tombol WhatsApp |

### Persona Utama — Pemilik Kos
- Mengelola 5–50 kamar, biasanya sendiri atau dibantu keluarga.
- Terbiasa memakai HP dan WhatsApp, kurang terbiasa dengan software kompleks.
- Butuh antarmuka sederhana, cepat, dan nyaman dipakai di layar HP.

## 6. Kebutuhan Fungsional

Prioritas: **P0** = wajib (MVP), **P1** = penting, **P2** = opsional / fase lanjut.

### 6.1 Autentikasi
| ID | Kebutuhan | Prioritas |
|---|---|---|
| AUTH-01 | Pemilik dapat login dengan email/username dan password | P0 |
| AUTH-02 | Pemilik dapat logout | P0 |
| AUTH-03 | Pemilik dapat mengubah password | P1 |
| AUTH-04 | Fitur lupa password (reset via email) | P2 |

### 6.2 Manajemen Kamar
| ID | Kebutuhan | Prioritas |
|---|---|---|
| ROOM-01 | Tambah, lihat, ubah, hapus data kamar (nomor/nama, tipe, harga per bulan, deskripsi) | P0 |
| ROOM-02 | Status kamar: **Tersedia**, **Terisi**, **Perawatan** | P0 |
| ROOM-03 | Status otomatis menjadi *Terisi* saat penghuni ditempatkan, dan *Tersedia* saat penghuni check-out | P0 |
| ROOM-04 | Daftar fasilitas per kamar (AC, kamar mandi dalam, WiFi, dll.) | P1 |
| ROOM-05 | Unggah beberapa foto per kamar | P1 |
| ROOM-06 | Filter dan pencarian kamar berdasarkan status/tipe/harga | P1 |
| ROOM-07 | Kamar yang masih ditempati tidak dapat dihapus | P0 |
| ROOM-08 | Atur apakah kamar ditampilkan di katalog publik atau disembunyikan | P1 |

### 6.3 Manajemen Penghuni
| ID | Kebutuhan | Prioritas |
|---|---|---|
| TEN-01 | Tambah, lihat, ubah data penghuni: nama, nomor WhatsApp, pekerjaan/instansi, alamat asal, kontak darurat | P0 |
| TEN-02 | Tempatkan penghuni ke kamar dengan tanggal masuk dan tanggal jatuh tempo bayar | P0 |
| TEN-03 | Proses check-out penghuni (tanggal keluar) dan arsipkan datanya | P0 |
| TEN-04 | Riwayat hunian dan riwayat pembayaran per penghuni | P1 |
| TEN-05 | Unggah foto/scan identitas (KTP) | P2 |
| TEN-06 | Pencarian dan filter penghuni (aktif / sudah keluar) | P1 |
| TEN-07 | Pindah kamar (pindahkan penghuni ke kamar lain tanpa kehilangan riwayat) | P2 |

### 6.4 Manajemen Pembayaran
| ID | Kebutuhan | Prioritas |
|---|---|---|
| PAY-01 | Sistem membuat **tagihan bulanan** otomatis untuk setiap penghuni aktif sesuai harga kamar dan jatuh tempo | P0 |
| PAY-02 | Pemilik mencatat pembayaran: jumlah, tanggal, metode (tunai/transfer), catatan | P0 |
| PAY-03 | Status tagihan: **Belum Bayar**, **Lunas**, **Sebagian**, **Terlambat/Menunggak** | P0 |
| PAY-04 | Dukungan pembayaran sebagian dan sisa tagihan | P1 |
| PAY-05 | Daftar tunggakan beserta jumlah hari keterlambatan | P0 |
| PAY-06 | Tombol **kirim pengingat via WhatsApp**: membuka `wa.me` dengan pesan tagihan yang sudah terisi | P1 |
| PAY-07 | Unggah bukti transfer | P2 |
| PAY-08 | Cetak/unduh kuitansi pembayaran (PDF) | P2 |
| PAY-09 | Biaya tambahan per tagihan (listrik, air, denda, deposit) | P2 |
| PAY-10 | Pembayaran yang sudah dicatat dapat dikoreksi/dibatalkan dengan jejak perubahan | P1 |

### 6.5 Dashboard & Laporan
| ID | Kebutuhan | Prioritas |
|---|---|---|
| DASH-01 | Ringkasan: total kamar, terisi, tersedia, tingkat hunian (%) | P0 |
| DASH-02 | Ringkasan keuangan bulan berjalan: total tagihan, terbayar, belum terbayar | P0 |
| DASH-03 | Daftar penghuni yang jatuh tempo / menunggak | P0 |
| DASH-04 | Laporan pendapatan per bulan (tabel dan grafik sederhana) | P1 |
| DASH-05 | Ekspor laporan ke CSV/Excel | P2 |

### 6.6 Halaman Publik (Sisi Calon Penyewa)
| ID | Kebutuhan | Prioritas |
|---|---|---|
| PUB-01 | Halaman katalog publik tanpa login yang menampilkan daftar kamar | P0 |
| PUB-02 | Setiap kamar menampilkan foto, harga, fasilitas, dan status ketersediaan | P0 |
| PUB-03 | Tombol **"Pesan via WhatsApp"** yang membuka `https://wa.me/<nomor_pemilik>?text=<pesan>` dengan pesan otomatis berisi nama kamar (contoh: "Halo, saya tertarik dengan Kamar A3. Apakah masih tersedia?") | P0 |
| PUB-04 | Kamar berstatus Terisi/Perawatan ditandai jelas dan tombol pesan dinonaktifkan atau diberi label | P1 |
| PUB-05 | Halaman detail kamar dengan galeri foto | P1 |
| PUB-06 | Informasi umum kos: nama, alamat, peta lokasi, aturan kos | P1 |
| PUB-07 | Tampilan responsif dan ringan untuk pengguna HP | P0 |

### 6.7 Pengaturan
| ID | Kebutuhan | Prioritas |
|---|---|---|
| SET-01 | Profil kos: nama, alamat, deskripsi, nomor WhatsApp pemilik (dipakai untuk tombol pesan publik) | P0 |
| SET-02 | Pengaturan tanggal jatuh tempo default dan template pesan pengingat | P1 |
| SET-03 | Pengaturan rekening/instruksi pembayaran yang ditampilkan di pesan tagihan | P1 |

## 7. Alur Pengguna Utama

### 7.1 Calon Penyewa Memesan Kamar
1. Calon penyewa membuka halaman katalog publik.
2. Melihat kamar, harga, fasilitas, dan status.
3. Menekan **Pesan via WhatsApp** pada kamar yang tersedia.
4. WhatsApp terbuka dengan pesan otomatis ke pemilik.
5. Negosiasi dan kesepakatan dilakukan di luar sistem (via WhatsApp).
6. Pemilik memasukkan data penghuni ke sistem dan menempatkannya ke kamar.

### 7.2 Pemilik Menempatkan Penghuni Baru
1. Pemilik login, buka menu **Penghuni → Tambah**.
2. Mengisi data penghuni, memilih kamar tersedia, tanggal masuk, dan jatuh tempo.
3. Sistem mengubah status kamar menjadi *Terisi* dan membuat tagihan pertama.

### 7.3 Pemilik Mencatat Pembayaran
1. Pemilik membuka daftar tagihan atau halaman penghuni.
2. Memilih tagihan, lalu menekan **Catat Pembayaran** dan mengisi jumlah, tanggal, metode.
3. Sistem memperbarui status tagihan (Lunas/Sebagian) dan dashboard.

### 7.4 Pemilik Menagih Tunggakan
1. Pemilik membuka daftar **Tunggakan** di dashboard.
2. Menekan **Kirim Pengingat WhatsApp** pada penghuni terkait.
3. WhatsApp terbuka dengan pesan tagihan siap kirim; pemilik mengirim secara manual.

### 7.5 Penghuni Check-out
1. Pemilik membuka data penghuni, memilih **Check-out**, dan mengisi tanggal keluar.
2. Sistem menghentikan pembuatan tagihan baru, mengarsipkan penghuni, dan mengubah status kamar menjadi *Tersedia*.

## 8. Model Data (Konseptual)

```
Owner (id, nama, email, password_hash)
Kos (id, owner_id, nama, alamat, deskripsi, whatsapp_number)

Room (id, kos_id, nama_nomor, tipe, harga_bulanan, deskripsi,
      status[tersedia|terisi|perawatan], tampil_publik)
RoomFacility (id, room_id, nama_fasilitas)
RoomPhoto (id, room_id, url, urutan)

Tenant (id, nama, no_whatsapp, pekerjaan, alamat_asal,
        kontak_darurat, status[aktif|keluar])
Occupancy (id, tenant_id, room_id, tanggal_masuk, tanggal_keluar,
           tanggal_jatuh_tempo, harga_disepakati, aktif)

Invoice (id, occupancy_id, periode, jumlah_tagihan, jatuh_tempo,
         status[belum_bayar|sebagian|lunas|terlambat])
Payment (id, invoice_id, jumlah, tanggal_bayar, metode,
         catatan, bukti_url)
```

**Relasi utama:** Kos 1—N Room · Room 1—N Occupancy · Tenant 1—N Occupancy · Occupancy 1—N Invoice · Invoice 1—N Payment.

## 9. Kebutuhan Non-Fungsional

| Kategori | Kebutuhan |
|---|---|
| **Usability** | Mobile-first, antarmuka sederhana dalam Bahasa Indonesia, tindakan utama maksimal 3 langkah |
| **Performa** | Halaman utama dimuat < 3 detik pada koneksi 4G; katalog publik ringan (gambar dikompres/lazy-load) |
| **Keamanan** | Password di-hash, sesi aman (HTTPS), proteksi dasar dari SQL injection/XSS/CSRF, halaman admin hanya dapat diakses pemilik |
| **Privasi** | Data penghuni (identitas, nomor HP) tidak pernah tampil di halaman publik |
| **Keandalan** | Backup database berkala, pencatatan pembayaran bersifat konsisten (transaksi atomik) |
| **Kompatibilitas** | Browser modern (Chrome, Safari, Firefox, Edge) versi terbaru; layar HP hingga desktop |
| **Maintainability** | Kode modular, dokumentasi setup, validasi input di sisi server |

## 10. Struktur Halaman (Sitemap)

**Publik**
- `/` — Katalog kamar
- `/kamar/:id` — Detail kamar + tombol WhatsApp

**Panel Pemilik (perlu login)**
- `/login`
- `/dashboard`
- `/kamar` (daftar, tambah, ubah)
- `/penghuni` (daftar, tambah, detail, check-out)
- `/pembayaran` (tagihan, catat pembayaran, tunggakan)
- `/laporan`
- `/pengaturan`

## 11. Rekomendasi Teknologi (Opsional)

Bagian ini hanya saran; dapat disesuaikan dengan keahlian tim.

- **Frontend:** React / Next.js atau Laravel Blade + Tailwind CSS
- **Backend:** Laravel / Node.js (Express/NestJS)
- **Database:** MySQL / PostgreSQL
- **Penyimpanan foto:** storage lokal atau layanan object storage
- **Deployment:** VPS atau platform hosting (dengan HTTPS)

## 12. Rencana Rilis

| Fase | Cakupan | Fitur |
|---|---|---|
| **MVP (v1.0)** | Fungsi inti | Semua kebutuhan **P0**: login, CRUD kamar & penghuni, tagihan & pencatatan pembayaran, tunggakan, dashboard dasar, katalog publik + WhatsApp |
| **v1.1** | Penyempurnaan | Kebutuhan **P1**: foto kamar, pengingat WhatsApp, pembayaran sebagian, laporan pendapatan, detail kamar publik, pengaturan template pesan |
| **v1.2+** | Pengembangan lanjut | Kebutuhan **P2**: kuitansi PDF, bukti transfer, ekspor laporan, biaya tambahan, pindah kamar, reset password |

## 13. Risiko & Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Pemilik kurang terbiasa dengan aplikasi | Adopsi rendah | UI sederhana, onboarding singkat, bahasa awam |
| Data pembayaran salah input | Laporan tidak akurat | Validasi input, fitur koreksi dengan jejak perubahan |
| Status kamar publik tidak sinkron dengan kondisi nyata | Calon penyewa kecewa | Status otomatis dari data hunian + opsi ubah manual |
| Kebocoran data penghuni | Pelanggaran privasi | Pisahkan jelas data publik vs privat, autentikasi ketat |
| Kehilangan data | Kerugian operasional | Backup terjadwal |

## 14. Asumsi & Pertanyaan Terbuka

**Asumsi**
- Satu pemilik mengelola satu kos (single tenant) pada versi 1.0.
- Seluruh transaksi pembayaran terjadi di luar sistem (tunai/transfer); sistem hanya mencatat.
- Komunikasi pemesanan sepenuhnya melalui WhatsApp pribadi/bisnis pemilik.

**Perlu diputuskan**
1. Apakah satu pemilik bisa memiliki **lebih dari satu kos/cabang**?
2. Apakah tagihan **listrik/air** terpisah dari harga sewa, atau sudah termasuk?
3. Apakah ada **deposit** dan **denda keterlambatan**, dan bagaimana aturannya?
4. Apakah sewa selalu **bulanan**, atau ada paket **harian/mingguan/tahunan**?
5. Apakah perlu **asisten/penjaga kos** dengan akses terbatas (multi-user)?
6. Apakah data identitas penghuni (KTP) wajib disimpan di sistem?

## 15. Kriteria Penerimaan MVP

- [ ] Pemilik dapat login dan mengelola data kamar (tambah, ubah, hapus, ubah status).
- [ ] Pemilik dapat menambahkan penghuni, menempatkannya ke kamar, dan melakukan check-out.
- [ ] Tagihan bulanan terbentuk otomatis untuk setiap penghuni aktif.
- [ ] Pemilik dapat mencatat pembayaran dan status tagihan berubah dengan benar.
- [ ] Daftar tunggakan dan dashboard menampilkan data akurat.
- [ ] Halaman publik menampilkan kamar beserta status, dan tombol WhatsApp membuka chat dengan pesan otomatis yang benar.
- [ ] Data pribadi penghuni tidak dapat diakses dari halaman publik.
- [ ] Aplikasi berfungsi baik di layar HP dan desktop.
