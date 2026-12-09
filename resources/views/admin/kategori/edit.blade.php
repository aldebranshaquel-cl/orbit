@extends('layout.admin')
 
@section('title', 'Ubah Kategori')
@section('subtitle', 'Perbarui nama kategori yang dipilih')
 
@section('content')
  <div class="text-start">
    <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST">
      @csrf
      @method('PUT')
 
      @include('admin.kategori._form')
 
      <div class="d-flex gap-2">
        <button type="submit" class="btn mt-3" style="background: linear-gradient(to right, #071a3d 0%, #0b2f6b 55%, #1264c8 100%); color: white">
          <i class="bi bi-check-lg"></i> Simpan Perubahan
        </button>

        <a href="{{ route('admin.kategori.index') }}" class="btn mt-3" style="color: #0b2f6b">Batal</a>
      </div>
    </form>
  </div>
@endsection
