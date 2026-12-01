# DESIGN.md: Sistem Manajemen Kos

Dokumen ini adalah arah visual untuk aplikasi manajemen kos. Sumber arah visual: `.agents/design-md-sistema-de-monitoreo-el-ctrico-wattvision-DESIGN.md` (WattVision).

Yang diambil dari referensi: dashboard gelap, data sebagai fokus utama, satu aksen cyan, tipografi rapi, ritme 8px, dan susunan KPI, grafik, serta panel peringatan.

Yang tidak diambil: nama produk WattVision, domain listrik, satuan kWh, mata uang boliviano, ikon listrik, dan klaim produk referensi. Referensi itu adalah data visual, bukan spesifikasi produk kos.

## Design Read

Reading this as: back-office kos management untuk satu pemilik, dengan bahasa visual dark operations ledger, dial ENERGY 2 / RHYTHM 2 / MOTION 1.

Target viewport: shell pemilik dirancang untuk desktop 1024px ke atas. Katalog publik dirancang mobile-first mulai 375px. Di bawah 640px, shell pemilik hanya wajib tidak rusak.

- **ENERGY 2**: cukup tegas untuk terasa seperti alat kerja, tetapi tidak seperti landing page marketing. Fokusnya angka, status, dan tindakan.
- **RHYTHM 2**: komposisi konsisten dengan beberapa variasi nyata: baris KPI, satu area grafik, satu tabel, dan satu panel tindakan.
- **MOTION 1**: hanya transisi hover, focus, dan perubahan status. Tidak ada animasi masuk, parallax, atau pulse berulang.

## 1. Prinsip

1. **Data adalah antarmuka.** Setiap layar harus menjawab satu pertanyaan kerja: kamar mana yang kosong, siapa yang belum bayar, atau berapa pemasukan bulan ini.
2. **Satu aksen.** Cyan hanya menandai data utama, aksi utama, dan posisi aktif. Bukan untuk semua ikon, border, dan badge.
3. **Gelap karena alasan kerja.** Tema gelap dipilih untuk sesi rekap dan penagihan yang panjang, bukan karena terlihat teknologis. Tidak ada toggle tema di v1.
4. **Angka harus bisa dipindai.** Nominal, tanggal, dan jumlah memakai angka tabular dan rata kanan di kolomnya.
5. **Status tidak boleh bergantung pada warna saja.** Setiap status memakai teks atau ikon di samping warna.
6. **Jujur dengan data.** Tidak ada angka, testimoni, foto, atau aktivitas palsu. Data kosong ditampilkan sebagai kosong, bukan diisi contoh yang terlihat nyata.

## 2. Identitas

- **Nama kerja**: `[KosKu]` sebagai wordmark teks. Belum ada logo final, jadi jangan membuat logo atau ikon merek tanpa arahan.
- **Karakter**: buku besar operasional yang tenang, presisi, dan mudah diaudit. Bukan aplikasi sosial, bukan game, bukan dashboard startup.
- **Motif identitas**: **ledger rule**, yaitu garis horizontal tipis dan angka tabular yang sejajar. Motif ini berulang di tabel, ringkasan, dan kuitansi.
- **Ikon**: pintu, kunci, nota, dompet, penghuni, kalender, WhatsApp. Ikon listrik dari referensi tidak dipakai karena tidak relevan dengan kos.
- **Fokus publik**: foto kamar dan informasi kamar. Data penghuni tidak pernah tampil di halaman publik.

## 3. Warna

### Token inti

| Token | Hex | Fungsi |
|---|---|---|
| `--bg` | `#121212` | Latar halaman |
| `--surface` | `#1E1E1E` | Kartu, panel, modal |
| `--surface-hover` | `#252525` | Hover baris tabel dan item navigasi |
| `--border-subtle` | `#2C2C2E` | Garis pemisah dan border kartu dekoratif |
| `--border-control` | `#6A6A6F` | Border input, tombol sekunder, dan kontrol yang harus terlihat |
| `--text` | `#FFFFFF` | Teks utama |
| `--text-muted` | `#98989D` | Label, metadata, teks sekunder |
| `--accent` | `#00E5FF` | Aksen data utama, aksi utama, focus ring |
| `--accent-ink` | `#121212` | Teks di atas bidang cyan |
| `--danger` | `#FF453A` | Tunggakan, error, tindakan destruktif |
| `--danger-surface` | `#3A1C1C` | Latar panel peringatan |
| `--success` | `#32D74B` | Lunas, tersedia, berhasil |

