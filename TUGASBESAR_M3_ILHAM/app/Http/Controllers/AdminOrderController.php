<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function index(): View
    {
        $pesanan = Pesanan::with('pelanggan')->orderByDesc('id_pesanan')->get();

        return view('admin.order', compact('pesanan'));
    }

    // Umpan balik disimpan di session 'aksi' dan ditampilkan sebagai baris di bawah baris yang
    // diubah (lihat admin/hasil.blade.php). Redirect membawa anchor supaya baris itu langsung terlihat.
    public function update(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $id = $pesanan->id_pesanan;
        $beratField = 'total_berat_'.$id;
        $statusField = 'status_'.$id;

        $validator = Validator::make($request->all(), [
            $beratField => ['required', 'integer', 'min:0', 'max:100000'],
            $statusField => ['required', Rule::in(Pesanan::STATUS)],
        ], [
            $beratField.'.required' => 'Isi berat atau jumlah pesanan.',
            $beratField.'.integer' => 'Berat atau jumlah harus berupa angka bulat.',
            $beratField.'.min' => 'Berat atau jumlah tidak boleh di bawah 0.',
            $beratField.'.max' => 'Berat atau jumlah terlalu besar. Maksimal 100.000.',
            $statusField.'.required' => 'Pilih status pesanan.',
            $statusField.'.in' => 'Status yang dipilih tidak dikenal.',
        ]);

        if ($validator->fails()) {
            return $this->kembaliKeBaris($id)
                ->withErrors($validator)
                ->withInput()
                ->with('aksi', ['jenis' => 'galat', 'id' => $id, 'judul' => 'Belum tersimpan.']);
        }

        $data = $validator->validated();
        $totalBerat = (int) $data[$beratField];
        $infoLayanan = collect(config('layanan.daftar'))->firstWhere('nama', $pesanan->layanan);
        $satuan = $infoLayanan['satuan'] ?? 'unit';
        $hargaSatuan = (int) ($pesanan->harga ?: ($infoLayanan['harga'] ?? 0));
        $totalHarga = $totalBerat * $hargaSatuan;

        $pesanan->update([
            'total_berat' => $totalBerat,
            'total_harga' => $totalHarga,
            'status' => $data[$statusField],
        ]);

        // Hanya sebut yang benar-benar berubah.
        $ubah = [];
        if ($pesanan->wasChanged('status')) {
            $ubah[] = 'status jadi '.mb_strtolower(Pesanan::LABEL_STATUS[$pesanan->status]);
        }
        if ($pesanan->wasChanged('total_berat')) {
            $ubah[] = $totalBerat.' '.$satuan;
        }
        if ($pesanan->wasChanged('total_harga') || $pesanan->wasChanged('total_berat')) {
            $ubah[] = 'total Rp'.number_format($totalHarga, 0, ',', '.');
        }

        $aksi = $ubah === []
            ? ['jenis' => 'tetap', 'id' => $id, 'judul' => 'Tidak ada perubahan.', 'isi' => 'Berat dan status masih sama seperti sebelumnya.']
            : ['jenis' => 'ubah', 'id' => $id, 'judul' => 'Tersimpan.', 'isi' => ucfirst(implode(', ', $ubah)).'.'];

        return $this->kembaliKeBaris($id)->with('aksi', $aksi);
    }

    // Baris yang dihapus sudah tidak ada, jadi kabarnya ditaruh di tempat baris itu tadi:
    // tepat sebelum pesanan berikutnya yang lebih lama ('sebelum'), atau di akhir tabel kalau tidak ada.
    public function destroy(Pesanan $pesanan): RedirectResponse
    {
        $id = $pesanan->id_pesanan;
        $nama = $pesanan->pelanggan->nama ?? 'pelanggan';
        $layanan = $pesanan->layanan;
        $berikutnya = Pesanan::where('id_pesanan', '<', $id)->max('id_pesanan');

        $pesanan->delete();

        return redirect()->to(route('admin.order.index').'#hasil-aksi')->with('aksi', [
            'jenis' => 'hapus',
            'id' => null,
            'sebelum' => $berikutnya,
            'judul' => 'Dihapus.',
            'isi' => "Pesanan #{$id} atas nama {$nama} ({$layanan}) sudah dihapus.",
        ]);
    }

    private function kembaliKeBaris(int $id): RedirectResponse
    {
        return redirect()->to(route('admin.order.index').'#pesanan-'.$id);
    }
}
