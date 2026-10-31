# Tindak lanjut audit antislop #001, Laundry Abah

Tanggal: 2026-10-31. Disetujui: semua nomor (1 sampai 14). Tambahan dari lo: notifikasi setelah
bikin pesanan ikut direvisi, jadi nomor 7 dikerjakan penuh (semua halaman, bukan hanya admin).

## Status per nomor

| No | Temuan | Status | Yang dilakukan |
|----|--------|--------|----------------|
| 1 | Banner sukses = kotak alert bawaan | Selesai | Banner dihapus. Umpan balik jadi baris di bawah baris yang diubah (`admin/hasil.blade.php`), latar sedikit beda, tanpa kotak berwarna. |
| 2 | Redirect lempar ke atas halaman | Selesai | Redirect membawa `#pesanan-{id}`, dan JS memusatkan hasilnya di layar. Setelah hapus, kabar muncul tepat di tempat baris itu tadi. |
| 3 | Teks notifikasi generik | Selesai | Hanya menyebut yang berubah. Contoh: "Status jadi sedang dikerjakan, 3 kg, total Rp21.000." Tanpa perubahan: "Tidak ada perubahan." Hapus: "Pesanan #5 atas nama Budi (Laundry Kiloan) sudah dihapus." |
| 4 | `window.confirm` bawaan browser | Selesai | Diganti `<dialog>`: judul "Hapus pesanan #5?", rincian nama dan layanan, tombol "Batal" (fokus awal) dan "Hapus pesanan". Escape dan klik di luar menutupnya. |
| 5 | Error tidak bilang baris mana | Selesai | Error muncul di bawah barisnya, baris diberi latar kemerahan, input yang salah mendapat `aria-invalid` dan border merah. Validasi pindah ke `Validator::make` supaya redirect bisa membawa anchor baris. |
| 6 | Tombol tanpa keadaan proses | Selesai | Simpan jadi "Menyimpan..." dan terkunci, tombol di dialog jadi "Menghapus...". Pulih kalau halaman dipulihkan dari tombol kembali. |
| 7 | Komponen notifikasi dipakai bersama | Selesai (semua halaman) | `.pesan-sukses` dan `.pesan-error` dihapus dari base.css. Gantinya `.kabar`. Lihat bagian "Notifikasi sisi pelanggan". |
| 8 | Skala tipografi datar dan kecil | Selesai | Isi 16px, lima tingkat: 14 / 16 / 20 / 28 / 36 px. Ukuran pecahan (12.5, 13.5) dibuang. Lihat "Skala sebelum dan sesudah". |
| 9 | Semua px, tanpa token | Selesai | Token `--t-*` berbasis rem di `:root`. Tidak ada lagi `font-size` dalam px. |
| 10 | Tabel admin terlalu padat | Selesai | Sel 16px, kontrol 48px di semua layar, tombol 16px, padding sel 18px, total harga 20px tebal. |
| 11 | Kontainer sempit dan tidak segaris | Selesai | Navbar dan admin sama-sama 1280px. Form order 800px, cek pesanan 720px, masuk dan daftar 480px. Logo 44px. Ikon layanan 80px. |
| 12 | File yatim | Selesai | Dihapus: `navbar.css`, `dataOrder.css`, `akun.css`, `welcome.blade.php`. Sudah dicek tidak ada referensi. |
| 13 | Label status admin | Selesai, pendekatan berbeda | Dropdown kini memakai `LABEL_STATUS` ("Menunggu dijemput", dst), sama dengan yang dilihat pelanggan. Gue menilai dropdown tertutup sudah menampilkan label, jadi tidak menambah teks status kedua. Gantinya: baris yang sudah selesai dibuat mundur (teks abu), dan berat 0 diberi keterangan "Belum ditimbang". |
| 14 | DESIGN.md | Selesai, perlu lo cek | `DESIGN.md` dibuat dari komentar base.css yang sudah ada. Dial ENERGY 1 / RHYTHM 1 / MOTION 1 gue simpulkan dari kode, bukan dari lo. Koreksi kalau salah. |

## Notifikasi sisi pelanggan (tambahan dari lo)

| Situasi | Sebelum | Sesudah |
|---------|---------|---------|
| Tamu selesai order, diarahkan ke Daftar | Banner hijau: "Pesanan berhasil dibuat. Buat akun dengan nomor ini untuk melihat status cuciannya." | Di bawah judul "Daftar": **Pesanan #12 sudah masuk.** lalu "Dijemput Selasa, 15 Januari 2030. Buat akun dengan nomor ini supaya status cuciannya bisa dicek." |
| Akun yang sudah masuk selesai order, ke Cek Pesanan | Banner hijau: "Pesanan berhasil dibuat." | Pita di dalam kartu pesanan terbaru: **Pesanan sudah masuk.** Kartunya sendiri sudah menampilkan nomor, jadwal, dan status. |
| Selesai daftar akun | Banner hijau: "Akun sudah jadi." | **Akun dibuat.** lalu "Pesanan dengan nomor ini tampil di bawah." (atau "Pesanan berikutnya tampil di halaman ini." kalau belum ada pesanan) |
| Order gagal validasi | Kotak merah berisi daftar | Judul "Pesanan belum terkirim. Perbaiki yang berikut:" lalu daftarnya |

Semua kabar hanya tampil sekali (flash), dan tidak mengulang saat halaman dimuat ulang.

## Skala sebelum dan sesudah

| Elemen | Sebelum | Sesudah |
|--------|---------|---------|
| Teks isi | 15px | 16px |
| Sel tabel admin | 14px | 16px |
| Header kolom, teks pendukung | 13px | 14px |
| Tombol admin | 13px | 16px |
| h2 (judul bagian) | 17px | 20px |
| h1 (judul halaman) | 28px | 28 sampai 36px (mengikuti lebar layar) |
| Total harga di tabel | 15px | 20px tebal |
| Tinggi input dan tombol di admin | 40px | 48px |
| Tinggi input form | 48px | 52px |
| Tombol utama | 48px | 52 sampai 56px |
| Logo navbar | 36px | 44px |
| Lebar navbar vs admin | 1120px vs 1280px | 1280px keduanya |

Satu penyimpangan dari usulan di audit: lantai huruf gue taruh di 14px, bukan 13px, karena 13px
termasuk yang lo keluhkan terlalu kecil.

## Perubahan di luar daftar audit

- Format rupiah hasil hitung langsung di browser ("Rp 21.000" dengan spasi) disamakan dengan yang dicetak server ("Rp21.000").
- Empat test yang sudah gagal sebelum perubahan ini diperbaiki: `/` yang di-redirect, teks "Hitungan otomatis" dan "Belum ada pesanan" yang sudah tidak ada di view.
- Delapan test baru untuk umpan balik (simpan, tanpa perubahan, gagal, hapus, posisi kabar hapus, kabar order tamu, kabar order akun, kabar akun dibuat).
- Baris admin: "#5 · Budi" (titik tengah) diganti nama di baris pertama dan "#5, 0812..." di baris kedua.

## Verifikasi

- `php artisan test`: 39 lulus, 0 gagal (sebelum perubahan: 27 lulus, 4 gagal). Dijalankan dengan database memori, `database.sqlite` lo tidak tersentuh.
- `admin.js` diuji di jsdom terhadap HTML aktual hasil render (setelah simpan, gagal, hapus): 25 skenario lulus (total langsung, kunci tombol, dialog buka/batal/konfirmasi, tombol Tutup, fokus, pemulihan dari cache).
- Kontras 13 pasangan warna yang gue tambahkan: semua di atas 4.5:1 (terendah 5.18:1).
- Tidak ada em dash, emoji, gradient, glow, glassmorphism, atau animasi yang jalan sendiri di file yang disentuh.

## Yang belum diverifikasi

- Tampilan belum dilihat di browser sungguhan (tidak ada browser di lingkungan ini). Yang dicek: markup, CSS yang seimbang, kontras, dan perilaku JS. Tata letak aktual di layar belum, jadi lihat langsung terutama: lebar tabel admin 1120px minimum di layar kecil, dan pita "Pesanan sudah masuk" di tepi kartu.
- Klik manual semua kontrol di browser belum dilakukan (R-35). Yang ada: uji jsdom di atas.
- `<dialog>` memakai `showModal()`. Browser yang tidak mendukungnya jatuh ke konfirmasi bawaan.

## Masih terbuka (keputusan lo)

- Rute `/admin/order` belum dilindungi login. Siapa pun yang tahu URL-nya bisa mengubah atau menghapus pesanan.
- `DESIGN.md` dan dial (nomor 14) menunggu konfirmasi lo.
