@extends('layout.user')

@section('content')

<style>
.katalog {
    background: linear-gradient( to top, #071a3d 0%, #0b2f6b 55%, #1264c8 100%);
    min-height: 100vh;
    padding: 30px;
    }

    .game-container {
        padding: 20px;
        width: 100%;
        margin-bottom: 30px;
    }

    .game-container .row {
        justify-content: center;
    }

    .game-container .col {
        max-width: 300px;
    }

    .game-container .card {
        height: 100%;
        border: none;
        border-radius: 10px;
        overflow: hidden;
    }

    .game-container .card-img-top {
        width: 100%;
        height: 350px;
        object-fit: cover;
    }

    @media (max-width: 768px) {
        .katalog {
            padding: 15px;
        }

        .game-container .col {
            max-width: 350px;
        }

        .game-container .card-img-top {
            height: 300px;
        }
    }
</style>

<div class="katalog">

    <div class="game-container">

        <h2 class="mb-4" style="color: white;"><strong>Koleksi Game Saya</strong></h2>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

            @forelse ($transaksi as $item)

                <div class="col">
                    <div class="card">

                        <img src="{{ asset('assetsAdmin/images/' . $item->game->cover) }}"
                             class="card-img-top"
                             alt="{{ $item->game->nama_game }}">

                    </div>
                </div>

            @empty

                <div class="col-12 text-center" style="color: white;">
                    <p>Belum ada game yang kamu beli.</p>
                </div>

            @endforelse

        </div>

    </div>
</div>

@endsection
