# Delivery Gate Fase 4: Katalog publik

Tanggal: 8 Des 2026. Cakupan: 4.1 sampai 4.5.

| Item | Status | Bukti |
|---|---|---|
| 4.1 Katalog `/` | PASS | Grid 1 kolom di 375px, 2 kolom di 768px, 3 kolom di 1280px. Foto 4:3 memakai `width`/`height`, `loading="lazy"`, blok `[Foto belum tersedia]` saat kosong. Kamar `tampil_publik = false` tidak muncul. |
| 4.2 Detail `/kamar/{id}` | PASS | Harga, fasilitas, aturan kos, dan lokasi dari data `Kos`. Foto utama memakai `fetchpriority="high"` dan tidak lazy. |
| 4.3 Tombol WhatsApp | PASS | `<a href>` nyata ke `https://wa.me/<nomor>?text=<pesan>`, pesan `Halo, saya tertarik dengan Kamar <nama>. Apakah masih tersedia?` ter-encode. Kamar terisi dan perawatan memakai tombol nonaktif berlabel status. |
| 4.4 Uji privasi | PASS | Test memuat penghuni dengan nama dan nomor unik, tagihan `987654`, dan pembayaran `123456`; HTML `/` dan `/kamar/{id}` tidak memuat satu pun nilai itu. |
| 4.5 State kosong dan error | PASS | Katalog kosong menampilkan alasan dan saran membuka lagi nanti. Error data menampilkan `Coba lagi`. |

## Bukti visual

Screenshot diambil dengan Firefox headless pada lebar 375, 768, dan 1280.

- 375px: header satu baris (`Kos Melati`, `Katalog kamar`, `Masuk pemilik`), kartu satu kolom, tanpa scroll horizontal.
- 768px: kartu dua kolom, tanpa scroll horizontal.
- 1280px: kartu tiga kolom, container 1280px.
- Detail 375px: harga, tombol WhatsApp, fasilitas, aturan kos, dan lokasi tersusun satu kolom tanpa terpotong.

## Kontras

Dihitung dengan `antislop-human/contrast-check.py`:

- `#ffffff` di `#121212`: 18.73:1 PASS.
- `#98989d` di `#121212`: 6.52:1 PASS.
- `#98989d` di `#1e1e1e`: 5.81:1 PASS.
- `#00e5ff` di `#121212`: 12.18:1 PASS.
- `#121212` di `#00e5ff`: 12.18:1 PASS.
- `#ff453a` di `#1e1e1e`: 4.89:1 PASS.
- `#32d74b` di `#1e1e1e`: 8.70:1 PASS.
- `#6a6a6f` di `#1e1e1e`: 3.10:1, lulus syarat batas kontrol 3:1.
- Placeholder diperbaiki dari `text-muted/70` (3.75:1) menjadi `text-muted` penuh (5.81:1 di surface).

## Catatan

- Teks di atas foto belum bisa diuji karena seeder tidak menyertakan file foto. Kartu memakai blok abu netral, jadi tidak ada teks di atas gambar pada data dev.
- Tidak ada tombol `wa.me` untuk kamar terisi atau perawatan, hanya tombol nonaktif berlabel.

## Hasil gerbang

PASS. Tidak ada FAIL.
