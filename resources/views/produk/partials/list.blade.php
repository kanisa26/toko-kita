<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>#</th>
            <th>Nama Produk</th>
            <th>Harga (Rp)</th>
            <th>Stok</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($produks as $index=> $produk)
        <tr>
            <td>{{ $produks->firstItem() + $index }}</td>
            <td>{{ $produk->nama_produk }}</td>
            <td>{{ number_format($produk->harga, 0, ',', '.') }}</td>
            <td>{{ $produk->stok }}</td>
            <td class="text-end">
                <a href="{{ route('produk.show', $produk->id) }}" class="btn btn-info btn-sm">
                    <i class="bi bi-card-text"></i>
                </a>

                <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square"></i>
                </a>

                <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Yakin hapus produk ini?')">
                    @method('DELETE')
                    @csrf

                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
