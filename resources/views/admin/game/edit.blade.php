@extends('layout.admin')
 
@section('title', 'Ubah Game')
@section('subtitle', 'Perbarui data game yang dipilih')
 
@section('content')
  <div class="text-start">
    <form action="{{ route('admin.game.update', $game) }}"
      method="POST"
      enctype="multipart/form-data">

      @csrf
      @method('PUT')
 
      @include('admin.game._form')
 
      <div class="d-flex gap-2">
        <button type="submit" class="btn mt-3" style="background: linear-gradient(to right, #071a3d 0%, #0b2f6b 55%, #1264c8 100%); color: white;">
          <i class="bi bi-check-lg"></i> Simpan Perubahan
        </button>

        <a href="{{ route('admin.game.index') }}" class="btn mt-3" style="color: #0b2f6b">
          Batal
        </a>

      </div>
    </form>
  </div>
@endsection
