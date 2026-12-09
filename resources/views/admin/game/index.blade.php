
@extends('layout.admin')

@section('content')

@include('admin._alert')

<style>
    .game-card {
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border: none;
        border-radius: 12px;
    }

    .game-card img {
        width: 100%;
        object-fit: cover;
    }

    .game-card .card-body {
        flex: 1;
    }

    .game-card .card-title {
        font-weight: bold;
        color: #0b2f6b;
    }

    .game-card .card-text {
        min-height: 48px;
    }

    .game-card .card-footer {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 8px;
        padding: 15px;
    }

    .search-container {
        background: white;
        padding: 20px;
        border-radius: 20px;
        width: 100%;
        margin-bottom: 25px;
    }

    .search-container .form-control {
        width: 220px;
        padding: 8px;
        border-radius: 8px;
    }

    .btn-tambah {
        color: white;
        border: none;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 15px;
    }

    .btn-cari {
        background: linear-gradient(to right, #071a3d 0%, #0b2f6b 55%, #1264c8 100%);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 14px;
    }

    .pagination {
        display: flex;
        justify-content: center;
        margin-top: 20px;
    }

    .pagination .page-link {
        color: #0b2f6b;
    }

    .pagination .active .page-link {
        background-color: #0b2f6b;
        border-color: #0b2f6b;
        color: white;
    }
</style>

<div class="search-container">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

        <a href="{{ route('admin.game.create') }}"
            class="btn btn-tambah"
            style="background: linear-gradient(to right, #071a3d 0%, #0b2f6b 55%, #1264c8 100%)">
            <i class="bi bi-plus-lg"></i> Tambah Game
        </a>

        <form action="{{ route('admin.game.index') }}"
            method="GET"
            class="d-flex gap-2">

            <input type="text"
                name="q"
                value="{{ request('q') }}"
                class="form-control"
                placeholder="Cari game...">

            <button type="submit" class="btn btn-cari">
                <i class="bi bi-search"></i>
            </button>

        </form>

    </div>

</div>

<div style="background: linear-gradient(to top, #071a3d 0%, #0b2f6b 55%, #1264c8 100%); padding: 20px; border-radius: 27px; width: 100%; box-sizing: border-box;">

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

        @forelse ($game as $item)

            <div class="col">

                <div class="card game-card">

                    <img src="{{ asset('storage/' . $item->cover) }}"
                        class="card-img-top"
                        alt="{{ $item->nama_game }}"
                        style="height: 350px">

                    <div class="card-body">

                        <h4 class="card-title">
                            {{ $item->nama_game }}
                        </h4>

                        <p class="card-text">
                            {{ $item->deskripsi }}
                        </p>

                        <p class="mb-1">
                            <strong>Developer:</strong> {{ $item->developer }}
                        </p>

                        <p class="mb-1">
                            <strong>Publisher:</strong> {{ $item->publisher }}
                        </p>

                        <p class="mb-1">
                            <strong>Platform:</strong> {{ $item->platform }}
                        </p>

                        <p class="mb-1">
                            <strong>Tahun Rilis:</strong> {{ $item->tahun_rilis }}
                        </p>

                        <p class="fw-bold mt-3">
                            Rp{{ number_format($item->harga, 0, ',', '.') }}
                        </p>

                    </div>

                    <div class="card-footer bg-white border-0">

                        <a href="{{ route('admin.game.show', $item) }}"
                            class="btn btn-sm"
                            style="background: linear-gradient(to top, #071a3d 0%, #0b2f6b 55%, #1264c8 100%); color: white;">
                            <i class="bi bi-eye"></i> Detail
                        </a>

                        <a href="{{ route('admin.game.edit', $item) }}"
                            class="btn btn-sm"
                            style="background-color: #f0ad4e; color: white;">
                            <i class="bi bi-pencil"></i> Edit
                        </a>

                        <form action="{{ route('admin.game.destroy', $item) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus game ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i> Hapus
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center">
                        Belum ada data game.
                    </div>
                </div>
            </div>

        @endforelse

    </div>

    <div class="pagination-container">
        {{ $game->links() }}
    </div>

</div>

@endsection
