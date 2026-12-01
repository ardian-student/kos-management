# Tasklist Sistem Manajemen Kos

Sumber: `.agents/prd.md` (prioritas P0/P1/P2), `AGENTS.md` (stack dan konvensi), `DESIGN.md` (arah visual dan target viewport).

Urutan fase mengikuti ketergantungan teknis dan prioritas PRD. Satu fase baru dimulai setelah fase sebelumnya lulus cek di bagian Verifikasi per fase.

## Keputusan yang mengikat

- Shell pemilik desktop-first (1024px ke atas). Katalog publik mobile-first (375px ke atas). Ini override resmi R-03 antislop, tercatat di `DESIGN.md`.
- Copy produk Bahasa Indonesia. Uang `Rp1.250.000`, tanggal `1 Des 2026`, status memakai istilah baku `DESIGN.md` §9.
- Model memakai atribut `#[Fillable([...])]` dan `#[Hidden([...])]`, bukan properti `$fillable`.
- Halaman publik tidak pernah memuat nama, nomor WhatsApp, atau data pembayaran penghuni.
- Tidak ada data contoh yang terlihat nyata di UI produksi. Seeder hanya untuk dev.

## Keputusan yang perlu dikonfirmasi sebelum Fase 1

Pertanyaan PRD §14 yang mengubah skema database:

1. Listrik dan air termasuk harga sewa? Usulan default: termasuk, tidak ada tagihan terpisah di v1.
2. Ada deposit dan denda keterlambatan? Usulan default: tidak ada di v1, field disiapkan di v1.2.
3. Sewa selalu bulanan? Usulan default: ya, bulanan saja sampai v1.1.
4. Satu pemilik hanya satu kos? Usulan default: ya, satu baris `Kos`, tapi skema tetap punya `kos_id`.

## Keputusan teknis

Keputusan di bawah sudah dipilih dan diterapkan ke task di fase terkait. Alasan dicatat supaya tidak dibuka ulang tanpa sebab baru.

