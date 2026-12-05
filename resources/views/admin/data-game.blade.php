@extends('layout.admin')

@section('content')

@include('layout.create_search')

<div style="
    background: linear-gradient(to top, #071a3d 0%, #0b2f6b 55%, #1264c8 100%);
    padding: 20px;
    border-radius: 27px;
    width: 100%;
    box-sizing: border-box;
">

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

        @forelse ($game as $item)

        <div class="col">
            <div class="card h-100">

                <img src="{{ asset('assetsAdmin/images/' . $item->cover) }}"
                     class="card-img-top"
                     alt="{{ $item->nama_game }}">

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

                <div class="card-footer d-flex gap-2 bg-white border-0">

                    <a href="#" class="btn btn-sm"
                       style="background-color: #1264c8; color: white">
                        <i class="bi bi-pencil"></i> Edit
                    </a>

                    <a href="#" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i> Hapus
                    </a>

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

</div>

@endsection