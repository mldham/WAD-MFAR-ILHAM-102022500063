@extends('layouts.app')

@section('title', 'Admin Laundry Abah')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
@endpush

@php
  $label = \App\Models\Pesanan::LABEL_STATUS;
  $aksi = session('aksi');
  $hapusSudahTampil = false;
@endphp

@section('content')
<main class="admin-page">
  <header class="admin-heading">
    <h1>Manajemen pesanan</h1>
    <div class="admin-count" aria-label="Jumlah pesanan saat ini">
      <span>Total pesanan</span>
      <strong>{{ $pesanan->count() }}</strong>
    </div>
  </header>

  <section class="admin-panel" aria-labelledby="judul-daftar-pesanan">
    <div class="panel-heading">
      <h2 id="judul-daftar-pesanan" tabindex="-1">Daftar pesanan</h2>
    </div>

    <div class="tabel-scroll">
      <table class="tabel-admin">
        <thead>
          <tr>
            <th scope="col">Pesanan</th>
            <th scope="col">Layanan</th>
            <th scope="col">Berat</th>
            <th scope="col">Total harga</th>
            <th scope="col">Status</th>
            <th scope="col">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($pesanan as $p)
            @php
              $infoLayanan = collect(config('layanan.daftar'))->firstWhere('nama', $p->layanan);
              $satuan = $infoLayanan['satuan'] ?? 'unit';
              $hargaSatuan = (int) ($p->harga ?: ($infoLayanan['harga'] ?? 0));
              $formId = 'form-pesanan-'.$p->id_pesanan;
              $beratField = 'total_berat_'.$p->id_pesanan;
              $statusField = 'status_'.$p->id_pesanan;
              $beratSekarang = old($beratField, $p->total_berat);
              $barisIni = $aksi && ($aksi['id'] ?? null) == $p->id_pesanan;
              $galatBaris = $barisIni ? collect($errors->get($beratField))->merge($errors->get($statusField)) : collect();
            @endphp

            {{-- Pesanan yang baru dihapus: kabarnya muncul di tempat barisnya tadi. --}}
            @if ($aksi && $aksi['jenis'] === 'hapus' && ($aksi['sebelum'] ?? null) == $p->id_pesanan)
              @include('admin.hasil', ['aksi' => $aksi, 'galat' => collect(), 'anchor' => true])
              @php $hapusSudahTampil = true; @endphp
            @endif

            <tr id="pesanan-{{ $p->id_pesanan }}"
                data-tarif="{{ $hargaSatuan }}"
                data-status="{{ $p->status }}"
                @class(['baris-baru' => $barisIni && $galatBaris->isEmpty(), 'baris-galat' => $barisIni && $galatBaris->isNotEmpty()])>
              <td>
                <div class="identitas-pesanan">
                  <strong>{{ $p->pelanggan->nama }}</strong>
                  <span>#{{ $p->id_pesanan }}, {{ $p->no_telepon }}</span>
                </div>
              </td>
              <td>
                <div class="info-layanan">
                  <strong>{{ $p->layanan }}</strong>
                  <span>Rp{{ number_format($hargaSatuan, 0, ',', '.') }} / {{ $satuan }}</span>
                </div>
              </td>
              <td>
                <label class="sr-only" for="berat-{{ $p->id_pesanan }}">
                  {{ $satuan === 'kg' ? 'Berat pesanan dalam kilogram' : 'Jumlah pesanan dalam '.$satuan }} #{{ $p->id_pesanan }}
                </label>
                <div class="sel-berat">
                  <div class="input-berat">
                    <input
                      id="berat-{{ $p->id_pesanan }}"
                      type="number"
                      name="{{ $beratField }}"
                      form="{{ $formId }}"
                      value="{{ $beratSekarang }}"
                      min="0"
                      max="100000"
                      step="1"
                      inputmode="numeric"
                      data-berat
                      @if ($errors->has($beratField)) aria-invalid="true" @endif
                    />
                    <span>{{ $satuan }}</span>
                  </div>
                  @if ((int) $p->total_berat === 0)
                    <span class="belum-ditimbang">Belum ditimbang</span>
                  @endif
                </div>
              </td>
              <td>
                <div class="harga-hasil" aria-live="polite">
                  <strong data-total>Rp{{ number_format((int) $beratSekarang * $hargaSatuan, 0, ',', '.') }}</strong>
                </div>
              </td>
              <td>
                <label class="sr-only" for="status-{{ $p->id_pesanan }}">Status pesanan #{{ $p->id_pesanan }}</label>
                <select id="status-{{ $p->id_pesanan }}" name="{{ $statusField }}" form="{{ $formId }}"
                        @if ($errors->has($statusField)) aria-invalid="true" @endif>
                  @foreach (\App\Models\Pesanan::STATUS as $status)
                    <option value="{{ $status }}" @selected(old($statusField, $p->status) === $status)>{{ $label[$status] }}</option>
                  @endforeach
                </select>
              </td>
              <td>
                <div class="aksi-pesanan">
                  <form id="{{ $formId }}" action="{{ route('admin.order.update', $p) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="tombol-simpan" data-teks-proses="Menyimpan...">Simpan</button>
                  </form>
                  <form
                    action="{{ route('admin.order.destroy', $p) }}"
                    method="POST"
                    data-hapus
                    data-judul="Hapus pesanan #{{ $p->id_pesanan }}"
                    data-rincian="{{ $p->pelanggan->nama }}, {{ $p->layanan }}"
                  >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="tombol-hapus">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>

            @if ($barisIni)
              @include('admin.hasil', ['aksi' => $aksi, 'galat' => $galatBaris, 'anchor' => false])
            @endif
          @empty
            @if ($aksi && $aksi['jenis'] === 'hapus')
              @include('admin.hasil', ['aksi' => $aksi, 'galat' => collect(), 'anchor' => true])
            @endif
            <tr>
              <td colspan="6">
                <div class="kosong-admin">
                  <strong>Belum ada pesanan</strong>
                  <p>Pesanan pelanggan akan muncul di halaman ini setelah mereka melakukan order.</p>
                  <a href="{{ route('order.create') }}">Lihat halaman order</a>
                </div>
              </td>
            </tr>
          @endforelse

          {{-- Yang dihapus adalah pesanan paling lama: tidak ada baris sesudahnya, kabar ditaruh di akhir. --}}
          @if ($aksi && $aksi['jenis'] === 'hapus' && ! $hapusSudahTampil && $pesanan->isNotEmpty())
            @include('admin.hasil', ['aksi' => $aksi, 'galat' => collect(), 'anchor' => true])
          @endif
        </tbody>
      </table>
    </div>
  </section>

  <dialog class="dialog-hapus" id="dialog-hapus" aria-labelledby="dialog-hapus-judul">
    <h2 id="dialog-hapus-judul" data-dialog-judul>Hapus pesanan?</h2>
    <p>Pesanan yang dihapus tidak bisa dikembalikan.</p>
    <p class="dialog-rincian" data-dialog-rincian></p>
    <div class="dialog-aksi">
      <button type="button" class="tombol-batal" data-dialog-batal autofocus>Batal</button>
      <button type="button" class="tombol-hapus tombol-hapus-final" data-dialog-hapus data-teks-proses="Menghapus...">Hapus pesanan</button>
    </div>
  </dialog>
</main>
@endsection

@push('scripts')
  <script src="{{ asset('js/admin.js') }}" defer></script>
@endpush
