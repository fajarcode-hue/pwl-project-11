@extends('layout.master')

@section('title', 'Tambah Transaksi')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6">
            Tambah Transaksi Baru
        </h2>

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/transaksi') }}" method="POST">
            @csrf

            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Keterangan Transaksi
                    </label>
                    <input
                        type="text"
                        name="keterangan"
                        value="{{ old('keterangan') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm border p-2.5
                               focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Contoh: Beli Nasi Goreng"
                    >
                </div>

                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nominal (Rp)
                        </label>
                        <input
                            type="number"
                            name="nominal"
                            value="{{ old('nominal') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm border p-2.5
                                   focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="0"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal
                        </label>
                        <input
                            type="date"
                            name="tanggal"
                            value="{{ old('tanggal') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm border p-2.5
                                   focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Kategori
                    </label>

                    <select
                        name="kategori_id"
                        required
                        class="w-full rounded-lg border-gray-300 shadow-sm border p-2.5 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Pilih Kategori</option>

                        @foreach($kategoris as $kategori)
                            <option
                                value="{{ $kategori->id }}"
                                {{ old('kategori_id', $transaksi->kategori_id ?? '') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="pt-4">
                    <button
                        type="submit"
                        class="w-full bg-indigo-600 text-white font-bold py-3 px-4 rounded-lg
                               hover:bg-indigo-700 transition duration-200"
                    >
                        Simpan Transaksi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
