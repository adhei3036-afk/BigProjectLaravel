@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">

    <h1 class="text-2xl font-bold mb-6">Edit Promo</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white shadow rounded-lg p-6">

        <form action="{{ route('promos.update', $promo->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Kode Promo
                </label>
                <input type="text"
                       name="kode_promo"
                       value="{{ old('kode_promo', $promo->kode_promo) }}"
                       class="w-full border rounded px-3 py-2"
                       required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Nama Promo
                </label>
                <input type="text"
                       name="nama_promo"
                       value="{{ old('nama_promo', $promo->nama_promo) }}"
                       class="w-full border rounded px-3 py-2"
                       required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Potongan Harga (Rp)
                </label>
                <input type="number"
                       name="potongan_harga"
                       value="{{ old('potongan_harga', $promo->potongan_harga) }}"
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
                    <option value="Aktif"
                        {{ $promo->status == 'Aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="Tidak Aktif"
                        {{ $promo->status == 'Tidak Aktif' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded">
                    Update Promo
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
