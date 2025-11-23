<x-app-layout>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>

    <div class="relative min-h-screen bg-gradient-to-b from-[#121212] via-[#0a0a0a] to-black text-white flex items-center justify-center">
        
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-brand-primary/10 rounded-full blur-[100px]"></div>
        </div>

        <div class="relative z-10 w-full max-w-md px-4">
            <div class="bg-[#161616] border border-white/10 rounded-2xl shadow-2xl overflow-hidden p-8 text-center">
                
                <div class="w-20 h-20 mx-auto bg-brand-primary/10 rounded-full flex items-center justify-center mb-6 border border-brand-primary/20">
                    <svg class="w-10 h-10 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>

                <h2 class="text-2xl font-bold text-white mb-2">Konfirmasi Pembayaran</h2>
                <p class="text-gray-400 text-sm mb-8 font-mono bg-white/5 py-1 px-3 rounded-full inline-block border border-white/5">
                    #{{ $transaction->invoice_number }}
                </p>

                <div class="mb-8">
                    <p class="text-gray-400 text-sm mb-1">Total yang harus dibayar</p>
                    <div class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-brand-violet to-brand-magenta">
                        Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                    </div>
                </div>

                <button id="pay-button" class="w-full py-4 px-6 bg-brand-primary hover:bg-brand-violet text-white rounded-xl font-bold text-lg transition-all duration-300 shadow-lg shadow-brand-primary/25 hover:shadow-brand-violet/40 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Bayar Sekarang
                </button>
                
                <p class="mt-6 text-xs text-gray-500">
                    Pembayaran aman & terenkripsi oleh Midtrans
                </p>

            </div>
        </div>
    </div>

    <script type="text/javascript">
        var payButton = document.getElementById('pay-button');
        payButton.addEventListener('click', function () {
            
            // PENTING: Gunakan 'payment_token' sesuai database abang
            // Pastikan tidak ada spasi di token
            var token = '{{ $transaction->payment_token }}'; 

            window.snap.pay(token, {
                onSuccess: function(result){
                    alert("Pembayaran Berhasil!");
                    window.location.href = "{{ route('home') }}";
                },
                onPending: function(result){
                    alert("Menunggu Pembayaran!");
                    console.log(result);
                },
                onError: function(result){
                    alert("Pembayaran Gagal!");
                    console.log(result);
                },
                onClose: function(){
                    alert('Anda menutup popup tanpa menyelesaikan pembayaran');
                }
            });
        });
    </script>
</x-app-layout>