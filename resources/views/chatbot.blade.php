@extends('layouts.app')

@section('content')
    <div class="bg-emerald-50/30 min-h-[calc(100vh-80px)] py-12 px-4 flex flex-col items-center justify-center">
        
        <div class="text-center mb-8 animate-fade-in-up">
            <div class="w-20 h-20 bg-primary rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg shadow-emerald-200">
                <i class="fa-regular fa-comments text-4xl text-white"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Chatbot Informasi</h1>
            <p class="text-gray-500">Tanyakan apa saja tentang Kelurahan Kupang Kota</p>
        </div>

        <div class="bg-white w-full max-w-4xl rounded-3xl shadow-xl border border-gray-100 overflow-hidden mb-12 animate-fade-in-up">
            
            <div id="full-chat-history" class="p-8 h-[400px] overflow-y-auto bg-white space-y-6 scroll-smooth">
                <div class="flex gap-4 items-start">
                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-robot text-gray-500"></i>
                    </div>
                    <div class="space-y-1 max-w-[80%]">
                        <div class="bg-gray-100 p-5 rounded-2xl rounded-tl-none text-gray-700 text-sm leading-relaxed">
                            Halo! Selamat datang di Chatbot Kelurahan Kupang Kota. Saya siap membantu Anda mencari informasi tentang kelurahan kami. Anda bisa menanyakan tentang jumlah RT, jumlah warga, fasilitas, UMKM, dan informasi lainnya.
                        </div>
                        <span class="text-[10px] text-gray-400 pl-2">Baru saja</span>
                    </div>
                </div>
            </div>

            <div class="px-8 pb-2">
                <p class="text-xs text-gray-400 mb-3">Pertanyaan Cepat:</p>
                <div class="flex flex-wrap gap-2" id="quick-questions">
                    <button onclick="sendQuick('Berapa jumlah RT?')" class="px-4 py-2 bg-emerald-50 text-emerald-700 rounded-full text-xs font-semibold hover:bg-emerald-100 transition border border-emerald-100">
                        Berapa jumlah RT?
                    </button>
                    <button onclick="sendQuick('Berapa jumlah penduduk?')" class="px-4 py-2 bg-emerald-50 text-emerald-700 rounded-full text-xs font-semibold hover:bg-emerald-100 transition border border-emerald-100">
                        Berapa jumlah penduduk?
                    </button>
                    <button onclick="sendQuick('Apa saja fasilitas kesehatan?')" class="px-4 py-2 bg-emerald-50 text-emerald-700 rounded-full text-xs font-semibold hover:bg-emerald-100 transition border border-emerald-100">
                        Apa saja fasilitas kesehatan?
                    </button>
                    <button onclick="sendQuick('Berapa jumlah UMKM?')" class="px-4 py-2 bg-emerald-50 text-emerald-700 rounded-full text-xs font-semibold hover:bg-emerald-100 transition border border-emerald-100">
                        Berapa jumlah UMKM?
                    </button>
                    <button onclick="sendQuick('Jam pelayanan kelurahan?')" class="px-4 py-2 bg-emerald-50 text-emerald-700 rounded-full text-xs font-semibold hover:bg-emerald-100 transition border border-emerald-100">
                        Jam pelayanan kelurahan?
                    </button>
                </div>
            </div>

            <div class="p-6 border-t border-gray-100 bg-gray-50/50">
                <div class="relative flex items-center">
                    <input type="text" id="full-chat-input" placeholder="Ketik pertanyaan Anda di sini..." 
                        class="w-full py-4 pl-6 pr-16 bg-white border border-gray-200 rounded-2xl shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition text-sm">
                    
                    <button onclick="sendFullMessage()" class="absolute right-2 bg-primary hover:bg-emerald-600 text-white w-12 h-12 rounded-xl flex items-center justify-center transition shadow-md group">
                        <i class="fa-solid fa-paper-plane text-lg group-hover:-translate-y-0.5 group-hover:translate-x-0.5 transition-transform"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl w-full">
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4 hover:shadow-md transition">
                <div class="w-12 h-12 bg-emerald-50 text-primary rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-regular fa-clock"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-sm">Respon Cepat</h4>
                    <p class="text-xs text-gray-500">24/7 Online</p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4 hover:shadow-md transition">
                <div class="w-12 h-12 bg-emerald-50 text-primary rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-circle-info"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-sm">Informasi Akurat</h4>
                    <p class="text-xs text-gray-500">Data Terkini</p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4 hover:shadow-md transition">
                <div class="w-12 h-12 bg-orange-50 text-orange-500 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-sm">Mudah Digunakan</h4>
                    <p class="text-xs text-gray-500">User Friendly</p>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