Palet inti adalah netral gelap, putih, dan cyan. Merah dan hijau adalah warna status semantik, bukan warna dekoratif. Jangan memakai merah atau hijau untuk mempercantik kartu, ikon, atau judul.

### Aturan pakai

- **Cyan** hanya untuk: tombol utama, link aktif, focus ring, garis data pada grafik, dan satu angka kunci per layar.
- **Merah** hanya untuk: tagihan menunggak, error, dan aksi hapus. Jangan memakai merah untuk status kamar perawatan.
- **Hijau** hanya untuk: pembayaran lunas, kamar tersedia, dan konfirmasi berhasil.
- **Abu-abu** untuk status netral seperti kamar terisi dan kamar perawatan. Status tetap memakai label teks.
- **Tidak ada glow, glassmorphism, gradient orb, atau background grid.** Cyan adalah tinta data, bukan efek neon.
- **Gradient hanya boleh** untuk isi area di bawah garis grafik, dengan cyan transparan rendah. Bukan untuk tombol, kartu, atau latar halaman.

### Kontras yang sudah dihitung

| Pasangan | Rasio | Teks normal 4.5:1 |
|---|---:|---|
| `#FFFFFF` di `#121212` | 18.73:1 | Lulus |
| `#FFFFFF` di `#1E1E1E` | 16.67:1 | Lulus |
| `#98989D` di `#121212` | 6.52:1 | Lulus |
| `#98989D` di `#1E1E1E` | 5.81:1 | Lulus |
| `#00E5FF` di `#121212` | 12.18:1 | Lulus |
| `#121212` di `#00E5FF` | 12.18:1 | Lulus |
| `#FF453A` di `#121212` | 5.50:1 | Lulus |
| `#FF453A` di `#1E1E1E` | 4.89:1 | Lulus |
| `#FF453A` di `#3A1C1C` | 4.52:1 | Lulus |
| `#32D74B` di `#121212` | 9.77:1 | Lulus |
| `#32D74B` di `#1E1E1E` | 8.70:1 | Lulus |
| `#6A6A6F` di `#1E1E1E` | 3.10:1 | Non-teks, lulus 3:1 |

`#2C2C2E` hanya untuk garis dekoratif, bukan satu-satunya penanda batas kontrol. Input dan tombol sekunder memakai `#6A6A6F` agar batasnya tetap terlihat.

## 4. Tipografi

- **UI**: Inter. Alasan: keterbacaan tinggi untuk label padat berbahasa Indonesia dan angka campuran.
- **Angka**: JetBrains Mono untuk KPI, nominal, tanggal, dan kolom angka. Alasan: lebar karakter seragam membuat kolom nominal mudah dibandingkan.
- **Jangan** memakai JetBrains Mono untuk judul atau paragraf. Mono adalah alat untuk angka, bukan kostum teknis.
- **Skala**:
  - 12px: label tabel dan metadata
  - 14px: body, isi tabel, input
  - 16px: body besar dan teks bantuan
  - 20px: judul seksi
  - 24px: judul halaman, semi bold
  - 32px: KPI, bold
- **Line height**: 1.5 untuk body, 1.2 untuk judul, 1.1 untuk KPI.
- **Berat**: 400 body, 500 label, 600 judul, 700 KPI.
- **Angka tabular**: aktifkan `font-variant-numeric: tabular-nums` di semua tabel dan KPI.
- **Hindari** label huruf kapital dengan letter-spacing lebar. Header tabel memakai sentence case.

## 5. Spacing, Radius, dan Elevasi

