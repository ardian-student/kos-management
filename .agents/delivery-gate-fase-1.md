# Delivery Gate Fase 1: Fondasi desain dan data

Tanggal: 8 Des 2026. Cakupan: 1.1 sampai 1.15.

Bukti perintah yang dijalankan:

- `composer dump-autoload` lulus, 6956 kelas.
- `php artisan migrate:fresh --seed` lulus di MySQL dev.
- `php artisan route:list` memuat 21 rute, tidak ada rute yatim.
- `php artisan test` lulus 34 test, 110 assertion.
- `vendor/bin/pint --test` lulus.
- `npm run build` lulus, font Inter dan JetBrains Mono masuk `public/build/assets`.

| Item | Status | Bukti |
|---|---|---|
| 1.1 Token dan font | PASS | `resources/css/app.css` memakai Inter dan JetBrains Mono, token `@theme` lengkap, tidak ada `tailwind.config.js`. |
| 1.2 Base layer | PASS | `cursor: pointer`, `not-allowed`, focus ring cyan 2px offset 2px, `tabular-nums`, `prefers-reduced-motion` mematikan transisi. Hanya hover, focus, dan status yang bertransisi 150ms. |
| 1.3 Komponen dasar | PASS dengan catatan | Tombol, badge, alert, field, select, textarea, tabel, pagination, empty, error, dan loading tersedia. Loading belum tampil karena halaman dirender server; komponen siap dipakai saat ada data async. |
| 1.4 Shell pemilik | PASS | Rail 224px, 5 tujuan, penanda aktif warna plus berat huruf plus garis tepi, top bar, drawer di bawah 1024px dengan `aria-expanded`, Escape, focus trap, dan skip link. |
| 1.5 Layout publik | PASS | Header dan footer ringan, container 1280px, padding 16px di 375px, tombol WhatsApp minimal 44px, tanpa tautan mati. |
| 1.6 Skema data | PASS | 9 migration, 9 model, 8 factory. Unique index `invoices (occupancy_id, periode)` diuji dan menolak duplikat. |
| 1.7 Autentikasi | PASS | Tamu dialihkan ke login, login salah menampilkan pesan, throttle 5 percobaan, logout menghapus sesi. Tanpa rute register. |
| 1.8 Bahasa dan format | PASS | `APP_LOCALE=id`, `lang/id/validation.php`, `format_rupiah(1250000)` = `Rp1.250.000`, `format_tanggal('2026-12-01')` = `1 Des 2026`, teruji. |
| 1.9 Peta rute | PASS | Route name sesuai sitemap. Semua halaman yang dirutekan ada. `lang="id"`, satu `h1`, `main`, dan `<title>` unik diverifikasi lewat HTTP. |
| 1.10 Zona waktu | PASS | `APP_TIMEZONE=Asia/Jakarta`. Test pada 31 Des 2026 pukul 23.30 WIB tetap memakai periode `2026-12`. |
| 1.11 Seeder dev | PASS | Seeder membuat `test@example.com`, 1 kos, 12 kamar, 3 penghuni, 6 tagihan, 5 pembayaran. |
| 1.12 Halaman error | PASS | 404, 403, 500 berbahasa Indonesia. Kamar `tampil_publik = false` mengembalikan 404, teruji. |
| 1.13 Kesiapan produksi | PASS | `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, `storage:link` aktif, `backup:run` membuat file `.sql` (29 KB), retensi 7 hari, dan `schedule:list` memuat backup serta `invoices:generate`. |
| 1.14 Aturan copy | PASS | `DESIGN.md` §9 memuat aturan copy dan istilah status baku. |
| 1.15 Higiene komentar | PASS | Tidak ada banner, TODO, emoji, atau komentar yang mengulang kode. `pint --test` lulus. |

## Catatan deviasi

- Generator tagihan bulanan ikut dibuat di Fase 1 karena `schedule:list` pada 1.13 memintanya. Logikanya minimal dan idempoten; Fase 6 tetap harus menambah pencatatan pembayaran, status, dan tunggakan.
- Status loading untuk tampilan data belum punya momen tampil di aplikasi server-rendered. Komponennya ada, tetapi tidak dipaksakan tampil supaya tidak menambah animasi masuk.

## Hasil gerbang

Tidak ada FAIL pada item yang bisa diuji. Dua catatan di atas dicatat sebagai deviasi, bukan kegagalan.
