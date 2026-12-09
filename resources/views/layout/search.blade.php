<style>
    .search-container {
        background: white;
        padding: 20px;
        border-radius: 20px;
        width: 100%;
        margin-left: 10px;
    }

    .search-container .form-control {
        width: 300px;
        padding: 8px;
        border-radius: 8px;
    }

    .btn-cari {
        background: linear-gradient(to right, #071a3d 0%, #0b2f6b 55%, #1264c8 100%);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 14px;
    }
</style>

<div class="search-container">

    <form action="{{ route('user.beranda') }}"
          method="GET"
          class="d-flex gap-2">

        <input type="text"
               name="q"
               value="{{ request('q') }}"
               class="form-control"
               placeholder="Cari game...">

        <button type="submit" class="btn btn-cari">
            <i class="bi bi-search"></i>
        </button>

    </form>

</div>
