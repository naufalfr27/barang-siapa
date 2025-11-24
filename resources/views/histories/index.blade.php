<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Riwayat Transaksi</h1>

            <div class="space-y-6">
                @forelse($transactions as $transaction)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                        
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Invoice</p>
                                <p class="text-lg font-bold text-gray-900 font-mono">{{ $transaction->invoice_number }}</p>
                                <p class="text-xs text-gray-400">{{ $transaction->created_at->format('d M Y H:i') }}</p>
                            </div>
                            
                            <div class="text-right">
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide
                                    {{ $transaction->payment_status == 'settlement' ? 'bg-green-100 text-green-800' : 
                                      ($transaction->payment_status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ $transaction->payment_status }}
                                </span>
                                <p class="text-xl font-bold text-indigo-600 mt-1">
                                    Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <div class="px-6 py-4">
                            <h3 class="text-sm font-medium text-gray-500 mb-3">Barang yang dibeli:</h3>
                            <div class="space-y-3">
                                @foreach($transaction->transactionDetails as $detail)
                                    <div class="flex items-center gap-4">
                                        @if($detail->product && $detail->product->productImages->isNotEmpty())
                                            <img src="{{ asset('storage/' . $detail->product->productImages->first()->image_url) }}" 
                                                 class="w-12 h-12 object-cover rounded border border-gray-200">
                                        @else
                                            <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center text-xs text-gray-400">No Img</div>
                                        @endif
                                        
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $detail->product->name ?? 'Produk telah dihapus' }}</p>
                                            <p class="text-sm text-gray-500">Rp {{ number_format($detail->price, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        @if($transaction->transaction_hash)
                            <div class="bg-gray-900 px-6 py-3 border-t border-gray-200">
                                <p class="text-xs text-gray-400 mb-1 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    Blockchain Digital Signature (SHA-256)
                                </p>
                                <p class="text-[10px] md:text-xs font-mono text-green-400 break-all">
                                    {{ $transaction->transaction_hash }}
                                </p>
                            </div>
                        @endif

                    </div>
                @empty
                    <div class="text-center py-12">
                        <p class="text-gray-500">Belum ada riwayat transaksi.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>