- **Spacing**: kelipatan 8px. Skala utama: 8, 16, 24, 32, 48, 64.
- **Padding kartu**: 20px.
- **Padding halaman**: 32px di desktop, 24px di tablet, 16px di layar sempit. Angka layar sempit hanya menjaga isi tidak sesak, bukan target desain shell pemilik.
- **Radius kartu**: 16px.
- **Radius kontrol**: 10px untuk tombol, input, dan select. Jangan membuat semua elemen berbentuk pil.
- **Border**: 1px. Kartu memakai `--border-subtle`, kontrol memakai `--border-control`.
- **Shadow**: hanya untuk modal, dialog, dan sheet yang benar-benar mengambang. Kartu dan tabel tetap datar. Jangan memakai shadow di setiap komponen.

## 6. Layout

### Breakpoint

- **Desktop**: 1024px ke atas. Target desain shell pemilik: 12 kolom, gutter 24px, lebar konten maksimal 1280px, padding 32px.
- **Tablet**: 640px sampai 1023px. State kedua yang tetap dirancang: 8 kolom, padding 24px. Shell pemilik tetap memakai rail 224px.
- **Di bawah 640px**: 4 kolom, padding 16px. Ini bukan target desain shell pemilik, hanya batas agar isi tidak rusak. Katalog publik tetap dirancang penuh di lebar ini.

Breakpoint mengikuti konten, bukan daftar ukuran perangkat. Verifikasi utama di 1280px dan 1024px, lalu cek 375px untuk memastikan tidak ada overflow.

### Override: shell pemilik desktop-first

Instruksi pemilik: shell pemilik (Dashboard, Kamar, Penghuni, Tagihan, Laporan) hanya dirancang untuk desktop. Pola layout mobile khusus sengaja tidak dibangun: bottom navigation, tabel yang berubah menjadi kartu, urutan KPI yang diprioritaskan ulang, dan CTA yang menempel di bawah layar.

Override ini tidak membatalkan R-03 antislop sebagai lantai. Di bawah 640px tetap wajib: tanpa overflow horizontal, teks tidak keluar container, kartu tidak terpotong, dan navigasi masih bisa dibuka. Yang dikecualikan hanya tuntutan merancang state mobile tersendiri untuk shell pemilik.

### Shell aplikasi pemilik

- **Desktop dan tablet**: rail kiri 224px dengan 5 tujuan: Dashboard, Kamar, Penghuni, Tagihan, Laporan. Item aktif ditandai warna cyan, berat huruf, dan garis tepi kiri 2px. Bukan hanya warna.
- **Di bawah 640px**: rail berubah menjadi top bar dengan tombol menu berlabel `Menu` yang membuka drawer berisi 5 tujuan yang sama. Bukan bottom navigation. Drawer bisa ditutup dengan Escape atau tombol tutup, dan fokus kembali ke tombol menu.
- **Target sentuh**: minimal 44px untuk setiap kontrol yang tampil di layar sempit, termasuk tombol menu, item drawer, dan tombol tutup.
- **Top bar**: nama kos dan menu pengguna. Tanpa breadcrumb berlapis dan tanpa ikon dekoratif.
- **Jangan** menampilkan menu ke halaman yang belum ada. Jika fitur belum siap, jangan masukkan ke navigasi atau beri label `Segera hadir` yang terlihat.

### Dashboard

Tujuan layar: membantu pemilik memutuskan kamar mana yang perlu dipasarkan dan tagihan mana yang perlu ditagih.

- **Baris KPI** di desktop: 3 kartu, masing-masing 4 kolom.
  - Kamar terisi / total kamar.
  - Total tagihan belum dibayar bulan ini.
  - Jumlah penghuni menunggak.
- **Area utama** 8 kolom: grafik `Pemasukan 6 bulan terakhir`. Judul menyebut pertanyaan yang dijawab, bukan `Overview`.
- **Panel kanan** 4 kolom: `Perlu ditindak`, berisi tagihan menunggak dan kamar tersedia yang belum dipromosikan. Setiap baris punya aksi nyata.
- **Di bawah 640px**: KPI, grafik, dan panel `Perlu ditindak` turun menjadi satu kolom dengan urutan yang sama seperti desktop. Urutan tidak diprioritaskan ulang.
- **Angka KPI harus nyata.** Jangan menampilkan delta persentase jika periode pembanding tidak ada.

### Tabel

