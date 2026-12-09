
@extends('layout.user')

@section('content')

<div class="katalog">

    <div class="game-container">

        <h2 class="mb-4 text-center text-white">
            <strong>Koleksi Game Saya</strong>
        </h2>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

            @forelse ($transaksi as $item)

                <div class="col">
                    <div class="card">

                        <img src="{{ $item->game->cover_url }}"
                            class="card-img-top"
                            alt="{{ $item->game->nama_game }}">

                    </div>
                </div>

            @empty

                <div class="col-12 text-center text-white">
                    <p>Belum ada game yang kamu beli.</p>
                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection
