// Halaman admin: hitung total langsung, konfirmasi hapus lewat <dialog>,
// tombol terkunci saat proses, dan perpindahan ke hasil aksi setelah halaman dimuat ulang.

const rupiah = (angka) => 'Rp' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(angka);

// ---------- total harga langsung ----------

document.addEventListener('input', (event) => {
  const input = event.target.closest('[data-berat]');

  if (!input) return;

  const baris = input.closest('tr');
  const tarif = Number(baris.dataset.tarif || 0);
  const jumlah = Math.max(0, Number(input.value || 0));

  baris.querySelector('[data-total]').textContent = rupiah(Math.round(jumlah * tarif));
});

// ---------- tombol terkunci saat proses ----------

function kunciTombol(tombol) {
  if (!tombol || tombol.disabled) return;

  tombol.dataset.teksAwal = tombol.textContent;
  tombol.textContent = tombol.dataset.teksProses || 'Memproses...';
  tombol.disabled = true;
}

function bukaKunci() {
  document.querySelectorAll('button[data-teks-awal]').forEach((tombol) => {
    tombol.textContent = tombol.dataset.teksAwal;
    tombol.disabled = false;
    delete tombol.dataset.teksAwal;
  });
}

// Tombol "kembali" di browser memulihkan halaman dari cache dengan tombol masih terkunci.
window.addEventListener('pageshow', (event) => {
  if (event.persisted) bukaKunci();
});

// ---------- konfirmasi hapus ----------

const dialog = document.getElementById('dialog-hapus');
let formHapus = null;

document.addEventListener('submit', (event) => {
  const form = event.target.closest('[data-hapus]');

  if (form) {
    // Tanpa <dialog> (browser lama) hapus tetap jalan lewat konfirmasi bawaan.
    if (!dialog || typeof dialog.showModal !== 'function') {
      if (!window.confirm(form.dataset.judul + '?')) event.preventDefault();
      return;
    }

    event.preventDefault();
    formHapus = form;
    dialog.querySelector('[data-dialog-judul]').textContent = form.dataset.judul + '?';
    dialog.querySelector('[data-dialog-rincian]').textContent = form.dataset.rincian;
    dialog.showModal();
    return;
  }

  kunciTombol(event.submitter);
});

if (dialog) {
  dialog.querySelector('[data-dialog-batal]').addEventListener('click', () => dialog.close());

  dialog.querySelector('[data-dialog-hapus]').addEventListener('click', (event) => {
    if (!formHapus) return;

    kunciTombol(event.currentTarget);
    formHapus.submit();
  });

  // klik di luar kotak dialog menutupnya, sama seperti Escape
  dialog.addEventListener('click', (event) => {
    if (event.target === dialog) dialog.close();
  });
}

// ---------- hasil aksi setelah redirect ----------

const hasil = document.querySelector('[data-hasil]');

if (hasil) {
  const barisHasil = hasil.closest('tr');
  const barisAsal = barisHasil.previousElementSibling;
  const punyaBaris = barisAsal && barisAsal.matches('.baris-baru, .baris-galat');

  const tutup = document.createElement('button');
  tutup.type = 'button';
  tutup.className = 'hasil-tutup';
  tutup.textContent = 'Tutup';
  tutup.addEventListener('click', () => {
    if (punyaBaris) {
      barisAsal.classList.remove('baris-baru', 'baris-galat');
    }
    barisHasil.remove();
    history.replaceState(null, '', location.pathname + location.search);

    const tujuan = punyaBaris
      ? barisAsal.querySelector('input, select')
      : document.getElementById('judul-daftar-pesanan');
    if (tujuan) tujuan.focus();
  });
  hasil.appendChild(tutup);

  // Pindah ke hasilnya dan bacakan ke pembaca layar. Tanpa animasi gulir.
  hasil.scrollIntoView({ block: 'center' });
  hasil.focus({ preventScroll: true });
}
