@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">

    <h1 class="text-2xl font-bold mb-6">Tambah Promo</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow rounded-lg p-6">

        <form action="{{ route('promos.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Kode Promo
                </label>
                <input type="text"
                       name="kode_promo"
                       value="{{ old('kode_promo') }}"
                       placeholder="Contoh: DISKON10"
                       class="w-full border rounded px-3 py-2"
                       required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Nama Promo
                </label>
                <input type="text"
                       name="nama_promo"
                       value="{{ old('nama_promo') }}"
                       placeholder="Masukkan nama promo"
                       class="w-full border rounded px-3 py-2"
                       required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Potongan Harga (Rp)
                </label>
                <input type="number"
                       name="potongan_harga"
                       value="{{ old('potongan_harga') }}"
                       placeholder="Contoh: 10000"
                       min="0"
                       class="w-full border rounded px-3 py-2"
                       required>
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-2">
                    Status
                </label>
                <select name="status"
                        class="w-full border rounded px-3 py-2"
                        required>
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded">
                    Simpan Promo
                </button>

                <a href="{{ route('promos.index') }}"
                   class="bg-gray-500 text-white px-5 py-2 rounded">
                    Kembali
                </a>
            </div>

        </form>
    </div>

</div>
@endsection