| Area | Keputusan | Alasan |
|---|---|---|
| Auth | Manual minimal, tanpa Breeze atau Fortify | Hanya satu akun dan satu halaman login. Breeze membawa register, reset password, dan verifikasi email yang tidak dipakai, plus view Tailwind yang harus ditimpa. Register terbuka juga berbahaya untuk aplikasi satu pemilik. |
| Foto kamar | Disk `public` + `storage:link`, file di `storage/app/public/rooms/{id}/` | Untuk 50 kamar, disk lokal cukup dan paling cepat. Tidak perlu object storage. |
| Foto KTP | Disk privat, tidak lewat disk publik | KTP adalah data identitas, tidak boleh dapat diakses lewat URL tebakan. Baru dipakai di TEN-05 (P2). |
| Kompresi gambar | Intervention Image v3, WebP kualitas 80, tiga ukuran: 400px, 800px, 1600px | PRD menuntut katalog < 3 detik di 4G. GD dan Imagick tersedia di mesin ini. |
| Grafik | SVG inline dari Blade, tanpa library | Hanya satu grafik dengan 6 titik data. SVG mengikuti warna dan garis DESIGN.md tanpa menambah 70KB dan tanpa animasi yang harus dilarang. |
| PDF kuitansi | Print CSS dulu, DomPDF kalau nanti butuh PDF otomatis | Kuitansi satu halaman cukup dicetak dari browser. Tanpa dependency baru. |
| Enum status | PHP backed enum (`RoomStatus`, `TenantStatus`, `InvoiceStatus`) + cast Eloquent, kolom database tetap string | Type safety tanpa mengunci nilai di level database. Validasi memakai `Rule::enum()`. |
| Bahasa | `APP_LOCALE=id` + `lang/id/validation.php` minimal | Pesan validasi dan format tanggal otomatis Bahasa Indonesia tanpa menulis ulang pesan di setiap form. |
| Format angka dan tanggal | Helper `format_rupiah()` dan `format_tanggal()` | Satu sumber format `Rp1.250.000` dan `1 Des 2026`, dipakai semua view. |
| Tagihan bulanan | Command harian idempoten, bukan sekali sebulan | Kalau server mati tanggal 1, tagihan bulan itu tetap terbentuk keesokan harinya tanpa duplikat. |
| Zona waktu | `APP_TIMEZONE=Asia/Jakarta` | Jatuh tempo, "bulan ini", dan hari keterlambatan dihitung di WIB. Tanpa ini, angka laporan bergeser 7 jam. |
| Lebih bayar | Ditolak dengan pesan validasi, saldo lebih bayar tidak didukung di v1 | Akuntansi satu tagihan jadi sederhana dan tidak ada saldo mengambang yang harus dilacak. |
| Unggah foto | JPEG, PNG, atau WebP, maksimal 4MB, minimal 800x600, `alt` wajib diisi | Mencegah file besar dan gambar pecah di kartu 4:3, sekaligus memenuhi kebutuhan `alt` aksesibilitas. |
| Nomor WhatsApp | Satu helper `normalize_whatsapp()` untuk nomor pemilik dan penghuni | Nomor `08...`, `628...`, dan `+62...` harus berakhir di bentuk yang sama sebelum dipakai `wa.me`. |
| Backup | Scheduled command `mysqldump` ke `storage/app/backup/`, retensi 7 hari, tanpa library tambahan | PRD §9 mewajibkan backup berkala. Untuk satu database kecil, mysqldump lebih sederhana daripada paket backup. |
| Arah visual | `DESIGN.md` adalah sumber arah desain, bukan hasil klon. antislop-pixel tidak dipakai karena tidak ada referensi yang perlu direproduksi 1:1 | Skill pixel hanya untuk menyalin UI referensi atau mengekstrak design spec terukur. Di sini arah sudah ditulis tangan, jadi tidak ada capture, gate pixel, atau file `.antislop-pixel/`. |
| Tema gelap | Tema tetap gelap tanpa toggle, dengan alasan tertulis | R-21 minta alasan untuk tema tetap. `DESIGN.md` memilih dark operations ledger karena layar ini dipakai memantau angka dan status, bukan dibaca lama seperti dokumen. Toggle ditolak karena satu tema yang diuji penuh lebih aman daripada dua tema yang setengah jadi. |

## Urutan pengerjaan ringkas

1. Fondasi desain dan data
2. Autentikasi pemilik
3. Kamar
4. Pengaturan kos
5. Katalog publik
6. Penghuni dan hunian
7. Tagihan dan pembayaran
8. Dashboard
9. Fitur P1
10. Backlog P2

---

## Gerbang antislop per fase

Setiap fase dianggap selesai hanya setelah gate ini lulus. Hasilnya ditulis ke `.agents/delivery-gate-fase-N.md` sebagai daftar PASS/FAIL per item, satu baris bukti per item. Fase berikutnya tidak dimulai selama masih ada FAIL.

- **Hard Gate:** tidak ada em dash di teks yang ditulis, tidak ada overflow atau teks terpotong di 375px, 768px, 1024px, dan 1280px, tidak ada angka atau data palsu, tidak ada tautan navigasi ke halaman yang belum ada, tidak ada kontrol mati. (R-02, R-03, R-17, R-24, R-26)
- **State:** setiap tampilan data punya empty, loading, dan error, dan state kosong menyebut alasan serta aksi berikutnya. (R-27)
- **Kontras:** setiap pasangan teks lulus 4.5:1, batas kontrol dan indikator status lulus 3:1, teks di atas foto diverifikasi di titik tergelap. (R-25)
- **Keyboard dan zoom:** Tab, Enter, Space, dan Escape berfungsi, focus ring terlihat, layout bertahan di zoom 200%. (R-32, R-35)
- **Semantik:** `<html lang="id">`, satu `h1`, `header`/`nav`/`main`/`footer`, `<title>` unik, label form terlihat, `alt` terisi, kontrol ikon punya nama aksesibel. (R-39)
- **Liveliness:** dial `ENERGY 2 / RHYTHM 2 / MOTION 1` dipegang, motif `ledger rule` dipakai di tabel, ringkasan, dan kuitansi, ada satu focal point per layar, dan cyan hanya dipakai sebagai aksen. (DESIGN §1, §3)
- **Purpose-Gate:** setiap gradien, bayangan, badge, ikon, dan animasi punya alasan tertulis, dan semua animasi berhenti di `prefers-reduced-motion`. (R-19, R-31)
- **Copy:** tidak ada em dash, buzzword, atau CTA generik, dan istilah status mengikuti `DESIGN.md` §9. (R-02, R-15, R-16)
- **Bukti runtime:** `npm run build` lulus, console bersih, dan setiap kontrol diklik satu per satu dengan hasilnya dicatat. (R-35)