- Kolom dipilih berdasarkan keputusan yang diambil di layar itu. Untuk tagihan: nama penghuni, kamar, jatuh tempo, sisa tagihan, status, aksi.
- Nominal dan tanggal rata kanan dan memakai angka tabular.
- Baris memakai border bawah `--border-subtle`. Hover memakai `--surface-hover`.
- Aksi baris hanya berisi aksi yang benar-benar berfungsi. Tidak ada menu tiga titik berisi placeholder.
- Di bawah 640px, tabel tetap berbentuk tabel. Bungkus dalam container dengan scroll horizontal terbatas agar halaman sendiri tidak pernah scroll ke samping.

### Halaman publik

- Rute `/` adalah katalog kamar. Rute `/kamar/{id}` adalah detail kamar.
- **Mobile-first**: halaman publik dibuka dari tautan WhatsApp di ponsel, jadi 375px adalah target utama. Di 375px kartu kamar tampil satu kolom dengan foto 4:3 dan tombol `Pesan via WhatsApp` minimal 44px. Di desktop kartu tersusun tiga kolom. Tidak ada horizontal scroll di lebar mana pun.
- Tema tetap gelap dan memakai token yang sama. Foto kamar menjadi fokus, bukan ilustrasi.
- Kartu kamar memuat foto 4:3, nama kamar, harga per bulan, status, fasilitas utama, dan tombol `Pesan via WhatsApp`.
- Kamar `Terisi` atau `Perawatan` tetap terlihat, tetapi tombol pesan dinonaktifkan dan diberi label status. Jangan menyembunyikan status dengan warna saja.
- Halaman detail memuat galeri, harga, fasilitas, aturan kos, lokasi, dan tombol WhatsApp.
- Tidak ada data penghuni, nomor penghuni, atau riwayat pembayaran di halaman publik.
- Tidak ada testimoni, rating, atau jumlah pengunjung yang dibuat-buat.

## 7. Komponen

### Kartu

Latar `--surface`, radius 16px, padding 20px, border 1px `--border-subtle`. Tanpa shadow. Judul kartu 20px semi bold, metadata 12px `--text-muted`.

### Tombol

- Tinggi minimal 44px, radius 10px, padding horizontal 16px.
- **Primer**: latar `--accent`, teks `--accent-ink`, hanya satu per area keputusan.
- **Sekunder**: latar `--surface`, teks `--text`, border `--border-control`.
- **Destruktif**: teks `--danger` dengan border `--danger`, bukan bidang merah penuh.
- **Disabled**: latar `--surface`, teks `--text-muted`, border `--border-subtle`, kursor `not-allowed`.
- Setiap tombol ikon wajib punya `aria-label`. Ikon dekoratif memakai `aria-hidden="true"`.

### Input dan form

- Label selalu terlihat di atas input. Jangan memakai placeholder sebagai pengganti label.
- Tinggi 44px, latar `#121212`, border `--border-control`, radius 10px.
- Fokus: outline cyan 2px dengan offset 2px. Jangan menghapus outline tanpa pengganti.
- Error: teks error di bawah input, bukan hanya border merah.
- Kelompokkan form menjadi bagian yang jelas: data penghuni, kamar dan tanggal, pembayaran.
- Aksi utama di akhir form.

### Tabel dan status

Status memakai teks dan ikon, bukan warna saja:

- `Tersedia`: hijau, ikon centang.
- `Terisi`: abu-abu terang, ikon penghuni.
- `Perawatan`: abu-abu, ikon alat.
- `Lunas`: hijau, ikon centang.
- `Sebagian`: cyan, ikon setengah lingkaran atau label teks.
- `Belum bayar`: abu-abu terang.
- `Menunggak`: merah, ikon peringatan.

Badge tidak berbentuk pil. Gunakan radius 6px, teks 12px, latar `--surface`, dan border tipis.

### Alert

Hanya untuk tunggakan dan error. Latar `--danger-surface`, teks `--danger`, border kiri 4px `--danger`, ikon peringatan, judul, dan satu kalimat tindakan. Border kiri ini berfungsi sebagai penanda status, bukan dekorasi.

### Grafik

