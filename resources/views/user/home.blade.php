
@extends('layout.user')

@section('content')

<div class="page-header"></div>

@include('layout.search')

<div class="game-container">

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

        @forelse ($game as $item)

            <div class="col">
                <div class="card h-100">

                    <img src="{{ $item->cover_url }}"
                        class="card-img-top"
                        alt="{{ $item->nama_game }}">

                    <div class="card-body">

                        <a href="{{ route('user.game.detail', $item->id) }}"
                            class="btn"
                            style="background: #e9ecef; color: #0b2f6b;">
                            <i class="bi bi-eye"></i> Detail
                        </a>

                        <button type="button"
                            class="btn"
                            style="background: linear-gradient(to right, #071a3d, #1264c8); color: white;"
                            onclick="if(confirm('Yakin ingin membeli game ini?')) document.getElementById('beli-{{ $item->id }}').submit()">
                            <i class="bi bi-cart-plus"></i> Beli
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

    <div class="pagination-container">
        {{ $game->links() }}
    </div>

</div>

@endsection
