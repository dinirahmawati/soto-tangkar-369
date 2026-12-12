
@extends('admin.template')

@section('title', 'Data Artikel')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-danger">Data Artikel</h3>
            <p class="text-muted">Kelola artikel dan berita Soto Tangkar 369.</p>
        </div>

        <a href="{{ route('admin.artikels.create') }}"
           class="btn btn-danger">
            <i class="bi bi-plus-circle"></i> Tambah Artikel
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-danger">
                        <tr>
                            <th width="5%">No</th>
                            <th width="20%">Gambar</th>
                            <th>Judul Artikel</th>
                            <th>Tanggal</th>
                            <th width="22%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($artikels as $artikel)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="text-center">
                                    @if($artikel->gambar)
                                        <img src="{{ asset($artikel->gambar) }}"
                                             width="100"
                                             height="70"
                                             style="object-fit: cover; border-radius: 8px;">
                                    @else
                                        <span class="text-muted">Tidak ada gambar</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $artikel->judul }}
                                </td>

                                <td>
                                    {{ $artikel->tanggal
                                        ? \Carbon\Carbon::parse($artikel->tanggal)->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    <a href="{{ route('admin.artikels.edit', $artikel->id) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>

                                    <form action="{{ route('admin.artikels.destroy', $artikel->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    Belum ada data artikel.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