## Fase 1: Fondasi desain dan data

- [ ] **1.1 Token dan font.** Ganti Instrument Sans dengan Inter (UI) dan JetBrains Mono (angka) di `resources/css/app.css` dan Vite. Definisikan token `@theme`: `--color-bg`, `--color-surface`, `--color-surface-hover`, `--color-border-subtle`, `--color-border-control`, `--color-text`, `--color-text-muted`, `--color-accent`, `--color-accent-ink`, `--color-danger`, `--color-danger-surface`, `--color-success`. Tambah radius 16px kartu, 10px kontrol, 6px badge, dan skala spacing 8/16/24/32/48/64.
  - Terima jika: build Tailwind memuat Inter dan JetBrains Mono, token bisa dipakai lewat kelas utilitas, tidak ada `tailwind.config.js`.
- [ ] **1.2 Base layer.** `cursor: pointer` untuk semua kontrol aktif, `not-allowed` untuk disabled, focus ring cyan 2px offset 2px, `font-variant-numeric: tabular-nums` untuk tabel dan KPI, `prefers-reduced-motion` mematikan transisi, latar gelap tanpa toggle tema. Tetapkan dial `ENERGY 2 / RHYTHM 2 / MOTION 1` dan motif `ledger rule` sebagai bagian dari base style. (DESIGN §1, §3, §7, §8, R-39)
  - Terima jika: token transisi 150ms ease-out hanya untuk hover, focus, dan perubahan status, tidak ada animasi masuk atau pulse berulang, dan tidak ada script patch CSS. (R-19, R-33)
- [ ] **1.3 Komponen Blade dasar.** Tombol (primer, sekunder, destruktif, disabled), kartu, badge status tanpa bentuk pil, alert tunggakan, field input dengan label terlihat, tabel, serta state empty/loading/error dengan teks Indonesia. (DESIGN §7)
  - Terima jika: setiap tampilan data (daftar kamar, penghuni, tagihan, tunggakan, katalog) memakai ketiga state, bukan hanya satu, dan state kosong menyebut alasan serta aksi berikutnya. (R-27)
  - Terima jika: status tidak pernah disampaikan warna saja, badge selalu berteks, foto kamar yang belum ada memakai blok abu netral bertanda `[Foto belum tersedia]`, dan field kosong memakai placeholder yang menyebut isinya, bukan nama palsu. (R-09, R-23, R-38, R-39)
- [ ] **1.4 Shell pemilik.** Layout Blade dengan rail kiri 224px berisi 5 tujuan yang dikelompokkan dengan label tenang, penanda aktif memakai warna plus berat huruf plus garis tepi, top bar berisi wordmark `[KosKu]` dan menu pengguna. Menu pengguna hanya berisi logout sampai AUTH-03 selesai di Fase 8. Di bawah 640px rail berubah menjadi tombol `Menu` berlabel yang membuka drawer dengan `aria-expanded`, tutup lewat Escape atau tombol tutup, focus trap aktif, dan fokus kembali ke tombol. Target sentuh 44px. Skip link ke konten utama. (DESIGN §6, R-24, R-39)
- [ ] **1.5 Layout publik.** Header dan footer ringan dengan pola navigasi mobile sendiri, bukan bar desktop yang dipaksa muat. Container maksimal 1280px, padding 32px desktop dan 16px di 375px. Tombol WhatsApp punya target sentuh minimal 44px. Footer hanya memuat tautan yang benar-benar ada. Tanpa item navigasi ke halaman yang belum ada. (R-03, R-24)
- [ ] **1.6 Skema data.** Migration, model, factory, dan relasi untuk `Kos`, `Room`, `RoomFacility`, `RoomPhoto`, `Tenant`, `Occupancy`, `Invoice`, `Payment` sesuai PRD §8, ditambah `payment_revisions` untuk jejak koreksi PAY-10. Field tambahan di `Kos`: `aturan_kos` (teks) dan `peta_url` (teks, opsional). Status memakai PHP backed enum yang di-cast di model, kolom database tetap string. Nominal disimpan sebagai integer rupiah. Constraint: unik pada `invoices (occupancy_id, periode)`.
  - Terima jika: `php artisan migrate:fresh` bersih di MySQL dev dan SQLite test, relasi teruji lewat factory, cast enum teruji, insert tagihan duplikat untuk periode yang sama ditolak database.
