@extends('layout.master')

@section('title', 'Dashboard')

@section('content')
@php
use Carbon\Carbon;
@endphp

{{-- Kartu Ringkasan --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">
            Total Saldo
        </h3>
        <p class="mt-2 text-3xl font-bold text-gray-900">
            Rp {{ number_format($saldo, 0, ',', '.') }}
        </p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h3 class="text-sm font-medium text-emerald-500 uppercase tracking-wider">
            Pemasukan
        </h3>
        <p class="mt-2 text-3xl font-bold text-emerald-600">
            + Rp {{ number_format($pemasukan, 0, ',', '.') }}
        </p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h3 class="text-sm font-medium text-rose-500 uppercase tracking-wider">
            Pengeluaran
        </h3>
        <p class="mt-2 text-3xl font-bold text-rose-600">
            - Rp {{ number_format($pengeluaran, 0, ',', '.') }}
        </p>
    </div>
</div>

{{-- Tabel Riwayat Transaksi --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
        <h2 class="text-lg font-semibold text-gray-800">
            Riwayat Transaksi Terakhir
        </h2>
        <a href="{{ url('/transaksi/create') }}"
            class="text-sm text-indigo-600 font-medium hover:underline">
            Tambah Baru
        </a>
    </div>

    <div class="overflow-x-auto">
        <form method="GET" action="{{ url('/') }}" class="px-6 py-4 border-b border-gray-100">
            <div class="flex gap-3">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari keterangan transaksi..."
                    class="w-full rounded-lg border-gray-300 shadow-sm border p-2.5 focus:border-indigo-500 focus:ring-indigo-500">

                <button
                    type="submit"
                    class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Cari
                </button>
            </div>
        </form>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm">
                    <th class="px-6 py-3 font-medium">Tanggal</th>
                    <th class="px-6 py-3 font-medium">Keterangan</th>
                    <th class="px-6 py-3 font-medium">Kategori</th>
                    <th class="px-6 py-3 font-medium text-right">Nominal</th>
                    <th class="px-6 py-3 font-medium text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @foreach($dataTransaksi as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                    </td>

                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                        {{ $item->keterangan }}
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-700">
                        {{ $item->kategori->nama_kategori }}
                    </td>

                    <td class="px-6 py-4 text-sm font-bold text-right {{ $item->jenis == 'pemasukan' ? 'text-emerald-600' : 'text-rose-600' }}">
                        Rp {{ number_format($item->nominal, 0, ',', '.') }}
                    </td>

                    {{-- AKSI --}}
                    <td class="px-6 py-4 text-center space-x-2">
                        <a href="{{ url('/transaksi/'.$item->id.'/edit') }}"
                            class="inline-block px-3 py-1 text-sm bg-yellow-400 text-white rounded hover:bg-yellow-500">
                            Edit
                        </a>

                        <form action="{{ url('/transaksi/'.$item->id) }}"
                            method="POST"
                            class="inline"
                            onsubmit="return confirm('Yakin hapus transaksi ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="px-3 py-1 text-sm bg-red-500 text-white rounded hover:bg-red-600">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $dataTransaksi->withQueryString()->links() }}
            </div>
    </div>
</div>
@endsection