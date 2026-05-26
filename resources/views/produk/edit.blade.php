<x-main-layout>
    <h1>Edit Produk</h1>

    <div class="card shadow">
        <form class="card-body" method="POST" action="{{ route('produk.update', $produk->id) }}">
            @method('PUT')
            @include('produk.partials._form', ['update' => true])
        </form>
    </div>
</x-main-layout>
