# DESIGN.md, Laundry Abah

Ditranskripsi dari keputusan yang sudah tertulis di komentar `public/css/base.css` dan dari
perubahan di audit antislop #001. Bukan arahan baru. Ubah bagian mana pun kalau tidak sesuai.

Dial: ENERGY 1 / RHYTHM 1 / MOTION 1 (disimpulkan dari kode, belum dikonfirmasi pemilik).

## Identitas
- Warna inti navy `#2b588d`, diambil dari logo. Sisanya netral.
- Oranye `#c2410c` hanya untuk satu tombol utama per halaman.
- Gelembung dari logo dipakai sebagai penanda pilihan (radio layanan) dan tahap pesanan.

## Bentuk
- Tombol pil penuh, kolom isian 12px, kartu 20px. Bentuk berbeda untuk fungsi berbeda.
- Tanpa bayangan. Pemisah memakai garis 1px.

## Huruf
- Inter. Alasan: sudah dipakai proyek ini, terbaca di form dan angka tabel.
- Skala lima tingkat berbasis rem: 14 / 16 / 20 / 28 / 36 px (`--t-kecil`, `--t-isi`, `--t-sedang`,
  `--t-besar`, `--t-judul`). Ukuran baru ditambah di `:root` base.css, bukan di CSS halaman.

## Lebar
- Navbar dan halaman admin: 1280px. Form order: 800px. Cek pesanan: 720px. Masuk dan daftar: 480px.

## Umpan balik aksi
- Ditulis sebagai fakta di tempat aksi terjadi, bukan kotak alert berwarna di atas halaman.
- Nama aksi sama dari tombol sampai kabar: Simpan jadi "Tersimpan.", Hapus jadi "Dihapus.".
- Pesan gagal menyebut apa yang gagal dan baris atau kolom mana.

## Gerak
- Hanya keadaan hover dan tekan. Tidak ada animasi yang jalan sendiri.
