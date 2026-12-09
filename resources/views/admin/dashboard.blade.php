
@extends('layout.admin')

@section('content')

<div class="row g-4">

    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex flex-column align-items-center justify-content-center">

                <i class="bi bi-joystick" style="font-size: 50px; color: #1264c8"></i>
                <h6 class="card-title mt-2">Game Vault</h6>
                <h3 class="card-value">{{ $totalGame }}</h3>

            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex flex-column align-items-center justify-content-center">

                <i class="bi bi-bag-check-fill" style="font-size: 50px; color: #1264c8"></i>
                <h6 class="card-title">Transactions</h6>
                <h3 class="card-value">{{ $totalTransaksi }}</h3>

            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex flex-column align-items-center justify-content-center">

                <i class="bi bi-people-fill" style="font-size: 50px; color: #1264c8"></i>
                <h6 class="card-title">Orbit Players</h6>
                <h3 class="card-value">{{ $totalPlayer }}</h3>

            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex flex-column align-items-center justify-content-center">

                <i class="bi bi-cash-stack" style="font-size: 50px; color: #1264c8"></i>
                <h6 class="card-title">Category</h6>
                <h3 class="card-value">{{ $totalKategori }}</h3>

            </div>
        </div>
    </div>

</div>

@endsection
