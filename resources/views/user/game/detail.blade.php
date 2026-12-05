
@extends('layout.user')

@section('content')

<style>
    .detail-container {
        background: linear-gradient(to top, #071a3d, #0b2f6b 55%, #1264c8);
        margin: 30px;
        padding: 25px;
        border-radius: 12px;
        color: white;
    }

    .detail-content {
        display: flex;
        gap: 25px;
        align-items: stretch;
    }

    .detail-image {
        width: 40%;
        flex-shrink: 0;
    }

    .detail-cover {
        width: 100%;
        height: 100%;
        min-height: 450px;
        object-fit: cover;
        border-radius: 10px;
    }

    .detail-info {
        flex: 1;
        background: white;
        color: #333;
        padding: 30px;
        border-radius: 10px;
    }

    .detail-info h3 {
        color: #0b2f6b;
        font-weight: bold;
        margin-bottom: 25px;
    }

    .detail-info p {
        margin-bottom: 18px;
        font-size: 15px;
    }

    .detail-info strong {
        color: #0b2f6b;
    }

    .detail-info .deskripsi {
        line-height: 1.7;
    }

    @media (max-width: 768px) {
        .detail-container {
            margin: 15px;
            padding: 15px;
        }

        .detail-content {
            flex-direction: column;
        }

        .detail-image {
            width: 100%;
        }

        .detail-cover {
            height: 300px;
            min-height: auto;
        }

        .detail-info {
            padding: 20px;
        }
    }
</style>

<div class="detail-container">

    <div class="detail-content">

        <!-- GAMBAR GAME -->
        <div class="detail-image">
            <img src="{{ asset('assetsAdmin/images/' . $game->cover) }}"
                 class="detail-cover"
                 alt="{{ $game->nama_game }}">
        </div>

        <!-- INFORMASI GAME -->
        <div class="detail-info">

            <h3>{{ $game->nama_game }}</h3>

            <p>
                <strong>Tentang Game Ini:</strong>
                {{ $game->deskripsi }}
            </p>


            <p>
                <strong>Developer:</strong>
                {{ $game->developer }}
            </p>

            <p>
                <strong>Publisher:</strong>
                {{ $game->publisher }}
            </p>

            <p>
                <strong>Kategori:</strong>
                {{ $game->kategori->nama_kategori }}
            </p>

            <p>
                <strong>Tahun Rilis:</strong>
                {{ $game->tahun_rilis }}
            </p>

            <p>
                <strong>Harga:</strong>
                Rp{{ number_format($game->harga, 0, ',', '.') }}
            </p>

            <a href="{{ route('user.beranda') }}"
               class="btn btn-secondary mt-3">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

        </div>

    </div>

</div>

@endsection