- Grafik garis atau area untuk tren pemasukan. Bukan donut jika pertanyaannya bukan komposisi.
- Garis data cyan 2px. Isi area cyan dengan opacity rendah. Grid `--border-subtle`.
- Label sumbu 12px `--text-muted`. Tooltip memakai `--surface` dan `--border-control`.
- Setiap grafik punya judul yang menyebut pertanyaan dan periode. Contoh: `Pemasukan bulanan, 6 bulan terakhir`.
- Jangan menampilkan angka pada grafik jika datanya belum nyata.

### Empty, loading, dan error

- **Empty**: sebut alasannya dan aksi berikutnya. Contoh: `Belum ada kamar. Tambah kamar pertama untuk mulai.`
- **Loading**: teks yang menjelaskan apa yang dimuat, dengan skeleton baris yang mengikuti bentuk tabel. Bukan spinner tanpa konteks.
- **Error**: sebut apa yang gagal dan beri tombol `Coba lagi`.
- Tidak ada data contoh yang terlihat nyata di sel kosong.

## 8. Motion

- MOTION 1: transisi 150ms ease-out untuk hover, focus, dan perubahan status.
- Tidak ada animasi masuk, scroll reveal, parallax, bounce, atau pulse berulang.
- Status `Menunggak` tidak berkedip. Jika butuh perhatian, gunakan teks dan posisi, bukan animasi.
- Hormati `prefers-reduced-motion: reduce`.

## 9. Copy

- Bahasa Indonesia, kalimat pendek, kata kerja jelas.
- Gunakan label kerja: `Tambah kamar`, `Catat pembayaran`, `Kirim pengingat`, `Pesan via WhatsApp`.
- Jangan memakai `Get Started`, `Learn More`, `Seamless`, `Revolutionary`, atau istilah marketing lain.
- Format uang: `Rp1.250.000` dengan angka tabular. Format tanggal: `1 Des 2026`.
- Gunakan istilah status yang konsisten: `Tersedia`, `Terisi`, `Perawatan`, `Belum bayar`, `Sebagian`, `Lunas`, `Menunggak`.
- Jangan memakai emoji di UI.
- Placeholder harus jujur: `[Nama Kos]`, `[Nama Penghuni]`, `[Nomor WhatsApp]`. Jangan memakai nama atau nomor palsu yang terlihat nyata.

## 10. Do dan Don't

**Do**

- Tampilkan data nyata atau kosongkan.
- Pakai satu aksen cyan pada momen yang benar.
- Pakai angka tabular dan rata kanan untuk nominal.
- Sertakan teks atau ikon pada setiap status.
- Pertahankan ritme 8px. Shell pemilik desktop-first, katalog publik mobile-first.
- Uji kontras, keyboard, dan zoom 200%. Cek 375px: katalog publik dinilai penuh, shell pemilik hanya dicek tanpa overflow.

**Don't**

- Jangan memakai latar putih, warna pastel, glow, glassmorphism, atau gradient orb.
- Jangan memakai ikon listrik, kWh, Bs., atau nama WattVision.
- Jangan memakai kartu statistik dengan angka dan delta palsu.
- Jangan memakai badge pil, emoji dekoratif, atau panah di setiap tombol.
- Jangan memakai grafik tanpa pertanyaan yang jelas.
- Jangan menampilkan data penghuni di halaman publik.
- Jangan membuat testimoni, rating, atau foto orang tanpa sumber nyata.

## 11. Catatan Implementasi

- Token warna, font, radius, dan spacing didefinisikan di `resources/css/app.css` melalui `@theme` Tailwind 4.
- Scaffold saat ini memakai Instrument Sans. Arah desain ini memakai Inter, jadi ganti font saat implementasi dan pastikan Inter serta JetBrains Mono dimuat.
- Belum ada aset logo. Gunakan wordmark teks sampai ada arahan merek.
- Saat UI mulai dibangun, jalankan ulang antislop Delivery Gate dan verifikasi runtime: build, klik setiap kontrol, cek console, cek 375px, cek keyboard, dan cek kontras.
- Dokumen ini adalah arah desain, bukan implementasi UI. Status `PASS` runtime hanya boleh diklaim setelah UI benar-benar dijalankan.
