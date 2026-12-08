# Delivery Gate Fase 3: Pengaturan kos

Tanggal: 8 Des 2026. Cakupan: 3.1.

| Item | Status | Bukti |
|---|---|---|
| 3.1 Profil kos | PASS | Form nama, alamat, deskripsi, nomor WhatsApp, aturan kos, dan tautan peta. Satu baris `Kos` dibuat saat halaman pertama dibuka. |

Bukti tambahan:

- `normalize_whatsapp()` menerima `08`, `628`, `+62`, dan spasi atau tanda hubung. Test lulus untuk semua bentuk.
- Nomor tersimpan sebagai `6281234567890` setelah submit `+62 812-3456-7890`.
- Placeholder kosong memakai `[Nama Kos]`, `[Alamat kos]`, `[Nomor WhatsApp]`, bukan nama atau nomor palsu.
- Tombol publik tidak dirender saat `whatsapp_number` kosong. Test katalog memastikan teks `Pemesanan lewat WhatsApp belum tersedia.` tampil dan tidak ada `wa.me`.
- Form lulus 1024px tanpa field terpotong. Di 375px form menjadi satu kolom.
- Zoom 200%: pada viewport 1024px, lebar efektif menjadi 512px dan tata letak memakai kolom tunggal. Tidak ada field dengan lebar tetap yang memotong label.

## Hasil gerbang

PASS. Tidak ada FAIL.