- [ ] **1.7 Autentikasi pemilik.** Login dan logout (AUTH-01, AUTH-02) dibangun manual tanpa Breeze atau Fortify: `LoginRequest`, `Auth::attempt`, `session()->regenerate()`, throttle 5 percobaan per menit, dan satu view login sesuai `DESIGN.md`. Tidak ada rute register. Middleware `auth` memasang semua rute panel dan mengalihkan tamu ke `/login`.
  - Terima jika: tamu dialihkan ke login, login salah menampilkan pesan error, logout menghapus sesi, percobaan berlebih dibatasi, test feature lulus.
- [ ] **1.8 Bahasa dan format.** Set `APP_LOCALE=id`, tambah `lang/id/validation.php` minimal, dan helper `format_rupiah()` serta `format_tanggal()`.
  - Terima jika: pesan validasi tampil Bahasa Indonesia, `format_rupiah(1250000)` menghasilkan `Rp1.250.000`, `format_tanggal('2026-12-01')` menghasilkan `1 Des 2026`, keduanya teruji.
- [ ] **1.9 Peta rute.** Terjemahkan sitemap PRD §10 menjadi named route: publik `/` dan `/kamar/{id}`, panel `/login`, `/dashboard`, `/kamar`, `/penghuni`, `/pembayaran`, `/laporan`, `/pengaturan`. Nama route dan istilah UI memakai "pembayaran" dan "tagihan" secara konsisten. Setiap layout memasang `<html lang="id">`, satu `h1`, `header`/`nav`/`main`/`footer`, dan `<title>` unik per halaman.
  - Terima jika: `php artisan route:list` hanya memuat rute yang sudah ada halamannya, tidak ada tautan ke halaman yang belum dibangun. (R-24)
  - Terima jika: tidak ada halaman tanpa `lang`, tanpa `main`, dengan dua `h1`, atau dengan `<title>` bawaan aplikasi. (R-39)
- [ ] **1.10 Zona waktu.** Set `APP_TIMEZONE=Asia/Jakarta` dan pastikan tanggal di form serta laporan memakai zona itu.
  - Terima jika: test membuat tagihan pada 23:30 WIB tanggal 31 dan periode tetap jatuh di bulan yang benar.
- [ ] **1.11 Seeder dan factory dev.** Seeder membuat satu akun pemilik (`test@example.com`), satu `Kos`, dan data minimum dev lewat factory. Data dev tidak dipakai di produksi.
  - Terima jika: `php artisan migrate:fresh --seed` menghasilkan data yang bisa dipakai langsung untuk klik setiap layar.
- [ ] **1.12 Halaman error.** Halaman 404, 403, dan 500 berbahasa Indonesia dengan tautan kembali. Kamar `tampil_publik = false` mengembalikan 404 di `/kamar/{id}`.
  - Terima jika: request ke kamar tersembunyi menghasilkan 404, bukan halaman kosong.
