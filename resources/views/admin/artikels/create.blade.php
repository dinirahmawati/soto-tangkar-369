
@extends('admin.template')

@section('title', 'Tambah Artikel')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold text-danger">Tambah Artikel</h3>
        <p class="text-muted">Masukkan informasi artikel atau berita baru.</p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form action="{{ route('admin.artikels.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Artikel</label>

                    <input type="text"
                           name="judul"
                           class="form-control"
                           value="{{ old('judul') }}"
                           placeholder="Masukkan judul artikel">

                    @error('judul')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal</label>

                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="{{ old('tanggal') }}">

                    @error('tanggal')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Isi Artikel</label>

                    <textarea name="isi"
                              class="form-control"
                              rows="7"
                              placeholder="Tuliskan isi artikel...">{{ old('isi') }}</textarea>

                    @error('isi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Artikel</label>

                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept="image/*">

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                    @error('gambar')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                <hr>

                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-save"></i> Simpan Artikel
                </button>

                <a href="{{ route('admin.artikels.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
