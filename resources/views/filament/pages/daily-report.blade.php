<x-filament-panels::page>

    <div class="space-y-6">

        {{-- Filter --}}
        <div class="p-4 bg-white shadow rounded-xl">
            {{ $this->form }}
        </div>

        {{-- Summary --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div class="p-4 bg-white shadow rounded-xl">
                <div class="text-gray-500 text-sm">Total Omzet</div>
                <div class="text-2xl font-bold">
                    Rp {{ number_format($stats['total_amount'], 0, ',', '.') }}
                </div>
            </div>

            <div class="p-4 bg-white shadow rounded-xl">
                <div class="text-gray-500 text-sm">Total Transaksi</div>
                <div class="text-2xl font-bold">
                    {{ $stats['total_transactions'] }}
                </div>
            </div>

            <div class="p-4 bg-white shadow rounded-xl">
                <div class="text-gray-500 text-sm">Total Item Terjual</div>
                <div class="text-2xl font-bold">
                    {{ $stats['total_items'] }}
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="p-4 bg-white shadow rounded-xl">
            <h2 class="font-bold text-lg mb-3">Detail Transaksi</h2>

            <table class="w-full table-auto border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-2 border">Waktu</th>
                        <th class="p-2 border">Produk</th>
                        <th class="p-2 border">Total</th>
                        <th class="p-2 border">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transactions as $trx)
                        <tr>
                            <td class="p-2 border">
                                {{ \Carbon\Carbon::parse($trx->transaction_date)->format('d M Y H:i') }}
                            </td>

                            <td class="p-2 border">
                                @foreach ($trx->items as $item)
                                    <div>
                                        {{ $item->product->product_name }} (x{{ $item->quantity }})
                                    </div>
                                @endforeach
                            </td>

                            <td class="p-2 border">
                                Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                            </td>

                            <td class="p-2 border">
                                <span class="px-2 py-1 rounded text-white
                                    @if ($trx->status === 'completed') bg-green-600
                                    @elseif ($trx->status === 'pending') bg-yellow-500
                                    @else bg-red-600
                                    @endif
                                ">
                                    {{ ucfirst($trx->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-4 text-center text-gray-500">
                                Tidak ada transaksi pada tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</x-filament-panels::page>