- [ ] **1.13 Kesiapan produksi.** `APP_DEBUG=false`, cookie sesi `secure`, `storage:link`, dan command backup harian `mysqldump` ke `storage/app/backup/` dengan retensi 7 hari yang dijadwalkan di `routes/console.php`.
  - Terima jika: `php artisan schedule:list` memuat backup dan generator tagihan, file backup terbentuk di disk, retensi menghapus file lebih dari 7 hari.
- [ ] **1.14 Aturan copy.** Tulis aturan copy di `AGENTS.md` atau `DESIGN.md` §9 supaya dipakai saat view ditulis: tanpa em dash, tanpa buzzword, CTA menyebut aksi nyata, istilah status baku, nada mengikuti `DESIGN.md`.
  - Terima jika: aturan itu bisa dipakai sebagai daftar periksa saat menulis view, dan contoh CTA generik seperti `Selengkapnya` atau `Pelajari` tidak dipakai untuk aksi yang punya nama konkret. (R-02, R-15, R-16)
- [ ] **1.15 Higiene komentar.** Komentar menjelaskan alasan, batasan, atau perilaku yang tidak terlihat dari kode. Tanpa banner `// =====`, tanpa label ALL CAPS, tanpa TODO kabur, tanpa emoji, dan satu komentar per blok logika. (R-31)

**Verifikasi fase:** `php artisan test`, `vendor/bin/pint --test`, dan `npm run build` lulus. `php artisan migrate:fresh --seed` berjalan bersih dan `php artisan route:list` tidak memuat rute yatim. Shell tampil benar di 1280px dan 1024px, tanpa overflow di 375px. Jalankan Gerbang antislop per fase dan simpan laporan di `.agents/delivery-gate-fase-1.md`.

## Fase 2: Kamar (P0)

- [ ] **2.1 Daftar kamar.** Tabel dengan kolom nama, tipe, harga, status, aksi, dengan pagination. Nominal rata kanan dan tabular. Empty state: `Belum ada kamar. Tambah kamar pertama untuk mulai.` Filter status disiapkan untuk ROOM-06 di Fase 8.
  - Terima jika: daftar memakai komponen state empty, loading, dan error, bukan tabel kosong tanpa pesan.
- [ ] **2.2 Form tambah dan ubah kamar.** Validasi server: nama wajib dan unik, harga bilangan bulat positif, status salah satu dari `tersedia`, `terisi`, `perawatan`. Error tampil di bawah field.
- [ ] **2.3 Ubah status manual.** Aksi status dari daftar dan halaman detail. Status otomatis dari hunian menyusul di Fase 5.
- [ ] **2.4 Larangan hapus kamar terisi.** ROOM-07. Tombol hapus nonaktif dengan alasan yang terbaca, dan validasi juga di server.
  - Terima jika: test menolak hapus kamar dengan occupancy aktif, izinkan hapus kamar tanpa hunian.
- [ ] **2.5 Toggle tampil publik.** ROOM-08 dipindah dari Fase 8 ke sini karena panel `Perlu ditindak` di Fase 7 memakainya. Sakelar di form kamar untuk `tampil_publik`, dengan label yang jelas dan tidak mengandalkan warna saja.
  - Terima jika: kamar dengan `tampil_publik = false` hilang dari katalog dan mengembalikan 404 di halaman detail.

**Verifikasi fase:** daftar dan form kamar lulus 375px, 768px, 1024px, dan 1280px tanpa overflow. Jalankan Gerbang antislop per fase dan simpan laporan di `.agents/delivery-gate-fase-2.md`.

## Fase 3: Pengaturan kos (SET-01)

- [ ] **3.1 Profil kos.** Form nama, alamat, deskripsi, nomor WhatsApp pemilik, aturan kos, dan tautan peta. Satu baris `Kos`, dibuat saat pertama kali dibuka. Nomor dinormalisasi dengan `normalize_whatsapp()` dan dipakai tombol publik.
  - Terima jika: nomor tersimpan ternormalisasi (`08...`, `628...`, `+62...` diterima), tidak ada nomor palsu di placeholder, hanya tertulis `[Nomor WhatsApp]` saat kosong, tombol publik tidak dirender sebelum nomor diisi.

**Verifikasi fase:** form pengaturan lulus zoom 200% tanpa field terpotong dan tanpa label yang hilang. Jalankan Gerbang antislop per fase dan simpan laporan di `.agents/delivery-gate-fase-3.md`.

## Fase 4: Katalog publik (P0, mobile-first)

- [ ] **4.1 Katalog `/`.** Grid kartu kamar: foto 4:3 dengan `width`/`height`, nama, harga per bulan, status, fasilitas utama, tombol `Pesan via WhatsApp`. Satu kolom di 375px, dua kolom di 768px, tiga kolom di desktop. Kamar dengan `tampil_publik = false` tidak muncul.
  - Terima jika: tanpa horizontal scroll di 375px dan 768px, gambar tidak bergeser saat dimuat, kontras teks lulus 4.5:1.
  - Terima jika: foto di kartu memakai `loading="lazy"`, foto utama halaman detail memakai `fetchpriority="high"` dan tidak lazy, dan ruang gambar sudah disiapkan sebelum foto selesai dimuat. (R-40)
- [ ] **4.2 Detail `/kamar/{id}`.** Harga, fasilitas, aturan kos dan lokasi dari data `Kos` yang diisi di Fase 3, tombol WhatsApp. Galeri lengkap dan peta masuk PUB-05/PUB-06 di Fase 8.
- [ ] **4.3 Tombol WhatsApp.** `https://wa.me/<nomor>?text=<pesan>` dengan pesan `Halo, saya tertarik dengan Kamar <nama>. Apakah masih tersedia?`, di-encode dengan benar. Kamar `terisi` atau `perawatan`: tombol nonaktif dan diberi label status. Tombol adalah `<a href>` nyata, bukan `div`.
- [ ] **4.4 Uji privasi.** Test feature memastikan HTML publik tidak memuat nama penghuni, nomor WhatsApp penghuni, atau data pembayaran. (PRD §9 privasi)
- [ ] **4.5 State kosong dan error.** Katalog kosong menampilkan alasan dan aksi berikutnya. Error data menampilkan `Coba lagi`.

**Verifikasi fase:** katalog dan detail diperiksa di 375px dan 768px, tanpa horizontal scroll. Teks di atas foto diverifikasi terhadap titik tergelap, bukan hanya rata-rata. Jalankan Gerbang antislop per fase dan simpan laporan di `.agents/delivery-gate-fase-4.md`.

## Fase 5: Penghuni dan hunian (P0)

- [ ] **5.1 CRUD penghuni.** TEN-01: nama, nomor WhatsApp, pekerjaan, alamat asal, kontak darurat. Nomor dinormalisasi dengan `normalize_whatsapp()` sebelum disimpan. Daftar menandai penghuni aktif dan yang sudah keluar, memakai pagination serta state empty, loading, dan error.
- [ ] **5.2 Penempatan.** TEN-02: pilih kamar `tersedia`, tanggal masuk, jatuh tempo. Transaksi atomik: buat occupancy, ubah status kamar menjadi `terisi`, buat tagihan pertama. (ROOM-03)
  - Terima jika: kamar terisi tidak bisa dipilih lagi, double occupancy aktif ditolak di server.
- [ ] **5.3 Check-out.** TEN-03: isi tanggal keluar, hentikan tagihan baru, arsipkan penghuni, ubah kamar menjadi `tersedia`, dalam satu transaksi.
- [ ] **5.4 Riwayat hunian.** TEN-04 (P1) ditunda ke Fase 8, tapi halaman detail penghuni sudah menyiapkan tempatnya.
- [ ] **5.5 Kontras dan aksesibilitas warna.** Uji setiap pasangan warna `DESIGN.md` §5 dengan rumus kontras, termasuk teks redup di latar gelap, batas input, focus ring, dan badge status. Teks di atas foto kamar memakai scrim dan diverifikasi di titik tergelap.
  - Terima jika: teks normal minimal 4.5:1, teks besar minimal 3:1, batas kontrol dan indikator status minimal 3:1, dan tidak ada status yang hanya dibedakan warna. (R-25)
