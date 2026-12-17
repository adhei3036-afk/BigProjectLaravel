@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-100 px-4 py-8 md:px-8">

    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-blue-900">
                Manajemen Promo
            </h1>
            <p class="text-gray-500 mt-2">
                Kelola kode promo dan potongan harga dengan mudah.
            </p>
        </div>

        <!-- Pesan Berhasil -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-700 p-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel Promo -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

            <div class="p-6 border-b flex flex-col md:flex-row justify-between gap-4">

                <div>
                    <h2 class="text-xl font-bold text-gray-800">
                        Daftar Promo
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Informasi seluruh promo yang tersedia.
                    </p>
                </div>

                <a href="{{ route('promos.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl font-semibold text-center">
                    + Tambah Promo
                </a>

            </div>

            <!-- Pencarian -->
            <div class="p-6">
                <form action="{{ route('promos.index') }}" method="GET"
                      class="flex flex-col sm:flex-row gap-3">

                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari kode atau nama promo..."
                           class="border border-gray-300 rounded-xl px-4 py-3 w-full focus:ring-2 focus:ring-blue-400 outline-none">

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">
                        Cari
                    </button>

                    <a href="{{ route('promos.index') }}"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-xl text-center">
                        Reset
                    </a>

                </form>
            </div>

            <!-- Isi Tabel -->
            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-blue-50 text-blue-900">
                        <tr>
                            <th class="p-4">No</th>
                            <th class="p-4">Kode Promo</th>
                            <th class="p-4">Nama Promo</th>
                            <th class="p-4">Potongan Harga</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($promos as $promo)

                            <tr class="hover:bg-slate-50">

                                <td class="p-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="p-4">
                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-lg font-bold">
                                        {{ $promo->kode_promo }}
                                    </span>
                                </td>

                                <td class="p-4 font-medium text-gray-800">
                                    {{ $promo->nama_promo }}
                                </td>

                                <td class="p-4">
                                    <span class="bg-red-100 text-red-600 px-3 py-1 rounded-lg font-bold">
                                        {{ rtrim(rtrim(number_format($promo->potongan_harga, 2, ',', '.'), '0'), ',') }}%
                                    </span>
                                </td>

                                <td class="p-4 text-center">
                                    @if($promo->status == 'Aktif')
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full font-semibold">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="bg-gray-200 text-gray-600 px-3 py-1 rounded-full font-semibold">
                                            {{ $promo->status }}
                                        </span>
                                    @endif
                                </td>

                                <td class="p-4">
                                    <div class="flex justify-center gap-2">

                                        <a href="{{ route('promos.edit', $promo->id) }}"
                                           class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-2 rounded-lg">
                                            Edit
                                        </a>

                                        <form action="{{ route('promos.destroy', $promo->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    onclick="return confirm('Yakin ingin menghapus promo ini?')"
                                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="p-10 text-center text-gray-500">
                                    Belum ada data promo.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
</div>
@endsection
