@extends('layouts.app')

@section('title', 'Order Laundry')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/order.css') }}" />
@endpush

@section('content')
<main class="isi">

  <div class="order-box">
    <form id="form_order_laundry" action="{{ route('order.store') }}" method="post">
      @csrf
      <section class="form-order">
        @if ($errors->any())
          <div class="kabar kabar-galat" role="alert">
            <p class="kabar-judul">Pesanan belum terkirim. Perbaiki yang berikut:</p>
            <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <h1>Pilih Layanan</h1>
        <p class="keterangan">Mau laundry kayak gimana bos.</p>
        <div class="bagian-layanan" role="radiogroup" aria-label="Pilih layanan">
          @foreach ($layanan as $item)
            <div class="jenis-layanan">
              <input
                type="radio"
                name="layanan"
                id="{{ $item['id'] }}"
                value="{{ $item['nama'] }}"
                data-harga="{{ $item['harga'] }}"
                @checked(old('layanan') === $item['nama'])
              />
              <label for="{{ $item['id'] }}">
                <img class="ikon-layanan" src="{{ asset('img/'.$item['gambar']) }}" alt="" width="80" height="80" />
                <span class="info-layanan">
                  <span class="nama">{{ $item['nama'] }}</span>
                  <span class="deskripsi">{{ $item['deskripsi'] }}</span>
                  <span class="harga">Rp{{ number_format($item['harga'], 0, ',', '.') }} / {{ $item['satuan'] }}</span>
                </span>
              </label>
            </div>
          @endforeach
        </div>

        <div class="bagian-form">
          <h2>Data Pelanggan</h2>
          @auth('pelanggan')
            <p class="atas-nama">
              Atas nama <strong>{{ auth('pelanggan')->user()->nama }}</strong>,
              WhatsApp {{ auth('pelanggan')->user()->no_telepon }}.
            </p>
          @else
            <div class="grup-form">
              <label for="nama">Nama Lengkap</label>
              <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Masukkan nama lengkap" />
            </div>
          @endauth
          <div class="baris-form">
            @guest('pelanggan')
              <div class="grup-form">
                <label for="telepon">Nomor WhatsApp</label>
                <input type="tel" id="telepon" name="telepon" value="{{ old('telepon') }}" placeholder="08xxxxxxxxxx" required />
              </div>
            @endguest
            <div class="grup-form">
              <label for="tanggal">Tanggal Pickup</label>
              <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" min="{{ now()->toDateString() }}" required />
            </div>
          </div>
          <div class="grup-form">
            <label for="alamat">Alamat Pickup</label>
            <textarea id="alamat" name="alamat" rows="4" required placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
          </div>
          <div class="grup-form">
            <label for="catatan">Catatan</label>
            <textarea id="catatan" name="catatan" rows="3" placeholder="Contoh: Jangan dijemur langsung matahari yah.">{{ old('catatan') }}</textarea>
          </div>
        </div>

        <button type="submit" class="tombol tombol-utama tombol-blok">Lanjut</button>
      </section>
    </form>
  </div>
</main>
@endsection