- [ ] **5.6 Zoom dan keyboard.** Periksa semua layar yang sudah ada di zoom 200%, lalu telusuri Tab, Shift+Tab, Enter, Space, dan Escape. Modal dan drawer menahan fokus, menutup dengan Escape, dan mengembalikan fokus ke pemicu. Kontrol ikon punya `aria-label`.
  - Terima jika: tidak ada teks terpotong di zoom 200%, urutan Tab mengikuti urutan visual, dan tidak ada `outline: none` tanpa pengganti. (R-32, R-35, R-39)

**Verifikasi fase:** daftar, form, dan halaman detail penghuni diperiksa di 375px, 768px, dan 1024px. Jalankan Gerbang antislop per fase dan simpan laporan di `.agents/delivery-gate-fase-5.md`.

## Fase 6: Tagihan dan pembayaran (P0)

- [ ] **6.1 Pembuatan tagihan bulanan.** PAY-01: command harian idempoten yang membuat tagihan untuk setiap occupancy aktif memakai `harga_disepakati` (fallback ke harga kamar hanya kalau kosong) dan tanggal jatuh tempo. Idempoten: tidak membuat duplikat untuk periode yang sama, dijaga juga oleh unique index `(occupancy_id, periode)`, dan tetap jalan kalau server sempat mati di awal bulan.
- [ ] **6.2 Catat pembayaran.** PAY-02: jumlah, tanggal, metode (tunai atau transfer), catatan. Simpan dalam transaksi, lalu hitung ulang status tagihan.
- [ ] **6.3 Status tagihan.** PAY-03: `Belum bayar`, `Sebagian`, `Lunas`, `Menunggak`. Menunggak dihitung dari jatuh tempo, bukan disimpan manual. Padanan label UI mengikuti `DESIGN.md` §7.
- [ ] **6.4 Daftar tunggakan.** PAY-05: daftar tagihan lewat jatuh tempo dengan jumlah hari keterlambatan, urut dari yang paling lama, memakai pagination serta state empty, loading, dan error.
- [ ] **6.5 Uji angka.** Test menghitung status untuk pembayaran nol, sebagian, penuh, dan lebih bayar. Nominal integer, tanpa float. Lebih bayar ditolak dengan pesan validasi, bukan disimpan sebagai saldo.

**Verifikasi fase:** nominal rata kanan dengan `tabular-nums`, status tagihan selalu berteks, dan form pembayaran lulus zoom 200%. Jalankan Gerbang antislop per fase dan simpan laporan di `.agents/delivery-gate-fase-6.md`.

## Fase 7: Dashboard (P0)

- [ ] **7.1 Tiga KPI.** DASH-01 dan DASH-02: hunian (terisi/total), total tagihan belum dibayar bulan ini, jumlah penghuni menunggak. Angka nyata dari query, tanpa delta persentase. Sebelum menata layar, tulis satu kalimat pekerjaan dashboard ini dan satu keputusan utama pemilik di sini (misalnya "melihat siapa yang perlu ditagih hari ini"), lalu susun hierarki dari keputusan itu, bukan dari pola sidebar plus tiga kartu plus grafik. (C-3, R-20)
- [ ] **7.2 Panel Perlu ditindak.** DASH-03: tagihan menunggak dan kamar tersedia yang belum tampil publik. Setiap baris punya aksi yang berfungsi.
- [ ] **7.3 Grafik pemasukan.** DASH-04 (P1) dipindah ke Fase 8. Sampai grafik ada, jangan tampilkan area grafik kosong.
- [ ] **7.4 Performa.** KPI dihitung lewat query agregat, bukan memuat semua baris ke PHP. Uji dengan data seeder dev dari 1.11 yang berisi minimal 50 kamar.

**Verifikasi fase:** dashboard punya satu focal point yang jelas, tidak memakai angka contoh, dan tidak menampilkan area grafik kosong. Jalankan Gerbang antislop per fase dan simpan laporan di `.agents/delivery-gate-fase-7.md`.

## Fase 8: Fitur P1

