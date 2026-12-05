
@extends('layout.user')

@section('content')

<style>
    .page-header {
        height: 400px;
        background: url("/assetsAdmin/images/orbit_banner.png") center / cover no-repeat;
        border-radius: 12px;
        margin: 30px 30px 2rem;
    }

    .game-container {
        background: linear-gradient(to top, #071a3d, #0b2f6b 55%, #1264c8);
        padding: 20px;
        border-radius: 12px;
        width: auto;
        margin: 30px;
    }

    .game-container .card-img-top {
        width: 100%;
        height: 550px;
        object-fit: cover;
    }

    .game-container .card-body {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .game-container .card-body .btn {
        width: 25%;
    }

    @media (max-width: 768px) {
        .page-header {
            height: 200px;
            margin: 15px 15px 1.5rem;
        }

        .navbar-search-wrapper {
            width: auto;
            max-width: none;
            margin: 10px 15px 25px;
        }

        .game-container {
            margin: 15px;
            padding: 15px;
        }

        .game-container .card-img-top {
            height: 300px;
        }

        .game-container .card-body .btn {
            width: 50%;
        }
    }
</style>

<div class="page-header"></div>

@include('layout.search')

<div class="game-container">

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

        @forelse ($game as $item)

            <div class="col">
                <div class="card h-100">

                    <img src="{{ asset('assetsAdmin/images/' . $item->cover) }}"
                         class="card-img-top"
                         alt="{{ $item->nama_game }}">

                    <div class="card-body">

                        <a href="{{ route('user.game.detail', $item->id) }}"
                           class="btn"
                           style="background: #e9ecef; color: #0b2f6b;">
                            <i class="bi bi-info-circle"></i>
                            Detail
                        </a>

                        <button type="button"
                                class="btn"
                                style="background: #0b2f6b; color: white;"
                                onclick="if(confirm('Yakin ingin membeli game ini?')) document.getElementById('beli-{{ $item->id }}').submit()">
                            <i class="bi bi-cart-plus"></i>
                            Beli
                        </button>

                        <form id="beli-{{ $item->id }}"
                              action="{{ route('user.game.beli', $item->id) }}"
                              method="POST">
                            @csrf
                        </form>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12 text-center text-white">
                <p>Belum ada game pada katalog.</p>
            </div>

        @endforelse

    </div>
</div>

@endsection
