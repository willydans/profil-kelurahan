@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 pt-10 pb-8 text-center border-b border-gray-200">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Peta Interaktif UMKM</h1>
        <p class="text-gray-500 text-sm">Jelajahi dan temukan berbagai UMKM di Kelurahan Kupang Kota Lingkungan 1</p>

        <div class="max-w-4xl mx-auto px-4 mt-8">
            <div class="relative mb-6">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" id="search-input" placeholder="Cari UMKM berdasarkan nama atau deskripsi..." 
                    class="w-full py-3 pl-12 pr-4 bg-white border border-gray-200 rounded-full shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
            </div>

            <div class="flex flex-wrap justify-center gap-3" id="filter-container">
                <button class="filter-btn active px-6 py-2 rounded-full text-sm font-semibold border transition bg-primary text-white border-primary shadow-md" data-category="all">
                    <i class="fa-solid fa-layer-group mr-2"></i>Semua
                </button>
                <button class="filter-btn px-6 py-2 rounded-full text-sm font-semibold border bg-white text-gray-600 border-gray-200 hover:border-primary hover:text-primary transition" data-category="Kuliner">
                    <i class="fa-solid fa-utensils mr-2"></i>Kuliner
                </button>
                <button class="filter-btn px-6 py-2 rounded-full text-sm font-semibold border bg-white text-gray-600 border-gray-200 hover:border-primary hover:text-primary transition" data-category="Fashion">
                    <i class="fa-solid fa-shirt mr-2"></i>Fashion
                </button>
                <button class="filter-btn px-6 py-2 rounded-full text-sm font-semibold border bg-white text-gray-600 border-gray-200 hover:border-primary hover:text-primary transition" data-category="Jasa">
                    <i class="fa-solid fa-wrench mr-2"></i>Jasa
                </button>
                <button class="filter-btn px-6 py-2 rounded-full text-sm font-semibold border bg-white text-gray-600 border-gray-200 hover:border-primary hover:text-primary transition" data-category="Retail">
                    <i class="fa-solid fa-shop mr-2"></i>Retail
                </button>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-8 h-[calc(100vh-300px)] min-h-[600px]">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 h-full">
            
            <div class="lg:col-span-2 bg-white rounded-3xl shadow-lg border border-gray-200 overflow-hidden relative h-[400px] lg:h-full">
                <div id="map" class="w-full h-full z-10"></div>
                
                <div class="absolute top-4 left-4 z-[400] bg-white px-4 py-2 rounded-lg shadow-md border border-gray-100 flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-xs font-bold text-gray-700" id="total-found">Memuat data...</span>
                </div>
            </div>

            <div class="bg-gray-50 rounded-3xl border border-gray-200 overflow-hidden flex flex-col h-full">
                <div class="p-4 bg-white border-b border-gray-200 shadow-sm z-20">
                    <h3 class="font-bold text-gray-800">Daftar UMKM</h3>
                </div>
                
                <div id="umkm-list" class="flex-1 overflow-y-auto p-4 space-y-4 scroll-smooth">
                    </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
