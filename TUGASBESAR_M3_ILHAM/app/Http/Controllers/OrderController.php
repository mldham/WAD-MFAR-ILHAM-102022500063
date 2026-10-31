<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    // pengganti order.html
    public function create(): View
    {
        return view('order', ['layanan' => config('layanan.daftar')]);
    }

    // pengganti order.php
    public function store(Request $request): RedirectResponse
    {
        $daftar = collect(config('layanan.daftar'))->keyBy('nama');
        $akun = Auth::guard('pelanggan')->user();

        $aturan = [
            'layanan' => ['required', Rule::in($daftar->keys()->all())],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'alamat'  => ['required', 'string'],
            'catatan' => ['nullable', 'string'],
        ];

        // Yang sudah masuk memakai nama dan nomor dari akunnya, jadi dua kolom ini tidak diminta.
        if (! $akun) {
            $aturan['nama'] = ['required', 'string', 'max:100'];
            $aturan['telepon'] = ['required', 'string', 'regex:/^\+?[0-9\s\-]{8,20}$/'];
        }

        $data = $request->validate($aturan, [
            'layanan.required' => 'Pilih salah satu layanan.',
            'layanan.in'       => 'Layanan tidak valid.',
            'telepon.regex'    => 'Nomor WhatsApp hanya boleh berisi angka, 8 sampai 15 digit.',
            'required'         => ':attribute wajib diisi.',
            'date'             => ':attribute tidak valid.',
            'after_or_equal'   => ':attribute tidak boleh sebelum hari ini.',
            'max'              => ':attribute terlalu panjang.',
        ], [
            'nama'    => 'Nama lengkap',
            'telepon' => 'Nomor WhatsApp',
            'tanggal' => 'Tanggal pickup',
            'alamat'  => 'Alamat pickup',
        ]);

        // Disimpan dalam bentuk seragam (08...) supaya pencarian di halaman Cek Pesanan cocok.
        $telepon = Pelanggan::normalisasiTelepon($akun ? $akun->no_telepon : $data['telepon']);

        $ongkir = Str::contains(Str::lower($data['alamat']), config('layanan.area_gratis_ongkir'))
            ? 0
            : config('layanan.ongkir');

        $baru = DB::transaction(function () use ($data, $daftar, $ongkir, $telepon, $akun) {
            $pelanggan = $akun ?? Pelanggan::create([
                'nama'       => $data['nama'],
                'no_telepon' => $telepon,
            ]);

            return $pelanggan->pesanan()->create([
                'layanan'        => $data['layanan'],
                'harga'          => $daftar[$data['layanan']]['harga'],
                'no_telepon'     => $telepon,
                'tanggal_pickup' => $data['tanggal'],
                'alamat'         => $data['alamat'],
                'notes'          => $data['catatan'] ?? null,
                'ongkir'         => $ongkir,
            ]);
        });

        // Isi flash dipakai view: nomor pesanan untuk menandai kartunya di Cek Pesanan,
        // dan jadwal jemput untuk kabar di halaman daftar.
        $kabar = [
            'id'     => $baru->id_pesanan,
            'jemput' => $baru->tanggal_pickup->locale('id')->translatedFormat('l, j F Y'),
        ];

        if ($akun) {
            return redirect()
                ->route('order.index')
                ->with('pesanan_baru', $kabar);
        }

        // Tamu: tawarkan akun dengan nama dan nomor yang baru diisi, supaya order berikutnya
        // dan Cek Pesanan tidak perlu mengisi lagi.
        return redirect()
            ->route('daftar')
            ->withInput(['nama' => $data['nama'], 'telepon' => $telepon])
            ->with('pesanan_baru', $kabar);
    }

    // Halaman Cek Pesanan: pesanan milik nomor WhatsApp akun yang sedang masuk.
    public function index(): View
    {
        $akun = Auth::guard('pelanggan')->user();

        $pesanan = Pesanan::where('no_telepon', Pelanggan::normalisasiTelepon($akun->no_telepon))
            ->orderByDesc('id_pesanan')
            ->limit(20)
            ->get();

        return view('data-order', ['akun' => $akun, 'pesanan' => $pesanan]);
    }
}
