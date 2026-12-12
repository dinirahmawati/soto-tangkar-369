
@extends('admin.template')

@section('title', 'Edit Menu')

@section('content')
<div class="container-fluid">

    <h3 class="mb-4">Edit Menu</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.menus.update', $menu->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Menu</label>
                    <input type="text" name="name"
                           class="form-control"
                           value="{{ old('name', $menu->name) }}" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category"
                           class="form-control"
                           value="{{ old('category', $menu->category) }}" required>
                    @error('category')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description"
                              class="form-control"
                              rows="4" required>{{ old('description', $menu->description) }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="price"
                           class="form-control"
                           min="0" step="0.01"
                           value="{{ old('price', $menu->price) }}" required>
                    @error('price')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Saat Ini</label><br>

                    <img src="{{ asset($menu->image) }}"
                         width="130"
                         class="mb-2 rounded">

                    <input type="file" name="image"
                           class="form-control"
                           accept="image/*">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti foto.
                    </small>

                    @error('image')
                        <br><small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="is_available"
                           value="1" class="form-check-input"
                           id="available"
                           {{ $menu->is_available ? 'checked' : '' }}>

                    <label for="available" class="form-check-label">
                        Menu tersedia
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Menu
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
