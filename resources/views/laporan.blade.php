@extends('layout.master')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">
        Laporan Keuangan <span class="text-indigo-600">VIP</span>
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-gray-700 font-semibold mb-4 text-sm uppercase">Komposisi Arus Kas</h3>
            <div class="relative h-64 w-full">
                <canvas id="arusKas"
                    data-pemasukan="{{ $pemasukan ?? 0 }}"
                    data-pengeluaran="{{ $pengeluaran ?? 0 }}"
                    data-tabungan="{{ $tabungan ?? 0 }}">
                </canvas>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-gray-700 font-semibold mb-4 text-sm uppercase">Tren Pengeluaran Mingguan</h3>
            <div class="relative h-64 w-full">
                <canvas id="pengeluaran"
                    data-mingguan="{{ json_encode($mingguan ?? [0,0,0,0]) }}">
                </canvas>
            </div>
        </div>
    </div>

    <div class="bg-indigo-600 text-white p-5 rounded-lg mt-6 shadow-md">
        <strong>Insight Finansial AI:</strong> Pengeluaran terbesar bulan ini ada pada kategori Makanan & Minuman.
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        const canvasArusKas = document.getElementById('arusKas');
        const dataPemasukan = Number(canvasArusKas.dataset.pemasukan);
        const dataPengeluaran = Number(canvasArusKas.dataset.pengeluaran);
        const dataTabungan = Number(canvasArusKas.dataset.tabungan);

        new Chart(canvasArusKas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Pemasukan', 'Pengeluaran', 'Tabungan'],
                datasets: [{
                    data: [dataPemasukan, dataPengeluaran, dataTabungan],
                    backgroundColor: ['#22c55e', '#ef4444', '#3b82f6'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });

        const canvasPengeluaran = document.getElementById('pengeluaran');
        const dataMingguan = JSON.parse(canvasPengeluaran.dataset.mingguan);

        new Chart(canvasPengeluaran.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
                datasets: [{
                    label: 'Total (Rp)',
                    data: dataMingguan,
                    backgroundColor: '#6366f1',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, grid: { display: false } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endsection