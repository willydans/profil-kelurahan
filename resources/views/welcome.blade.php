@extends('layouts.app')

@section('content')
    <section class="relative h-[85vh] flex items-center justify-center text-center text-white">
        <div class="absolute inset-0 bg-gray-900">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/d/d6/Bundaran_Tugu_Adipura_Bandar_Lampung.JPG/1280px-Bundaran_Tugu_Adipura_Bandar_Lampung.JPG" 
                 alt="Background Kota" 
                 class="w-full h-full object-cover opacity-60">
        </div>

        <div class="relative z-10 px-4 max-w-5xl mx-auto mt-10 animate-fade-in-up">
            <h1 class="text-4xl md:text-6xl font-bold mb-4 leading-tight drop-shadow-lg">
                Kelurahan Kupang Kota <br> Lingkungan 1
            </h1>
            <p class="text-lg mb-8 text-gray-100 font-light drop-shadow-md">
                Kecamatan Teluk Betung Utara, Bandar Lampung.<br>
                Membangun masyarakat yang sejahtera, mandiri, dan berbudaya melalui pelayanan publik yang prima.
            </p>
            
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="#peta-area" class="bg-primary hover:bg-emerald-400 text-white px-8 py-3 rounded-full font-semibold shadow-lg transition flex items-center justify-center gap-2 transform hover:-translate-y-1">
                    <i class="fa-solid fa-map-location-dot"></i> Jelajahi Peta Interaktif
                </a>
                <button onclick="toggleChat()" class="bg-white/10 backdrop-blur-md border border-white hover:bg-white hover:text-primary text-white px-8 py-3 rounded-full font-semibold transition flex items-center justify-center gap-2 transform hover:-translate-y-1">
                    <i class="fa-regular fa-comments"></i> Tanya Informasi
                </button>
            </div>
        </div>
    </section>

    <section id="statistik" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">Statistik Kelurahan Kupang Kota</h2>
                <p class="text-gray-500 mt-2">Data terkini kependudukan dan ekonomi kelurahan</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 mb-8">
                <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition text-center border-b-4 border-primary group">
                    <div class="w-16 h-16 bg-emerald-50 text-primary rounded-full flex items-center justify-center mx-auto mb-4 text-2xl group-hover:bg-primary group-hover:text-white transition duration-300">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h3 class="text-4xl font-bold text-gray-800">8,542</h3>
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-wide mt-2">Jumlah Penduduk</p>
                </div>
                <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition text-center border-b-4 border-primary group">
                    <div class="w-16 h-16 bg-emerald-50 text-primary rounded-full flex items-center justify-center mx-auto mb-4 text-2xl group-hover:bg-primary group-hover:text-white transition duration-300">
                        <i class="fa-solid fa-house-chimney"></i>
                    </div>
                    <h3 class="text-4xl font-bold text-gray-800">2,156</h3>
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-wide mt-2">Kepala Keluarga</p>
                </div>
                <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition text-center border-b-4 border-primary group">
                    <div class="w-16 h-16 bg-emerald-50 text-primary rounded-full flex items-center justify-center mx-auto mb-4 text-2xl group-hover:bg-primary group-hover:text-white transition duration-300">
                        <i class="fa-solid fa-map-pin"></i>
                    </div>
                    <h3 class="text-4xl font-bold text-gray-800">15</h3>
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-wide mt-2">Rukun Tetangga</p>
                </div>
                <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition text-center border-b-4 border-primary group">
                    <div class="w-16 h-16 bg-emerald-50 text-primary rounded-full flex items-center justify-center mx-auto mb-4 text-2xl group-hover:bg-primary group-hover:text-white transition duration-300">
                        <i class="fa-solid fa-shop"></i>
                    </div>
                    <h3 class="text-4xl font-bold text-gray-800">127</h3>
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-wide mt-2">UMKM Aktif</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row items-center justify-between gap-6 max-w-3xl mx-auto">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-emerald-600 text-white rounded-xl flex items-center justify-center text-2xl shadow-lg shadow-emerald-200">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <div class="text-left">
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Pekerjaan Terbanyak</p>
                        <h4 class="text-xl font-bold text-gray-800">Pegawai Swasta</h4>
                    </div>
                </div>
                <div class="text-right border-l-2 border-gray-100 pl-6">
                    <span class="block text-4xl font-bold text-primary">1,879</span>
                    <span class="text-sm text-gray-400">Penduduk (22%)</span>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">Aparatur Kelurahan</h2>
                <p class="text-gray-500 mt-2">Tim yang berdedikasi melayani masyarakat Kelurahan Kupang Kota</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="group p-6 rounded-2xl bg-slate-50 hover:bg-white hover:shadow-xl transition border border-gray-100">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-white shadow-md object-cover group-hover:scale-105 transition duration-300">
                    <h3 class="text-lg font-bold text-gray-900">Drs. Ahmad Fauzi, M.Si</h3>
                    <p class="text-primary text-sm font-semibold mb-2">Lurah</p>
                    <span class="inline-block px-3 py-1 bg-emerald-100 text-primary text-[10px] font-bold rounded-full uppercase tracking-wider">Pimpinan</span>
                </div>
                <div class="group p-6 rounded-2xl bg-slate-50 hover:bg-white hover:shadow-xl transition border border-gray-100">
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-white shadow-md object-cover group-hover:scale-105 transition duration-300">
                    <h3 class="text-lg font-bold text-gray-900">Siti Nurhaliza, S.Sos</h3>
                    <p class="text-primary text-sm font-semibold">Sekretaris Lurah</p>
                </div>
                <div class="group p-6 rounded-2xl bg-slate-50 hover:bg-white hover:shadow-xl transition border border-gray-100">
                    <img src="https://randomuser.me/api/portraits/men/86.jpg" class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-white shadow-md object-cover group-hover:scale-105 transition duration-300">
                    <h3 class="text-lg font-bold text-gray-900">Bambang S., S.AP</h3>
                    <p class="text-primary text-sm font-semibold">Kepala Seksi Pemerintahan</p>
                </div>
                <div class="group p-6 rounded-2xl bg-slate-50 hover:bg-white hover:shadow-xl transition border border-gray-100">
                    <img src="https://randomuser.me/api/portraits/women/65.jpg" class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-white shadow-md object-cover group-hover:scale-105 transition duration-300">
                    <h3 class="text-lg font-bold text-gray-900">Dewi Lestari, S.Sos</h3>
                    <p class="text-primary text-sm font-semibold">Kasi Kesejahteraan Sosial</p>
                </div>
                <div class="group p-6 rounded-2xl bg-slate-50 hover:bg-white hover:shadow-xl transition border border-gray-100">
                    <img src="https://randomuser.me/api/portraits/men/22.jpg" class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-white shadow-md object-cover group-hover:scale-105 transition duration-300">
                    <h3 class="text-lg font-bold text-gray-900">Hendra Wijaya, S.E</h3>
                    <p class="text-primary text-sm font-semibold">Kasi Ekonomi & Pembang.</p>
                </div>
                <div class="group p-6 rounded-2xl bg-slate-50 hover:bg-white hover:shadow-xl transition border border-gray-100">
                    <img src="https://randomuser.me/api/portraits/women/23.jpg" class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-white shadow-md object-cover group-hover:scale-105 transition duration-300">
                    <h3 class="text-lg font-bold text-gray-900">Rina Marlina, S.Kom</h3>
                    <p class="text-primary text-sm font-semibold">Staff Administrasi Umum</p>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('profil') }}" class="inline-flex items-center bg-primary text-white px-8 py-3 rounded-lg text-sm font-bold hover:bg-secondary transition shadow-lg transform hover:-translate-y-1">
                    <i class="fa-solid fa-sitemap mr-2"></i> Lihat Struktur Organisasi Lengkap
                </a>
            </div>
        </div>
    </section>

    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="text-4xl font-bold text-gray-900 mb-6 leading-tight">Tentang Kelurahan <br> <span class="text-primary">Kupang Kota</span></h2>
                <p class="text-gray-600 mb-8 leading-relaxed text-lg">
                    Kelurahan Kupang Kota Lingkungan 1 merupakan salah satu kelurahan yang berada di Kecamatan Teluk Betung Utara, Kota Bandar Lampung. Kami memiliki posisi strategis dengan akses mudah ke berbagai fasilitas publik.
                    <br><br>
                    Dengan luas wilayah yang padat penduduk, kami terus berkembang menjadi kawasan modern namun tetap mempertahankan nilai-nilai kekeluargaan dan gotong royong.
                </p>
                
                <div class="space-y-6">
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 bg-emerald-100 text-primary rounded-xl flex items-center justify-center shrink-0 text-xl">
                            <i class="fa-solid fa-location-crosshairs"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-lg">Lokasi Strategis</h4>
                            <p class="text-sm text-gray-500 mt-1">Berada di pusat Kecamatan Teluk Betung Utara dengan akses mudah.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 bg-emerald-100 text-primary rounded-xl flex items-center justify-center shrink-0 text-xl">
                            <i class="fa-solid fa-users-rays"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-lg">Masyarakat Harmonis</h4>
                            <p class="text-sm text-gray-500 mt-1">Kehidupan bermasyarakat yang rukun dengan keberagaman budaya.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 bg-emerald-100 text-primary rounded-xl flex items-center justify-center shrink-0 text-xl">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-lg">Ekonomi Berkembang</h4>
                            <p class="text-sm text-gray-500 mt-1">Pertumbuhan UMKM yang pesat dengan dukungan pemerintah.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-primary to-emerald-600 rounded-[2rem] blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
                <img src="https://images.unsplash.com/photo-1572021335469-31706a17aaef?q=80&w=2070&auto=format&fit=crop" 
                     alt="Kantor Kelurahan" 
                     class="relative rounded-[2rem] shadow-2xl w-full h-[600px] object-cover border-4 border-white">
                
                <div class="absolute bottom-8 left-8 bg-white p-5 rounded-2xl shadow-xl flex items-center gap-4 max-w-xs animate-bounce-slow">
                    <div class="bg-primary text-white w-14 h-14 rounded-full flex items-center justify-center text-2xl shadow-lg">
                        <i class="fa-solid fa-medal"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wide">Penghargaan</p>
                        <p class="font-bold text-gray-900 leading-tight">Kelurahan Terbaik 2023</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="fasilitas" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">Fasilitas Kelurahan</h2>
                <p class="text-gray-500 mt-2">Berbagai fasilitas publik untuk mendukung kehidupan warga</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-2xl transition duration-300 group">
                    <div class="h-48 overflow-hidden relative">
                        <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition z-10"></div>
                        <img src="https://images.unsplash.com/photo-1538108149393-fbbd81895907?auto=format&fit=crop&q=80&w=600" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="p-6 relative">
                        <div class="absolute -top-8 left-6 bg-emerald-100 text-primary w-14 h-14 rounded-2xl flex items-center justify-center border-4 border-white shadow-lg z-20">
                            <i class="fa-solid fa-hospital text-xl"></i>
                        </div>
                        <h4 class="font-bold text-xl mt-6 text-gray-900">Kesehatan</h4>
                        <p class="text-sm text-gray-500 mt-2 leading-relaxed">2 Puskesmas, 5 Posyandu, dan 3 Klinik Pratama.</p>
                    </div>
                </div>
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-2xl transition duration-300 group">
                    <div class="h-48 overflow-hidden relative">
                        <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition z-10"></div>
                         <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&q=80&w=600" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="p-6 relative">
                        <div class="absolute -top-8 left-6 bg-emerald-100 text-primary w-14 h-14 rounded-2xl flex items-center justify-center border-4 border-white shadow-lg z-20">
                            <i class="fa-solid fa-school text-xl"></i>
                        </div>
                        <h4 class="font-bold text-xl mt-6 text-gray-900">Pendidikan</h4>
                        <p class="text-sm text-gray-500 mt-2 leading-relaxed">4 SD Negeri, 2 SMP, 1 SMA, dan 3 PAUD.</p>
                    </div>
                </div>
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-2xl transition duration-300 group">
                    <div class="h-48 overflow-hidden relative">
                        <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition z-10"></div>
                        <img src="https://images.unsplash.com/photo-1565035010268-a3816f98589a?auto=format&fit=crop&q=80&w=600" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="p-6 relative">
                        <div class="absolute -top-8 left-6 bg-emerald-100 text-primary w-14 h-14 rounded-2xl flex items-center justify-center border-4 border-white shadow-lg z-20">
                            <i class="fa-solid fa-mosque text-xl"></i>
                        </div>
                        <h4 class="font-bold text-xl mt-6 text-gray-900">Tempat Ibadah</h4>
                        <p class="text-sm text-gray-500 mt-2 leading-relaxed">8 Masjid Jami, 3 Musholla, dan 2 Gereja.</p>
                    </div>
                </div>
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-2xl transition duration-300 group">
                    <div class="h-48 overflow-hidden relative">
                        <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition z-10"></div>
                        <img src="https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&q=80&w=600" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="p-6 relative">
                        <div class="absolute -top-8 left-6 bg-emerald-100 text-primary w-14 h-14 rounded-2xl flex items-center justify-center border-4 border-white shadow-lg z-20">
                            <i class="fa-solid fa-futbol text-xl"></i>
                        </div>
                        <h4 class="font-bold text-xl mt-6 text-gray-900">Olahraga</h4>
                        <p class="text-sm text-gray-500 mt-2 leading-relaxed">2 Lapangan Olahraga dan 1 Taman Kota.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">Layanan Kelurahan</h2>
                <p class="text-gray-500 mt-2">Kami berkomitmen memberikan pelayanan terbaik untuk seluruh warga</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-emerald-50 p-8 rounded-3xl flex items-start gap-6 hover:bg-emerald-100/50 transition duration-300 border border-transparent hover:border-emerald-100">
                    <div class="w-14 h-14 bg-primary text-white rounded-2xl flex items-center justify-center text-2xl shrink-0 shadow-lg shadow-emerald-200">
                        <i class="fa-regular fa-id-card"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-xl text-gray-900">Administrasi Kependudukan</h4>
                        <p class="text-sm text-gray-600 mt-2 leading-relaxed">Layanan pembuatan KTP, KK, Akta Kelahiran, dan dokumen kependudukan lainnya dengan cepat.</p>
                    </div>
                </div>
                <div class="bg-emerald-50 p-8 rounded-3xl flex items-start gap-6 hover:bg-emerald-100/50 transition duration-300 border border-transparent hover:border-emerald-100">
                    <div class="w-14 h-14 bg-primary text-white rounded-2xl flex items-center justify-center text-2xl shrink-0 shadow-lg shadow-emerald-200">
                         <i class="fa-solid fa-hand-holding-heart"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-xl text-gray-900">Bantuan Sosial</h4>
                        <p class="text-sm text-gray-600 mt-2 leading-relaxed">Program bantuan untuk masyarakat kurang mampu dan lansia agar tepat sasaran.</p>
                    </div>
                </div>
                <div class="bg-emerald-50 p-8 rounded-3xl flex items-start gap-6 hover:bg-emerald-100/50 transition duration-300 border border-transparent hover:border-emerald-100">
                    <div class="w-14 h-14 bg-primary text-white rounded-2xl flex items-center justify-center text-2xl shrink-0 shadow-lg shadow-emerald-200">
                        <i class="fa-solid fa-shop"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-xl text-gray-900">Pemberdayaan UMKM</h4>
                        <p class="text-sm text-gray-600 mt-2 leading-relaxed">Pelatihan dan pendampingan untuk pelaku usaha mikro kecil menengah di lingkungan.</p>
                    </div>
                </div>
                <div class="bg-emerald-50 p-8 rounded-3xl flex items-start gap-6 hover:bg-emerald-100/50 transition duration-300 border border-transparent hover:border-emerald-100">
                    <div class="w-14 h-14 bg-primary text-white rounded-2xl flex items-center justify-center text-2xl shrink-0 shadow-lg shadow-emerald-200">
                        <i class="fa-regular fa-envelope-open"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-xl text-gray-900">Pengaduan Masyarakat</h4>
                        <p class="text-sm text-gray-600 mt-2 leading-relaxed">Saluran aspirasi dan pengaduan untuk menjaga kenyamanan dan kemajuan warga.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="peta-area" class="bg-primary pt-20 pb-24 text-white text-center relative overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 2px, transparent 2px); background-size: 30px 30px;"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-6">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Jelajahi Kelurahan Kami</h2>
            <p class="text-emerald-100 mb-10 max-w-2xl mx-auto text-lg">
                Temukan informasi lengkap tentang sebaran UMKM, fasilitas publik, dan berbagai layanan melalui peta interaktif kami.
            </p>

            <div class="bg-white rounded-3xl p-3 shadow-2xl h-[550px] relative overflow-hidden border-4 border-white/20">
                <div id="map" class="rounded-2xl h-full w-full bg-gray-100"></div>
                
                <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-[400] flex gap-4">
                    <a href="https://google.com/maps" target="_blank" class="bg-white text-gray-800 px-6 py-2.5 rounded-full font-bold shadow-lg hover:bg-gray-50 text-sm flex items-center transition border border-gray-200">
                         <i class="fa-solid fa-map-location mr-2 text-primary"></i> Buka Peta Full
                    </a>
                    <button onclick="toggleChat()" class="bg-emerald-600 text-white px-6 py-2.5 rounded-full font-bold shadow-lg hover:bg-emerald-700 text-sm flex items-center transition border border-emerald-500">
                         <i class="fa-regular fa-comments mr-2"></i> Chat Asisten
                    </button>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Inisialisasi Peta
    var map = L.map('map').setView([-5.4294, 105.2626], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);

    // Ambil Data UMKM dari Controller
    const umkms = @json($umkms ?? []);

    // Custom Icon Teal
    var customIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-teal.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
    });

    umkms.forEach(umkm => {
        let foto = umkm.foto ? `/storage/${umkm.foto}` : 'https://via.placeholder.com/300x200?text=No+Image';
        const popupContent = `
            <div class="w-[220px] font-sans">
                <img src="${foto}" class="w-full h-32 object-cover rounded-lg mb-2 shadow-sm">
                <h3 class="font-bold text-emerald-700 text-lg leading-tight">${umkm.nama_umkm}</h3>
                <p class="text-xs text-gray-500 mb-2 flex items-center gap-1"><i class="fa-solid fa-location-dot"></i> ${umkm.alamat}</p>
                <a href="https://wa.me/${umkm.kontak}" target="_blank" class="block w-full bg-emerald-500 text-white text-xs font-bold py-2 rounded hover:bg-emerald-600 text-center no-underline transition">
                    <i class="fa-brands fa-whatsapp"></i> Hubungi WA
                </a>
            </div>
        `;
        L.marker([umkm.latitude, umkm.longitude], {icon: customIcon}).addTo(map).bindPopup(popupContent);
    });
</script>
@endpush