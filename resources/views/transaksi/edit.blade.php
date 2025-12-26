@extends('layout.master')

@section('title', 'Edit Transaksi')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6">
            Edit Transaksi
        </h2>

        {{-- Error --}}
        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM UPDATE --}}
        <form action="{{ url('/transaksi/'.$transaksi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                {{-- Keterangan --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Keterangan Transaksi
                    </label>
                    <input
                        type="text"
                        name="keterangan"
                        value="{{ old('keterangan', $transaksi->keterangan) }}"
                        required
                        class="w-full rounded-lg border-gray-300 shadow-sm border p-2.5
                               focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                {{-- Nominal & Tanggal --}}
                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nominal (Rp)
                        </label>
                        <input
                            type="number"
                            name="nominal"
                            value="{{ old('nominal', $transaksi->nominal) }}"
                            required
                            class="w-full rounded-lg border-gray-300 shadow-sm border p-2.5
                                   focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal
                        </label>
                        <input
                            type="date"
                            name="tanggal"
                            value="{{ old('tanggal', $transaksi->tanggal) }}"
                            required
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
                        <option value="">-- Pilih Kategori --</option>

                        @foreach($kategoris as $kategori)
                            <option
                                value="{{ $kategori->id }}"
                                {{ old('kategori_id', $transaksi->kategori_id ?? '') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- BUTTON --}}
                <div class="flex justify-between pt-6">
                    <a href="{{ url('/') }}"
                       class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                        Batal
                    </a>

                    <div class="space-x-2">
                        <button
                            type="button"
                            onclick="openModal()"
                            class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
                            Hapus
                        </button>

                        <button
                            type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- MODAL KONFIRMASI HAPUS --}}
<div id="deleteModal"
     class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Konfirmasi Hapus
        </h3>
        <p class="text-sm text-gray-600 mb-6">
            Yakin ingin menghapus transaksi ini?  
            Tindakan ini <strong>tidak dapat dibatalkan</strong>.
        </p>

        <div class="flex justify-end space-x-3">
            <button
                onclick="closeModal()"
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                Batal
            </button>

            <form action="{{ url('/transaksi/'.$transaksi->id) }}" method="POST">
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>

{{-- SCRIPT MODAL --}}
<script>
    function openModal() {
        document.getElementById('deleteModal').classList.remove('hidden');
        document.getElementById('deleteModal').classList.add('flex');
    }

    function closeModal() {
        document.getElementById('deleteModal').classList.add('hidden');
        document.getElementById('deleteModal').classList.remove('flex');
    }
</script>
@endsection
