<x-main-layout>
    <h1>Detil Produk</h1>

    <div class="card shadow">
        <div class="card-body">
            <p>
                Nama Produk : <strong>{{ $produk->nama_produk }}</strong>
            </p>

            <p>
                Harga : Rp {{ number_format($produk->harga, 0, ',', '.') }}
            </p>

            <p>
                Stok : {{ $produk->stok }}
            </p>

            <p>
                Deskripsi : {{ $produk->deskripsi }}
            </p>

            <p>
                <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-warning">
                    <i class="bi bi-pencil-square"></i>
                    Edit Produk
                </a>
                <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary">
                    Kembali
                </a>
            </p>
        </div>
    </div>
</x-main-layout>
