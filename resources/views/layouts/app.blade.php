<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelurahan Kupang Kota - Lingkungan 1</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: {
                        primary: '#10b981', /* Emerald 500 */
                        secondary: '#047857', /* Emerald 700 */
                        dark: '#111827',     /* Navy Dark */
                    }
                }
            }
        }
    </script>
    
    <style>
        .chat-visible { display: flex; animation: slideUp 0.3s ease-out; }
        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        /* Active Link Indicator Desktop */
        .nav-link.active { color: #10b981; font-weight: 700; }
        /* Active Link Indicator Mobile */
        .mobile-link.active { background-color: #ecfdf5; color: #10b981; border-left: 4px solid #10b981; }
    </style>
</head>
<body class="bg-white text-gray-800 antialiased flex flex-col min-h-screen">

    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center shadow-lg group-hover:bg-secondary transition">
                    <i class="fa-solid fa-landmark text-white"></i>
                </div>
                <div class="leading-tight">
                    <h1 class="font-bold text-base md:text-lg text-gray-800 group-hover:text-primary transition">Kelurahan Kupang Kota</h1>
                    <p class="text-[10px] md:text-xs text-gray-500">Lingkungan 1</p>
                </div>
            </a>
            
            <div class="hidden md:flex items-center space-x-8 text-sm font-medium text-gray-600">
                <a href="{{ route('home') }}" class="nav-link hover:text-primary transition {{ Request::is('/') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('profil') }}" class="nav-link hover:text-primary transition {{ Request::is('profil') ? 'active' : '' }}">Profil</a>
                <a href="{{ route('statistik') }}" class="nav-link hover:text-primary transition {{ Request::is('statistik') ? 'active' : '' }}">Statistik</a>
                <a href="{{ route('peta') }}" class="nav-link hover:text-primary transition {{ Request::is('peta-interaktif') ? 'active' : '' }}">Peta Interaktif</a>
                <a href="{{ route('chatbot.page') }}" class="nav-link hover:text-primary transition {{ Request::is('chatbot') ? 'active' : '' }}">Chatbot</a>
            </div>

            <button onclick="toggleMobileMenu()" class="md:hidden text-gray-600 hover:text-primary focus:outline-none transition p-2">
                <i class="fa-solid fa-bars text-2xl" id="hamburger-icon"></i>
                <i class="fa-solid fa-xmark text-2xl hidden" id="close-icon"></i>
            </button>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 absolute w-full shadow-lg">
            <div class="px-4 pt-2 pb-6 space-y-2">
                <a href="{{ route('home') }}" class="mobile-link block px-4 py-3 rounded-lg text-base font-medium text-gray-600 hover:bg-gray-50 hover:text-primary transition {{ Request::is('/') ? 'active' : '' }}">
                    <i class="fa-solid fa-home w-6 text-center mr-2"></i> Beranda
                </a>
                <a href="{{ route('profil') }}" class="mobile-link block px-4 py-3 rounded-lg text-base font-medium text-gray-600 hover:bg-gray-50 hover:text-primary transition {{ Request::is('profil') ? 'active' : '' }}">
                    <i class="fa-solid fa-id-card w-6 text-center mr-2"></i> Profil
                </a>
                <a href="{{ route('statistik') }}" class="mobile-link block px-4 py-3 rounded-lg text-base font-medium text-gray-600 hover:bg-gray-50 hover:text-primary transition {{ Request::is('statistik') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-pie w-6 text-center mr-2"></i> Statistik
                </a>
                <a href="{{ route('peta') }}" class="mobile-link block px-4 py-3 rounded-lg text-base font-medium text-gray-600 hover:bg-gray-50 hover:text-primary transition {{ Request::is('peta-interaktif') ? 'active' : '' }}">
                    <i class="fa-solid fa-map-location-dot w-6 text-center mr-2"></i> Peta Interaktif
                </a>
                <a href="{{ route('chatbot.page') }}" class="mobile-link block px-4 py-3 rounded-lg text-base font-medium text-gray-600 hover:bg-gray-50 hover:text-primary transition {{ Request::is('chatbot') ? 'active' : '' }}">
                    <i class="fa-regular fa-comments w-6 text-center mr-2"></i> Chatbot
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-dark text-gray-400 py-12 text-sm mt-auto">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-10">
            <div>
                <div class="flex items-center gap-3 text-white mb-4">
                    <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-landmark text-white text-xs"></i>
                    </div>
                    <h4 class="font-bold text-lg">Kelurahan<br>Kupang Kota</h4>
                </div>
                <p class="leading-relaxed mb-4 text-xs">Melayani dengan sepenuh hati untuk masyarakat yang lebih sejahtera.</p>
            </div>

            <div>
                <h4 class="text-white font-bold mb-4 uppercase tracking-wider text-xs">Navigasi</h4>
                <ul class="space-y-2">
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition">Beranda</a></li>
                    <li><a href="{{ route('profil') }}" class="hover:text-primary transition">Profil</a></li>
                    <li><a href="{{ route('statistik') }}" class="hover:text-primary transition">Statistik</a></li>
                    <li><a href="{{ route('peta') }}" class="hover:text-primary transition">Peta Interaktif</a></li>
                    <li><a href="{{ route('chatbot.page') }}" class="hover:text-primary transition">Chatbot</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold mb-4 uppercase tracking-wider text-xs">Kontak</h4>
                <ul class="space-y-3">
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-location-dot mt-1 text-primary"></i>
                        <span>Jl. Kupang Kota, Teluk Betung Utara</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-phone text-primary"></i>
                        <span>(0721) 123456</span>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold mb-4 uppercase tracking-wider text-xs">Jam Pelayanan</h4>
                <ul class="space-y-2">
                    <li class="flex justify-between"><span>Senin - Kamis</span> <span class="text-white">08:00 - 16:00</span></li>
                    <li class="flex justify-between"><span>Jumat</span> <span class="text-white">08:00 - 16:30</span></li>
                    <li class="flex justify-between"><span>Sabtu - Minggu</span> <span class="text-gray-600">Tutup</span></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-800 mt-12 pt-8 text-center text-xs">
            © 2026 Kelurahan Kupang Kota. All rights reserved. Powered by Mahasiswa KKN Unila.
        </div>
    </footer>

    <div class="hidden md:flex fixed bottom-6 right-6 z-50 flex-col items-end">
        <div id="chat-box" class="hidden flex-col w-80 h-96 bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden mb-4">
            <div class="bg-primary p-4 text-white font-semibold flex justify-between items-center shadow-md">
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 bg-green-300 rounded-full animate-pulse"></div>
                    <span>Asisten Virtual</span>
                </div>
                <button onclick="toggleChat()" class="text-white/80 hover:text-white">×</button>
            </div>
            <div id="chat-messages" class="flex-1 p-4 overflow-y-auto bg-gray-50 space-y-3 text-sm">
                <div class="bg-white border border-gray-200 p-3 rounded-xl rounded-tl-none self-start max-w-[85%] shadow-sm text-gray-700">
                    Halo! 👋 Saya siap membantu Anda.
                </div>
            </div>
            <div class="p-3 bg-white border-t flex gap-2">
                <input type="text" id="chat-input" placeholder="Ketik pesan..." class="flex-1 bg-gray-100 border-0 rounded-full px-4 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none text-sm">
                <button onclick="sendMessage()" class="bg-primary text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-emerald-600 transition shadow-md">
                    <i class="fa-solid fa-paper-plane text-xs"></i>
                </button>
            </div>
        </div>
        <button onclick="toggleChat()" class="bg-primary hover:bg-emerald-600 text-white p-4 rounded-full shadow-xl transition-all hover:scale-110 relative group">
            <i class="fa-solid fa-comment-dots text-2xl"></i>
        </button>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // 1. Logic Toggle Menu Mobile
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const hamburger = document.getElementById('hamburger-icon');
            const close = document.getElementById('close-icon');

            if (menu.classList.contains('hidden')) {
                // Buka Menu
                menu.classList.remove('hidden');
                hamburger.classList.add('hidden');
                close.classList.remove('hidden');
            } else {
                // Tutup Menu
                menu.classList.add('hidden');
                hamburger.classList.remove('hidden');
                close.classList.add('hidden');
            }
        }

        // 2. Logic Chatbot Floating
        function toggleChat() {
            const box = document.getElementById('chat-box');
            if (box.classList.contains('hidden')) {
                box.classList.remove('hidden');
                setTimeout(() => box.classList.add('chat-visible'), 10);
            } else {
                box.classList.remove('chat-visible');
                setTimeout(() => box.classList.add('hidden'), 300);
            }
        }

        async function sendMessage() {
            const input = document.getElementById('chat-input');
            const message = input.value.trim();
            const chatDiv = document.getElementById('chat-messages');
            if (!message) return;

            chatDiv.innerHTML += `<div class="flex justify-end animate-fade-in"><div class="bg-emerald-600 text-white p-3 rounded-xl rounded-tr-none max-w-[85%] shadow-sm text-sm mb-2">${message}</div></div>`;
            input.value = '';
            chatDiv.scrollTop = chatDiv.scrollHeight;

            const loadingId = 'loading-' + Date.now();
            chatDiv.innerHTML += `<div id="${loadingId}" class="flex justify-start animate-pulse"><div class="bg-gray-200 text-gray-500 p-3 rounded-xl rounded-tl-none text-xs mb-2">Mengetik...</div></div>`;
            chatDiv.scrollTop = chatDiv.scrollHeight;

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
                document.getElementById(loadingId).remove();
                
                chatDiv.innerHTML += `<div class="flex justify-start animate-fade-in"><div class="bg-white border border-gray-200 p-3 rounded-xl rounded-tl-none max-w-[85%] shadow-sm text-sm text-gray-700 mb-2"><span class="font-bold text-emerald-600 block text-xs mb-1">Asisten:</span>${data.reply}</div></div>`;
            } catch (error) {
                document.getElementById(loadingId).remove();
            }
            chatDiv.scrollTop = chatDiv.scrollHeight;
        }
        
        const chatInput = document.getElementById("chat-input");
        if(chatInput) {
            chatInput.addEventListener("keypress", function(e) { if (e.key === "Enter") sendMessage(); });
        }
    </script>
    @stack('scripts')
</body>
</html>