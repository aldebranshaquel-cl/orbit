
@extends('layout.admin')

@section('title', 'Data Kategori')
@section('subtitle', 'Kategori yang mengelompokkan game Orbit Game')

@section('content')

@include('admin._alert')

<style>
    .kategori-container {
        padding: 20px;
        width: 100%;
    }

    .kategori-card {
        height: 100%;
        border: none;
        border-radius: 12px;
        overflow: hidden;
        background: white;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        transition: 0.2s;
    }

    .kategori-card:hover {
        transform: translateY(-4px);
    }

    .kategori-card .card-body {
        padding: 22px;
    }

    .kategori-icon {
        width: 55px;
        height: 55px;
        background: #e8f0ff;
        color: #1264c8;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin-bottom: 15px;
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

    .kategori-actions {
        display: flex;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 20px;
    }
</style>

<div class="kategori-container">

    <div class="d-flex justify-content-end mb-4">
        <a href="{{ route('admin.kategori.create') }}"
           class="btn-custom btn-custom-primary">
            <i class="bi bi-plus-lg"></i> Tambah Kategori
        </a>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

        @forelse ($kategori as $item)

            <div class="col">
                <div class="card kategori-card">

                    <div class="card-body">

                        <div class="kategori-icon">
                            <i class="bi bi-controller"></i>
                        </div>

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

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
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