- [ ] **8.1 Kamar lanjutan.** ROOM-04 fasilitas, ROOM-05 unggah beberapa foto (disk `public` + `storage:link`, Intervention Image v3, WebP kualitas 80, ukuran 400px, 800px, 1600px, validasi JPEG/PNG/WebP maksimal 4MB dan minimal 800x600, `alt` wajib), ROOM-06 filter dan pencarian.
- [ ] **8.2 Penghuni lanjutan.** TEN-04 riwayat hunian dan pembayaran, TEN-06 pencarian dan filter aktif/keluar.
- [ ] **8.3 Pembayaran lanjutan.** PAY-04 pembayaran sebagian dengan sisa, PAY-06 pengingat WhatsApp berisi rincian tagihan, PAY-10 koreksi pembayaran memakai tabel `payment_revisions` dari 1.6 (siapa, kapan, nilai lama, nilai baru).
- [ ] **8.4 Dashboard lanjutan.** DASH-04 halaman `/laporan` berisi tabel dan grafik pemasukan 6 bulan dengan judul pertanyaan, bukan `Overview`. Grafik digambar sebagai SVG inline dari Blade, garis cyan 2px, isi area opacity rendah, tanpa library dan tanpa animasi. Rute `/laporan` baru dimasukkan ke navigasi setelah halaman ini ada. (R-24)
- [ ] **8.5 Publik lanjutan.** PUB-04 penandaan status, PUB-05 galeri detail, PUB-06 nama, alamat, peta, aturan kos.
- [ ] **8.6 Pengaturan lanjutan.** SET-02 jatuh tempo default dan template pengingat, SET-03 rekening dan instruksi pembayaran.
- [ ] **8.7 Akun.** AUTH-03 ubah password.

**Verifikasi fase:** halaman `/laporan` dan seluruh fitur P1 diperiksa di 375px, 768px, 1024px, dan 1280px. Jalankan Gerbang antislop per fase dan simpan laporan di `.agents/delivery-gate-fase-8.md`.

## Fase 9: Backlog P2 (belum dikerjakan di v1)

- [ ] PAY-07 unggah bukti transfer
- [ ] PAY-08 kuitansi PDF (mulai dari print CSS, DomPDF hanya kalau perlu PDF otomatis)
- [ ] PAY-09 biaya tambahan listrik, air, denda, deposit
- [ ] TEN-05 unggah KTP
- [ ] TEN-07 pindah kamar
- [ ] DASH-05 ekspor CSV
- [ ] AUTH-04 lupa password

## Verifikasi akhir

- [ ] `composer test` lulus, termasuk test privasi publik, test status pembayaran, test zona waktu, dan test nomor WhatsApp.
- [ ] `vendor/bin/pint --test` bersih.
- [ ] `npm run build` lulus, tidak ada error console saat halaman dibuka.
- [ ] `php artisan migrate:fresh --seed` berjalan bersih dan `php artisan schedule:list` memuat backup serta generator tagihan.
- [ ] Halaman 404 untuk kamar tersembunyi dan halaman 500 tampil dalam Bahasa Indonesia.
- [ ] Klik setiap kontrol satu per satu di shell pemilik dan katalog publik, catat hasilnya sebagai bukti.
- [ ] Cek 1280px dan 1024px untuk shell pemilik, cek 768px untuk transisi tablet, cek 375px untuk katalog publik, cek shell pemilik di 375px hanya untuk overflow.
- [ ] Cek keyboard: Tab, Shift+Tab, Enter, Space, Escape pada drawer dan modal, focus ring terlihat, urutan Tab sesuai urutan visual.
- [ ] Cek zoom 200% pada shell pemilik dan katalog publik, tidak ada teks terpotong atau scroll horizontal.
- [ ] Cek tidak ada status yang hanya dibedakan warna di seluruh layar, termasuk badge tagihan dan status kamar.
- [ ] Pastikan setiap fase punya laporan PASS/FAIL di `.agents/delivery-gate-fase-N.md` dan tidak ada FAIL yang tersisa.
- [ ] Catat deviasi PRD di `AGENTS.md`: PRD §9 menyebut mobile-first, sedangkan shell pemilik sekarang desktop-first.
