<x-app-layout :title="'Dashboard'">

    {{-- Header halaman dashboard --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    {{-- Container utama dashboard --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-2 grid gap-4">

            {{-- ===================== --}}
            {{-- Card Ringkasan Dashboard --}}
            {{-- ===================== --}}
            <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 lg:gap-4 gap-2">

                {{-- Menampilkan setiap data statistik --}}
                @foreach($data as $index => $item)
                    <div class="w-full">
                        <div class="overflow-hidden shadow-sm rounded-lg p-2 lg:p-6"
                             style="background-color: {{ $item['color'] }};">

                            <div class="flex justify-between items-center">

                                {{-- Nilai statistik --}}
                                <p class="mt-2 text-3xl font-bold text-white">
                                    {{ $item['value'] }}
                                </p>

                                {{-- Icon statistik --}}
                                <span class="material-symbols-rounded text-white text-[48px]">
                                    {{ $item['icon'] }}
                                </span>
                            </div>

                            <hr class="my-2">

                            {{-- Label statistik --}}
                            <h3 class="text-lg font-medium text-white">
                                {{ $item['label'] }}
                            </h3>

                        </div>
                    </div>
                @endforeach

            </div>

            {{-- ===================== --}}
            {{-- Grafik Penjualan --}}
            {{-- ===================== --}}
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">

                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Penjualan 7 Hari
                </h3>

                {{-- Area Chart.js --}}
                <div class="relative h-80">
                    <canvas id="salesChart"></canvas>
                </div>

            </div>

            {{-- ===================== --}}
            {{-- Tabel Order Terbaru --}}
            {{-- ===================== --}}
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">

                {{-- Header tabel --}}
                <div class="flex justify-between items-center mb-4">

                    <h3 class="text-lg font-semibold text-gray-800">
                        Order Terbaru
                    </h3>

                    {{-- Link menuju halaman seluruh order --}}
                    <a href="{{ route('orders.index') }}"
                       class="text-sm text-blue-500 hover:underline">
                        Lihat Semua
                    </a>

                </div>

                {{-- Tabel daftar order terbaru --}}
                <div class="overflow-x-auto">

                    <table class="min-w-[640px] w-full divide-y divide-gray-200">

                        {{-- Header tabel --}}
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Order Number
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Nama Customer
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Total Harga
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Status
                                </th>
                            </tr>
                        </thead>

                        {{-- Isi tabel --}}
                        <tbody class="bg-white divide-y divide-gray-200">

                            {{-- Menampilkan daftar order --}}
                            @forelse($latestOrders as $order)

                                <tr>

                                    {{-- Nomor order --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $order->order_number }}
                                    </td>

                                    {{-- Nama customer --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $order->user->name }}
                                    </td>

                                    {{-- Total pembayaran --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                    </td>

                                    {{-- Status order --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ ucfirst($order->status) }}
                                    </td>

                                </tr>

                            @empty

                                {{-- Ditampilkan jika belum ada order --}}
                                <tr>
                                    <td colspan="4"
                                        class="px-6 py-4 whitespace-nowrap text-center">
                                        Tidak ada order terbaru
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>

    {{-- Memanggil library Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>

        // ======================================
        // Mengambil data penjualan dari controller
        // ======================================
        const salesData = {
            labels: @json($salesData['labels']),
            orders: @json($salesData['orders']),
            revenue: @json($salesData['revenue'])
        };

        // ======================================
        // Inisialisasi grafik menggunakan Chart.js
        // ======================================
        const ctx = document.getElementById('salesChart').getContext('2d');

        const salesChart = new Chart(ctx, {

            // Jenis grafik
            type: 'line',

            // Data yang akan ditampilkan
            data: {
                labels: salesData.labels,
                datasets: [

                    // Dataset jumlah order
                    {
                        label: 'Jumlah Order',
                        data: salesData.orders,
                        borderColor: 'rgba(255, 159, 64, 1)',
                        backgroundColor: 'rgba(255, 159, 64, 0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 5,
                        pointBackgroundColor: 'rgba(255, 159, 64, 1)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        yAxisID: 'y'
                    },

                    // Dataset total pendapatan
                    {
                        label: 'Total Pendapatan (Ribu Rupiah)',
                        data: salesData.revenue,
                        borderColor: 'rgba(54, 162, 235, 1)',
                        backgroundColor: 'rgba(54, 162, 235, 0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 5,
                        pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        yAxisID: 'y1'
                    }

                ]
            },

            // Pengaturan tampilan grafik
            options: {

                // Grafik responsif terhadap ukuran layar
                responsive: true,
                maintainAspectRatio: false,

                // Menampilkan informasi saat cursor diarahkan ke grafik
                interaction: {
                    mode: 'index',
                    intersect: false,
                },

                // Konfigurasi plugin
                plugins: {

                    // Menampilkan legenda
                    legend: {
                        display: true,
                        position: 'top',
                    },

                    // Judul grafik tidak digunakan
                    title: {
                        display: false,
                    }

                },

                // Pengaturan sumbu grafik
                scales: {

                    // Sumbu kiri untuk jumlah order
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Jumlah Order'
                        }
                    },

                    // Sumbu kanan untuk total pendapatan
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Pendapatan (Ribu Rp)'
                        },

                        // Menghilangkan garis grid agar tidak bertumpuk
                        grid: {
                            drawOnChartArea: false,
                        },
                    },

                }

            }

        });

    </script>

</x-app-layout>