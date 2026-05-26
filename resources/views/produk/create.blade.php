<x-main-layout>
    <h1>Tambah Produk</h1>

    <div class="card shadow">
        <form class="card-body" method="POST" action="{{ route('produk.store') }}">
            @include('produk.partials._form')
        </form>
    </div>
</x-main-layout>
