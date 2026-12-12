
@extends('admin.template')

@section('title', 'Tambah Menu')

@section('content')
<div class="container-fluid">

    <h3 class="mb-4">Tambah Menu Baru</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.menus.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Menu</label>
                    <input type="text" name="name"
                           class="form-control"
                           value="{{ old('name') }}" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category"
                           class="form-control"
                           value="{{ old('category') }}" required>
                    @error('category')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description"
                              class="form-control"
                              rows="4" required>{{ old('description') }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="price"
                           class="form-control"
                           min="0" step="0.01"
                           value="{{ old('price') }}" required>
                    @error('price')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Menu</label>
                    <input type="file" name="image"
                           class="form-control"
                           accept="image/*" required>
                    @error('image')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="is_available"
                           value="1" class="form-check-input"
                           id="available" checked>
                    <label for="available" class="form-check-label">
                        Menu tersedia
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Menu
                </button>

                <a href="{{ route('admin.menus.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>
</div>
@endsection
