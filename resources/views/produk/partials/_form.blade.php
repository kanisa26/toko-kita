@csrf
<div class="row">
    <div class="col-md-6">
        <x-input name="nama_produk" :value="$produk->nama_produk">
            Nama Produk
        </x-input>

        <x-input name="harga" :value="$produk->harga" type="number">
            Harga Produk
        </x-input>

        <x-input name="stok" :value="$produk->stok" type="number">
            Stok
        </x-input>
    </div>

    <div class="col">
        <x-input name="deskripsi" :value="$produk->deskripsi" type="textarea">
            Deskripsi Produk
        </x-input>
    </div>
</div>

<button type="submit" class="btn btn-primary">
    <i class="bi bi-database"></i>
    {{ isset($update) ? 'Update' : 'Simpan' }}
</button>

<a href="{{ route('produk.index') }}" class="btn btn-outline-secondary">
    Kembali
</a>