<script>
    // Logic khusus untuk Halaman Chatbot Full
    const historyDiv = document.getElementById('full-chat-history');
    const inputField = document.getElementById('full-chat-input');

    // Fungsi Kirim Pesan Cepat (Klik Chip)
    function sendQuick(message) {
        inputField.value = message;
        sendFullMessage();
    }

    // Fungsi Kirim Pesan Utama
    async function sendFullMessage() {
        const message = inputField.value.trim();
        if (!message) return;

        // 1. Tampilkan Pesan User (Kanan)
        const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        historyDiv.innerHTML += `
            <div class="flex gap-4 items-start justify-end animate-fade-in">
                <div class="space-y-1 max-w-[80%] text-right">
                    <div class="bg-primary text-white p-5 rounded-2xl rounded-tr-none text-sm leading-relaxed shadow-md">
                        ${message}
                    </div>
                    <span class="text-[10px] text-gray-400 pr-2">${time}</span>
                </div>
                <div class="w-10 h-10 bg-primary/20 text-primary rounded-full flex items-center justify-center shrink-0">
                    <i class="fa-regular fa-user"></i>
                </div>
            </div>
        `;
        
        inputField.value = '';
        historyDiv.scrollTop = historyDiv.scrollHeight;

        // 2. Loading State (Bot Ngetik)
        const loadingId = 'loading-' + Date.now();
        historyDiv.innerHTML += `
            <div id="${loadingId}" class="flex gap-4 items-start animate-fade-in">
                <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-robot text-gray-500"></i>
                </div>
                <div class="bg-gray-100 p-4 rounded-2xl rounded-tl-none text-gray-500 text-xs italic">
                    Sedang mengetik...
                </div>
            </div>
        `;
        historyDiv.scrollTop = historyDiv.scrollHeight;

        // 3. Fetch ke Backend
        try {
            const response = await fetch("{{ route('chat.send') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ message: message })
            });
            
            const data = await response.json();
            
            // Hapus Loading
            document.getElementById(loadingId).remove();

            // 4. Tampilkan Balasan Bot (Kiri)
            const botTime = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            historyDiv.innerHTML += `
                <div class="flex gap-4 items-start animate-fade-in">
                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-robot text-gray-500"></i>
                    </div>
                    <div class="space-y-1 max-w-[80%]">
                        <div class="bg-gray-100 p-5 rounded-2xl rounded-tl-none text-gray-700 text-sm leading-relaxed border border-gray-200">
                            ${data.reply}
                        </div>
                        <span class="text-[10px] text-gray-400 pl-2">${botTime}</span>
                    </div>
                </div>
            `;

        } catch (error) {
            document.getElementById(loadingId).remove();
            console.error(error);
            // Error Message
            historyDiv.innerHTML += `
                <div class="flex gap-4 items-start">
                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-triangle-exclamation text-red-500"></i>
                    </div>
                    <div class="bg-red-50 p-4 rounded-2xl rounded-tl-none text-red-600 text-sm border border-red-100">
                        Maaf, terjadi kesalahan koneksi. Silakan coba lagi.
                    </div>
                </div>
            `;
        }

        historyDiv.scrollTop = historyDiv.scrollHeight;
    }

    // Enter Key
    inputField.addEventListener("keypress", function(e) {
        if (e.key === "Enter") sendFullMessage();
    });
</script>
@endpush