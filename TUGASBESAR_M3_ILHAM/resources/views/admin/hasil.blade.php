{{-- Baris umpan balik di tabel admin. Bahan: $aksi (isi flash 'aksi'), $galat (daftar pesan gagal, boleh kosong), $anchor (true kalau baris ini target #hasil-aksi). --}}
@php $gagal = $galat->isNotEmpty(); @endphp
<tr class="hasil-aksi{{ $gagal ? ' hasil-galat' : '' }}" @if ($anchor) id="hasil-aksi" @endif>
  <td colspan="6">
    <div class="hasil" data-hasil tabindex="-1" role="{{ $gagal ? 'alert' : 'status' }}">
      <div>
        <p class="hasil-judul">{{ $aksi['judul'] }}</p>
        @if ($gagal)
          <ul>
            @foreach ($galat as $pesan)
              <li>{{ $pesan }}</li>
            @endforeach
          </ul>
        @else
          <p class="hasil-isi">{{ $aksi['isi'] }}</p>
        @endif
      </div>
    </div>
  </td>
</tr>
