@extends('layout.admin')
 
@section('title', 'Tambah Game')
@section('subtitle', 'Isi formulir berikut untuk menambah game baru')
 
@section('content')
  <div class="text-start">
    <form action="{{ route('admin.game.store') }}" method="POST">

    <form action="{{ route('admin.game.store') }}" method="POST" enctype="multipart/form-data">
    <!-- pada edit.blade.php: action tetap route('admin.game.update', $game) -->

      @csrf
 
      @include('admin.game._form')
 
      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
        <a href="{{ route('admin.game.index') }}" class="btn-custom btn-custom-secondary">
          Batal
        </a>
      </div>
    </form>
  </div>
@endsection
