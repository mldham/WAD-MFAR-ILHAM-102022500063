@extends('layouts.app')

@section('title', 'Cek Pesanan')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/status.css') }}" />
@endpush

@php
  $label = \App\Models\Pesanan::LABEL_STATUS;
@endphp

@section('content')
<main class="status">
  <h1>Cek pesanan</h1>

  @if (session('akun_baru'))
    <div class="kabar" role="status">
      <p class="kabar-judul">Akun dibuat.</p>
      <p class="kabar-isi">
        {{ $pesanan->isEmpty() ? 'Pesanan berikutnya tampil di halaman ini.' : 'Pesanan dengan nomor ini tampil di bawah.' }}
      </p>
    </div>
  @endif

  @if ($pesanan->isEmpty())
    <p class="kosong">
      Belum pernah order.
      <a href="{{ route('order.create') }}">Buat pesanan baru</a>.
    </p>
  @else
    @php $p = $pesanan->first(); @endphp

    <h2>Pesanan terbaru</h2>
    <article class="pesanan">
      @if ((session('pesanan_baru.id') ?? null) == $p->id_pesanan)
        <p class="kabar-kartu" role="status"><strong>Pesanan sudah masuk.</strong></p>
      @endif
      <h3>{{ $p->layanan }}</h3>
      <p class="nomor">Pesanan #{{ $p->id_pesanan }}</p>

      <ol class="tahap" aria-label="Tahap pesanan">
        @foreach (\App\Models\Pesanan::STATUS as $i => $s)
          <li class="{{ $i < $p->tahap ? 'lewat' : '' }} {{ $i === $p->tahap ? 'sekarang' : '' }}"
              @if ($i === $p->tahap) aria-current="step" @endif>
            {{ $label[$s] }}@if ($i === $p->tahap)<span class="sr"> (tahap sekarang)</span>@endif
          </li>
        @endforeach
      </ol>

      <dl class="rincian">
        <dt>Jadwal jemput</dt>
        <dd>{{ $p->tanggal_pickup->locale('id')->translatedFormat('l, j F Y') }}</dd>

        <dt>Berat</dt>
        <dd>
          @if ($p->total_berat > 0)
            {{ $p->total_berat }} kg
          @else
            <span class="belum">Ditimbang saat dijemput</span>
          @endif
        </dd>

        <dt>Ongkir</dt>
        <dd>{{ $p->ongkir > 0 ? 'Rp'.number_format($p->ongkir, 0, ',', '.') : 'Gratis' }}</dd>

        <dt>Total harga</dt>
        <dd class="total">
          @if ($p->total_harga > 0)
            Rp{{ number_format($p->total_harga, 0, ',', '.') }}
          @else
            <span class="belum">Dihitung setelah cucian ditimbang</span>
          @endif
        </dd>
      </dl>
    </article>

    @if ($pesanan->count() > 1)
      <h2>Pesanan lainnya</h2>
      <ul class="riwayat">
        @foreach ($pesanan->slice(1) as $lama)
          <li>
            <span>
              {{ $lama->layanan }}
              <small>Pesanan #{{ $lama->id_pesanan }}, jemput {{ $lama->tanggal_pickup->locale('id')->translatedFormat('j M Y') }}</small>
            </span>
            <strong>{{ $label[$lama->status] ?? $lama->status }}</strong>
          </li>
        @endforeach
      </ul>
    @endif
  @endif
</main>
@endsection
