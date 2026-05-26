<div class="row">
    <div class="col-md-6">
        <a href="{{ route('produk.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i>
            Tambah Produk
        </a>
    </div>

    <form class="col input-group" method="get" action="?">
        <input type="text" name="search" class="form-control" placeholder="Cari nama produk..."
            value="{{ request()->search }}">

        <button type="submit" class="btn btn-outline-secondary">
            <i class="bi bi-search"></i>
        </button>
    </form>
</div>
