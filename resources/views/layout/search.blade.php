<style>
    .navbar-search-wrapper {
        position: relative;
        width: 500px;
        max-width: calc(100% - 60px);
        margin: 10px 30px 30px;
    }

    .navbar-search-input {
        width: 100%;
        background-color: #ebebeb;
        border: none;
        border-radius: 50px;
        padding: 15px;
        font-size: 16px;
    }

    .navbar-search-btn {
        color: #0b2f6b;
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: none;
    }

</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<div class="navbar-search-wrapper flex-grow-1">
    <input type="text" class="navbar-search-input" placeholder="Cari game..." id="main-search">
    <button class="navbar-search-btn" aria-label="Search">
        <i class="bi bi-search"></i>
    </button>
</div>