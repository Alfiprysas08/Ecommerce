<x-app-layout :title="'Detail Order'">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Order {{ $order->order_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-2 grid gap-4">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                <div class="flex flex-col gap-2 mb-6">
                    <div class="text-sm text-gray-500">Order Number</div>
                    <div class="text-lg font-semibold text-gray-900">{{ $order->order_number }}</div>
                    <div class="text-sm text-gray-600">
                        Customer: {{ $order->user->name }} |
                        Status: {{ ucfirst($order->status) }} |
                        Tanggal: {{ $order->created_at->format('d M Y H:i') }}
                    </div>
                    <div class="text-sm text-gray-600">
                        Alamat: {{ $order->shipping_address }}
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-[640px] w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($order->items as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $item->product->name ?? 'Produk tidak ditemukan' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $item->quantity }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">Rp{{ number_format($item->quantity * $item->price, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">Tidak ada item pada order ini</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right font-semibold text-gray-900">Total</td>
                                <td class="px-6 py-4 font-semibold text-gray-900">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="mt-6">
                    <a href="{{ route('orders.index') }}" class="text-blue-500 hover:underline">Kembali ke daftar order</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
