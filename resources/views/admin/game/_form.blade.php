<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="nama_game" class="form-label">Nama Game</label>
        <input type="text" id="nama_game" name="nama_game"
               value="{{ old('nama_game', $game->nama_game) }}"
               class="form-control @error('nama_game') is-invalid @enderror">
        @error('judul')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
 
    <div class="col-md-6">
        <label for="kategori_id" class="form-label">Kategori</label>
        <select id="kategori_id" name="kategori_id"
                class="form-select @error('kategori_id') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->id }}"
                    @selected(old('kategori_id', $game->kategori_id) == $item->id)>
                    {{ $item->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
 
    <div class="col-md-6">
        <label for="developer" class="form-label">Developer</label>
        <input type="text" id="developer" name="developer"
               value="{{ old('developer', $game->developer) }}"
               class="form-control @error('developer') is-invalid @enderror">
        @error('developer')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
 
    <div class="col-md-6">
        <label for="publisher" class="form-label">Publisher</label>
        <input type="text" id="publisher" name="publisher"
               value="{{ old('publisher', $game->publisher) }}"
               class="form-control @error('publisher') is-invalid @enderror">
        @error('publisher')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
 
    <div class="col-md-6">
        <label for="tahun_rilis" class="form-label">Tahun Rilis</label>
        <input type="number" id="tahun_rilis" name="tahun_rilis"
               value="{{ old('tahun_rilis', $game->tahun_rilis) }}"
               class="form-control @error('tahun_rilis') is-invalid @enderror">
        @error('tahun_rilis')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="platform" class="form-label">Platform</label>

        <input type="text" id="platform" name="platform"
            value="{{ old('platform', $game->platform) }}"
            placeholder="Contoh: PC, PlayStation, Xbox, Handphone"
            class="form-control @error('platform') is-invalid @enderror">

        @error('platform')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
 
    <div class="col-md-6">
        <label for="harga" class="form-label">Harga</label>
        <input type="number" id="harga" name="harga" min="0"
            value="{{ old('harga', $game->harga) }}"
            class="form-control @error('harga') is-invalid @enderror">
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="cover" class="form-label">
            Cover Game (opsional, JPG/PNG maks 2 MB)
        </label>

        <input type="file" id="cover" name="cover"
            accept="image/png,image/jpeg"
            class="form-control @error('cover') is-invalid @enderror">

        @error('cover')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($game->exists && $game->cover_url)
            <img src="{{ $game->cover_url }}"
                alt="Cover {{ $game->nama_game }}"
                class="img-thumbnail mt-2"
                style="max-height:
                 120px;">
        @endif
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="4"
                class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $game->deskripsi) }}</textarea>

        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
