# Delivery Gate Fase 2: Kamar

Tanggal: 8 Des 2026. Cakupan: 2.1 sampai 2.5.

| Item | Status | Bukti |
|---|---|---|
| 2.1 Daftar kamar | PASS | Tabel nama, tipe, harga rata kanan dan tabular, status, aksi, pagination. Empty state menyebut alasan dan aksi. |
| 2.2 Form tambah dan ubah | PASS | Validasi server: nama wajib dan unik per kos, harga bilangan bulat positif, status enum. Test validasi lulus. Error tampil di bawah field. |
| 2.3 Ubah status manual | PASS | Aksi status dari daftar dan halaman ubah. Test `patch /kamar/{id}/status` lulus. |
| 2.4 Larangan hapus kamar terisi | PASS | Tombol hapus nonaktif dengan label `Masih ditempati`, dan server menolak lewat `hasActiveOccupancy()`. Dua test lulus. |
| 2.5 Toggle tampil publik | PASS | Checkbox `tampil_publik` di form. Test katalog memastikan kamar tersembunyi hilang dan detailnya 404. |

## Pemeriksaan visual

- 1280px: tabel kamar muat penuh, harga rata kanan, status memakai badge berteks.
- 1024px: rail dan tabel tetap utuh.
- 375px: shell berubah ke header dan tombol `Menu`, tanpa overflow halaman. Tabel memakai wrapper `overflow-x-auto`.

## Hasil gerbang

PASS. Tidak ada FAIL.
