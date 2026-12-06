@extends('layout.admin')
 
@section('title', 'Ubah Game')
@section('subtitle', 'Perbarui data game yang dipilih')
 
@section('content')
  <div class="text-start">
    <form action="{{ route('admin.game.update', $game) }}" method="POST">
      @csrf
      @method('PUT')
 
      @include('admin.game._form')
 
      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan Perubahan
        </button>
        <a href="{{ route('admin.game.index') }}" class="btn-custom btn-custom-secondary">
          Batal
        </a>
      </div>
    </form>
  </div>
@endsection
