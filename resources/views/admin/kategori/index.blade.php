
@extends('layout.admin')

@section('content')

@include('admin._alert')

<style>
    .kategori-container {
        padding: 20px;
        width: 100%;
    }

    .btn-tambah {
        color: white;
        border: none;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 15px;
    }

    .kategori-card {
        height: 100%;
        border: none;
        border-radius: 12px;
        overflow: hidden;
        background: white;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
    }

    .kategori-card .card-body {
        padding: 22px;
    }

    .jumlah-game {
        color: #6c757d;
        font-size: 14px;
    }

    .kategori-card .card-title {
        color: #071a3d;
        font-weight: bold;
        font-size: 20px;
    }
</style>

<div class="kategori-container">

    <div class="d-flex justify-content-end mb-4">

        <a href="{{ route('admin.kategori.create') }}"
            class="btn btn-tambah"
            style="background: linear-gradient(to right, #071a3d 0%, #0b2f6b 55%, #1264c8 100%)">
            <i class="bi bi-plus-lg"></i> Tambah Kategori
        </a>

    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

        @forelse ($kategori as $item)

            <div class="col">

                <div class="card kategori-card">

                    <div class="card-body d-flex flex-column align-items-center justify-content-center">

                        <h5 class="card-title">
                            {{ $item->nama_kategori }}
                        </h5>

                        <p class="jumlah-game mb-0">
                            <i class="bi bi-collection"></i>
                            {{ $item->game_count }} Game
                        </p>

                        <div class="card-footer bg-white border-0 d-flex justify-content-center gap-2">

                            <a href="{{ route('admin.kategori.edit', $item) }}"
                                class="btn btn-sm"
                                style="background-color: #1264c8; color: white;">
                                <i class="bi bi-pencil"></i> Edit
                            </a>

                            <form action="{{ route('admin.kategori.destroy', $item) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12 text-center">
                <p>Belum ada kategori.</p>
            </div>

        @endforelse

    </div>

</div>

@endsection
