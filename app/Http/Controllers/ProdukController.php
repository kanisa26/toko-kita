<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->seacrh;

        $produks = Produk::when($search, function ($query, $search) {
            $query->where('nama_produk', 'like', '%' . $search . '%');
        })
            ->orderBy('id', 'desc')->paginate()->withQueryString();

        return view('produk.index', compact('produks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produk = new Produk();

        return view('produk.create', compact('produk'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'nama_produk' => 'required|string|max:100|unique:produks',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'deskripsi' => 'nullable|string|max:150'
        ]);

        Produk::create($validate);

        return to_route('produk.index')
        ->with('success', 'Data Produk telah berhasil ditambahkan!.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Produk $produk)
    {
        return view('produk.show', compact('produk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk)
    {
        return view('produk.edit', compact('produk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk)
    {
        $validate = $request->validate([
            'nama_produk' => 'required|string|max:100|unique:produks,nama_produk,' . $produk->id,
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'deskripsi' => 'nullable|string|max:150'
        ]);

        $produk->update($validate);

        return to_route('produk.index')
        ->with('success', 'Data Produk telah berhasil diupdate!.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        $produk->delete();

        return to_route('produk.index')
        ->with('success', 'Data Produk telah berhasil dihapus!.');
    }
}
