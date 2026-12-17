<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    // Menampilkan daftar promo dan pencarian
    public function index(Request $request)
    {
        $search = $request->search;

        $promos = Promo::when($search, function ($query) use ($search) {
            $query->where('kode_promo', 'like', "%{$search}%")
                  ->orWhere('nama_promo', 'like', "%{$search}%");
        })->latest()->get();

        return view('promos.index', compact('promos', 'search'));
    }

    // Menampilkan form tambah promo
    public function create()
    {
        return view('promos.create');
    }

    // Menyimpan promo baru
    public function store(Request $request)
    {
        $request->validate([
            'kode_promo' => 'required|unique:promos,kode_promo',
            'nama_promo' => 'required',
            'potongan_harga' => 'required|numeric|min:0',
            'status' => 'required',
        ]);

        Promo::create($request->all());

        return redirect()->route('promos.index')
            ->with('success', 'Promo berhasil ditambahkan!');
    }

    // Menampilkan form edit promo
    public function edit(Promo $promo)
    {
        return view('promos.edit', compact('promo'));
    }

    // Memperbarui data promo
    public function update(Request $request, Promo $promo)
    {
        $request->validate([
            'kode_promo' => 'required|unique:promos,kode_promo,' . $promo->id,
            'nama_promo' => 'required',
            'potongan_harga' => 'required|numeric|min:0',
            'status' => 'required',
        ]);

        $promo->update($request->all());

        return redirect()->route('promos.index')
            ->with('success', 'Promo berhasil diperbarui!');
    }

    // Menghapus promo
    public function destroy(Promo $promo)
   {
    $promo->delete();

    return redirect()->route('promos.index')
        ->with('success', 'Promo berhasil dihapus!');
   }
}