<script>
    // 1. DATA UMKM DUMMY (Realistis untuk area Teluk Betung/Kupang Kota)
    const umkmData = [
        {
            id: 1,
            name: "Warung Makan Bu Siti",
            category: "Kuliner",
            desc: "Menyediakan masakan rumahan khas Lampung, pindang patin, dan seruit dengan harga terjangkau.",
            address: "Jl. Kupang Raya No. 45, Kupang Kota",
            phone: "0812-3456-7890",
            lat: -5.4290, 
            lng: 105.2610,
            image: "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&q=80&w=300"
        },
        {
            id: 2,
            name: "Toko Baju Cantik",
            category: "Fashion",
            desc: "Koleksi pakaian wanita terkini, hijab, dan gamis modern dengan kualitas bahan premium.",
            address: "Jl. Ikan Hiu No. 12, Teluk Betung",
            phone: "0813-4567-8901",
            lat: -5.4315,
            lng: 105.2640,
            image: "https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&q=80&w=300"
        },
        {
            id: 3,
            name: "Bengkel Motor Jaya",
            category: "Jasa",
            desc: "Servis rutin, ganti oli, dan perbaikan mesin motor segala merk. Mekanik berpengalaman.",
            address: "Jl. Laksamana Malahayati No. 88",
            phone: "0814-5678-9012",
            lat: -5.4280,
            lng: 105.2665,
            image: "https://images.unsplash.com/photo-1625043484555-47841a7543f0?auto=format&fit=crop&q=80&w=300"
        },
        {
            id: 4,
            name: "Kopi Kenangan Lampung",
            category: "Kuliner",
            desc: "Tempat nongkrong asik dengan aneka kopi robusta Lampung asli dan camilan ringan.",
            address: "Jl. Wortel Monginsidi No. 5",
            phone: "0815-6789-0123",
            lat: -5.4330,
            lng: 105.2605,
            image: "https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&q=80&w=300"
        },
        {
            id: 5,
            name: "Berkah Mart",
            category: "Retail",
            desc: "Toko kelontong modern menyediakan sembako dan kebutuhan sehari-hari lengkap.",
            address: "Jl. Yos Sudarso No. 101",
            phone: "0816-7890-1234",
            lat: -5.4265,
            lng: 105.2635,
            image: "https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&q=80&w=300"
        },
        {
            id: 6,
            name: "Pangkas Rambut Rapih",
            category: "Jasa",
            desc: "Potong rambut pria dewasa dan anak-anak dengan gaya kekinian.",
            address: "Jl. Ikan Bawal No. 3",
            phone: "0817-8901-2345",
            lat: -5.4300,
            lng: 105.2655,
            image: "https://images.unsplash.com/photo-1585747860715-2ba37e788b70?auto=format&fit=crop&q=80&w=300"
        }
    ];

    // 2. INISIALISASI PETA
    var map = L.map('map').setView([-5.4294, 105.2626], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    let markers = [];
    let activeMarkerId = null;

    // 3. FUNGSI RENDER LIST & MARKER
    function renderUMKM(data) {
        const listContainer = document.getElementById('umkm-list');
        const countContainer = document.getElementById('total-found');
        
        // Clear existing content
        listContainer.innerHTML = '';
        markers.forEach(m => map.removeLayer(m));
        markers = [];

        countContainer.innerText = `${data.length} UMKM Ditemukan`;

        if(data.length === 0) {
            listContainer.innerHTML = `<div class="text-center text-gray-400 mt-10"><i class="fa-regular fa-face-frown text-4xl mb-3"></i><p>Tidak ada data ditemukan.</p></div>`;
            return;
        }

        data.forEach(item => {
            // A. Create Marker
            // Warna marker beda per kategori (Opsional, pake default teal dulu)
            var icon = L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-teal.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
            });

            const marker = L.marker([item.lat, item.lng], {icon: icon})
                .bindPopup(`<b>${item.name}</b><br>${item.category}`);
            
            // Event Marker Click -> Scroll List
            marker.on('click', () => {
                highlightCard(item.id);
            });

            marker.addTo(map);
            markers.push(marker);

            // B. Create List Card HTML
            // Set warna badge kategori
            let badgeColor = 'bg-gray-100 text-gray-600';
            if(item.category === 'Kuliner') badgeColor = 'bg-orange-100 text-orange-600';
            if(item.category === 'Fashion') badgeColor = 'bg-pink-100 text-pink-600';
            if(item.category === 'Jasa') badgeColor = 'bg-blue-100 text-blue-600';
            if(item.category === 'Retail') badgeColor = 'bg-purple-100 text-purple-600';

            const cardHtml = `
                <div id="card-${item.id}" class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex gap-4 cursor-pointer hover:shadow-md hover:border-primary transition group" onclick="flyToLocation(${item.lat}, ${item.lng}, ${item.id})">
                    <div class="w-24 h-24 flex-shrink-0 rounded-xl overflow-hidden bg-gray-200">
                        <img src="${item.image}" alt="${item.name}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start mb-1">
                            <h4 class="font-bold text-gray-800 text-lg group-hover:text-primary transition">${item.name}</h4>
                            <span class="text-[10px] font-bold px-2 py-1 rounded-full ${badgeColor}">${item.category}</span>
                        </div>
                        <p class="text-xs text-gray-500 mb-2 line-clamp-2">${item.desc}</p>
                        
                        <div class="space-y-1">
                            <p class="text-xs text-gray-400 flex items-center gap-1">
                                <i class="fa-solid fa-location-dot text-primary"></i> ${item.address}
                            </p>
                            <p class="text-xs text-gray-400 flex items-center gap-1">
                                <i class="fa-solid fa-phone text-primary"></i> ${item.phone}
                            </p>
                        </div>
                    </div>
                </div>
            `;
            listContainer.innerHTML += cardHtml;
        });
    }

    // 4. INTERAKSI: Fly To Location (Dari klik List)
    window.flyToLocation = function(lat, lng, id) {
        map.flyTo([lat, lng], 18, {
            animate: true,
            duration: 1.5
        });
        
        // Buka popup marker terkait
        // Cari marker index yg sesuai (cara kasar tapi work untuk data kecil)
        const index = umkmData.findIndex(x => x.id === id);
        // Note: index di array umkmData mungkin beda dengan array markers kalau di filter.
        // Better search marker by coordinates
        // Tapi untuk simplifikasi:
        markers.forEach(m => {
            const mLat = m.getLatLng().lat;
            const mLng = m.getLatLng().lng;
            if(mLat === lat && mLng === lng) {
                m.openPopup();
            }
        });

        highlightCard(id);
    };

    // 5. INTERAKSI: Highlight Card (Efek Visual)
    function highlightCard(id) {
        // Reset all cards
        document.querySelectorAll('[id^="card-"]').forEach(el => {
            el.classList.remove('ring-2', 'ring-primary', 'bg-emerald-50');
        });

        // Highlight selected
        const card = document.getElementById(`card-${id}`);
        if(card) {
            card.scrollIntoView({ behavior: 'smooth', block: 'center' });
            card.classList.add('ring-2', 'ring-primary', 'bg-emerald-50');
        }
    }

    // 6. FILTERING LOGIC
    let currentCategory = 'all';
    let currentSearch = '';

    function filterData() {
        const filtered = umkmData.filter(item => {
            const matchCat = currentCategory === 'all' || item.category === currentCategory;
            const matchSearch = item.name.toLowerCase().includes(currentSearch) || item.desc.toLowerCase().includes(currentSearch);
            return matchCat && matchSearch;
        });
        renderUMKM(filtered);
    }

    // Event Listener: Tombol Filter
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Style active state
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('bg-primary', 'text-white', 'border-primary', 'active');
                b.classList.add('bg-white', 'text-gray-600', 'border-gray-200');
            });
            this.classList.remove('bg-white', 'text-gray-600', 'border-gray-200');
            this.classList.add('bg-primary', 'text-white', 'border-primary', 'active');

            // Logic
            currentCategory = this.dataset.category;
            filterData();
        });
    });

    // Event Listener: Search Bar
    document.getElementById('search-input').addEventListener('input', function(e) {
        currentSearch = e.target.value.toLowerCase();
        filterData();
    });

    // Initial Render
    renderUMKM(umkmData);

</script>
@endpush