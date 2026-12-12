
@extends('admin.template')

@section('title', 'Edit Artikel')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold text-danger">Edit Artikel</h3>
        <p class="text-muted">Perbarui informasi artikel Soto Tangkar 369.</p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form action="{{ route('admin.artikels.update', $artikel->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Artikel</label>

                    <input type="text"
                           name="judul"
                           class="form-control"
                           value="{{ old('judul', $artikel->judul) }}">

                    @error('judul')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal</label>

                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="{{ old('tanggal', $artikel->tanggal) }}">

                    @error('tanggal')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Isi Artikel</label>

                    <textarea name="isi"
                              class="form-control"
                              rows="7">{{ old('isi', $artikel->isi) }}</textarea>

                    @error('isi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Saat Ini</label>

                    @if($artikel->gambar)
                        <div class="mb-2">
                            <img src="{{ asset($artikel->gambar) }}"
                                 width="160"
                                 style="border-radius: 8px;">
                        </div>
                    @else
                        <p class="text-muted">Belum ada gambar.</p>
                    @endif

                    <label class="form-label fw-semibold">Ganti Gambar</label>

                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept="image/*">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar.
                    </small>

                    @error('gambar')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                <hr>

                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-save"></i> Simpan Perubahan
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
