
@extends('layout.admin')

@section('title', 'Detail Game')
@section('subtitle', 'Informasi lengkap game yang dipilih')

@section('content')

<style>
    .detail-container {
        background: linear-gradient(to top, #071a3d, #0b2f6b 55%, #1264c8);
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

        <div class="detail-image">
            @if ($game->cover)
                <img src="{{ asset('assetsAdmin/images/' . $game->cover) }}"
                     class="detail-cover"
                     alt="{{ $game->nama_game }}">
            @else
                <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                     style="height: 450px;">
                    Cover tidak tersedia
                </div>
            @endif
        </div>

        <div class="detail-info">

            <h4>{{ $game->nama_game }}</h4>

            <img src="{{ $buku->cover_url }}" alt="Cover {{ $buku->judul }}"
                 class="img-thumbnail mb-3" style="max-height: 220px;">

            <p class="deskripsi">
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
                <strong>Platform:</strong>
                {{ $game->platform }}
            </p>

            <p>
                <strong>Harga:</strong>
                Rp{{ number_format($game->harga, 0, ',', '.') }}
            </p>

            <div class="d-flex gap-2 mt-4">

                <a href="{{ route('admin.game.edit', $game) }}"
                   class="btn-custom btn-custom-warning">
                    <i class="bi bi-pencil"></i>
                    Edit
                </a>

                <a href="{{ route('admin.game.index') }}"
                   class="btn-custom btn-custom-secondary">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
