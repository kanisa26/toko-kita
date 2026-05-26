<x-main-layout>
    <h1>Daftar Produk</h1>

    <div class="card shadow">
        <div class="card-body">
            @include('produk.partials.toolbar')

            @if (session('success'))
                <div class="alert alert-success mt-3" role="alert">
                    {{ session('success') }}
                </div>
            @endif
        </div>
        <div class="card-body">
            @include('produk.partials.list')
        </div>
        <div class='card-body'>
            {{ $produks->links() }}
        </div>
    </div>
</x-main-layout>
