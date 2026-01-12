@extends('layouts.app')

@section('content')
    <header class="bg-gray-50 pt-16 pb-12 text-center border-b border-gray-100">
        <h1 class="text-4xl font-bold text-gray-900 mb-3">Profil Kelurahan</h1>
        <p class="text-gray-500">Visi, Misi, Sejarah, dan Struktur Organisasi Kelurahan Kupang Kota Lingkungan 1</p>

        <div class="flex flex-wrap justify-center gap-4 mt-10">
            <button onclick="switchTab('visi')" id="btn-visi" class="tab-btn px-8 py-2.5 rounded-full text-sm font-semibold border bg-primary text-white border-primary shadow-lg transition-all transform hover:scale-105 flex items-center gap-2">
                <i class="fa-regular fa-eye"></i> Visi & Misi
            </button>
            <button onclick="switchTab('sejarah')" id="btn-sejarah" class="tab-btn px-8 py-2.5 rounded-full text-sm font-semibold border bg-white text-gray-600 border-gray-200 hover:border-primary hover:text-primary transition-all transform hover:scale-105 flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left"></i> Sejarah
            </button>
            <button onclick="switchTab('struktur')" id="btn-struktur" class="tab-btn px-8 py-2.5 rounded-full text-sm font-semibold border bg-white text-gray-600 border-gray-200 hover:border-primary hover:text-primary transition-all transform hover:scale-105 flex items-center gap-2">
                <i class="fa-solid fa-sitemap"></i> Struktur Organisasi
            </button>
        </div>
    </header>

    <div class="py-16 px-6 max-w-6xl mx-auto w-full min-h-[600px]">

        <div id="tab-visi" class="tab-content block animate-fade-in-up">
            <div class="bg-primary rounded-2xl p-12 text-center text-white shadow-xl mb-12 relative overflow-hidden">
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-white/20 backdrop-blur rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fa-regular fa-eye text-3xl"></i>
                    </div>
                    <h2 class="text-3xl font-bold mb-6">Visi</h2>
                    <p class="text-xl md:text-2xl font-light leading-relaxed max-w-4xl mx-auto">
                        "Terwujudnya Kelurahan Kupang Kota Lingkungan 1 yang Maju, Sejahtera, dan Berbudaya dengan Pelayanan Publik yang Prima"
                    </p>
                </div>
                <div class="absolute top-0 right-0 opacity-10 transform translate-x-10 -translate-y-10">
                    <i class="fa-solid fa-quote-right text-9xl"></i>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-10 shadow-sm border border-gray-100">
                <div class="flex items-center gap-4 mb-10">
                    <div class="w-12 h-12 bg-emerald-50 text-primary rounded-xl flex items-center justify-center text-xl">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Misi</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">
                    <div class="flex gap-5 items-start">
                        <span class="flex-shrink-0 w-10 h-10 bg-primary text-white rounded-lg flex items-center justify-center font-bold shadow-md">1</span>
                        <p class="text-gray-600 leading-relaxed pt-2">Meningkatkan kualitas pelayanan publik yang cepat, mudah, dan transparan.</p>
                    </div>
                    <div class="flex gap-5 items-start">
                        <span class="flex-shrink-0 w-10 h-10 bg-primary text-white rounded-lg flex items-center justify-center font-bold shadow-md">2</span>
                        <p class="text-gray-600 leading-relaxed pt-2">Memberdayakan masyarakat melalui program ekonomi kreatif dan UMKM.</p>
                    </div>
                    <div class="flex gap-5 items-start">
                        <span class="flex-shrink-0 w-10 h-10 bg-primary text-white rounded-lg flex items-center justify-center font-bold shadow-md">3</span>
                        <p class="text-gray-600 leading-relaxed pt-2">Mewujudkan tata kelola pemerintahan yang baik dan bersih.</p>
                    </div>
                    <div class="flex gap-5 items-start">
                        <span class="flex-shrink-0 w-10 h-10 bg-primary text-white rounded-lg flex items-center justify-center font-bold shadow-md">4</span>
                        <p class="text-gray-600 leading-relaxed pt-2">Meningkatkan kualitas pendidikan dan kesehatan masyarakat.</p>
                    </div>
                    <div class="flex gap-5 items-start">
                        <span class="flex-shrink-0 w-10 h-10 bg-primary text-white rounded-lg flex items-center justify-center font-bold shadow-md">5</span>
                        <p class="text-gray-600 leading-relaxed pt-2">Melestarikan nilai-nilai budaya dan kearifan lokal.</p>
                    </div>
                    <div class="flex gap-5 items-start">
                        <span class="flex-shrink-0 w-10 h-10 bg-primary text-white rounded-lg flex items-center justify-center font-bold shadow-md">6</span>
                        <p class="text-gray-600 leading-relaxed pt-2">Menciptakan lingkungan yang bersih, hijau, dan berkelanjutan.</p>
                    </div>
                </div>
            </div>
        </div>

        <div id="tab-sejarah" class="tab-content hidden animate-fade-in-up">
            <div class="relative h-80 rounded-[2rem] overflow-hidden mb-12 shadow-xl group">
                <img src="https://images.unsplash.com/photo-1569336415962-a4bd9f69cd83?q=80&w=2062&auto=format&fit=crop" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex items-end p-10">
                    <div>
                        <h2 class="text-4xl font-bold text-white mb-2">Sejarah Kelurahan</h2>
                        <p class="text-gray-300 text-lg">Perjalanan Panjang Kelurahan Kupang Kota Lingkungan 1</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-10 rounded-3xl border border-gray-100 shadow-sm mb-12">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 bg-emerald-50 text-primary rounded-xl flex items-center justify-center text-xl">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Narasi Sejarah</h3>
                </div>
                <div class="prose text-gray-600 text-justify leading-relaxed space-y-4 max-w-none">
                    <p>
                        Kelurahan Kupang Kota Lingkungan 1 memiliki sejarah panjang yang dimulai sejak era kolonial Belanda. Wilayah ini awalnya merupakan perkampungan nelayan dan petani yang berkembang menjadi kawasan pemukiman padat.
                    </p>
                    <p>
                        Pada tahun 1982, wilayah ini resmi ditetapkan sebagai kelurahan definitif dengan nama Kelurahan Kupang Kota, yang merupakan bagian dari Kecamatan Teluk Betung Utara. Nama "Kupang" sendiri diambil dari nama pohon kupang yang banyak tumbuh di wilayah ini pada masa lampau.
                    </p>
                    <p>
                        Seiring perkembangan Kota Bandar Lampung, Kelurahan Kupang Kota mengalami transformasi signifikan. Dari kawasan agraris menjadi kawasan urban dengan berbagai fasilitas modern. Namun, masyarakat tetap mempertahankan nilai-nilai gotong royong dan kekeluargaan.
                    </p>
                    <p>
                        Saat ini, Kelurahan Kupang Kota Lingkungan 1 menjadi salah satu kelurahan yang berkembang pesat dengan pertumbuhan UMKM yang signifikan, infrastruktur yang memadai, dan pelayanan publik yang terus ditingkatkan untuk kesejahteraan masyarakat.
                    </p>
                </div>
            </div>

            <div class="bg-white p-10 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-emerald-50 text-primary rounded-xl flex items-center justify-center text-xl">
                        <i class="fa-solid fa-timeline"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Tonggak Sejarah</h3>
                </div>
                
                <div class="relative pl-4 space-y-6">
                    <div class="absolute left-[54px] top-4 bottom-4 w-1 bg-emerald-100 rounded-full"></div>

                    <div class="relative flex items-center gap-6 group">
                        <div class="z-10 w-24 h-12 bg-primary text-white rounded-lg flex items-center justify-center font-bold shadow-lg group-hover:scale-110 transition">1982</div>
                        <div class="flex-1 bg-emerald-50/50 p-4 rounded-xl border border-emerald-100 text-gray-800 font-medium">Penetapan sebagai Kelurahan Definitif</div>
                    </div>

                    <div class="relative flex items-center gap-6 group">
                        <div class="z-10 w-24 h-12 bg-primary text-white rounded-lg flex items-center justify-center font-bold shadow-lg group-hover:scale-110 transition">1995</div>
                        <div class="flex-1 bg-emerald-50/50 p-4 rounded-xl border border-emerald-100 text-gray-800 font-medium">Pembangunan Kantor Kelurahan Permanen</div>
                    </div>

                     <div class="relative flex items-center gap-6 group">
                        <div class="z-10 w-24 h-12 bg-primary text-white rounded-lg flex items-center justify-center font-bold shadow-lg group-hover:scale-110 transition">2005</div>
                        <div class="flex-1 bg-emerald-50/50 p-4 rounded-xl border border-emerald-100 text-gray-800 font-medium">Penghargaan Kelurahan Berprestasi Tingkat Kota</div>
                    </div>

                    <div class="relative flex items-center gap-6 group">
                        <div class="z-10 w-24 h-12 bg-primary text-white rounded-lg flex items-center justify-center font-bold shadow-lg group-hover:scale-110 transition">2015</div>
                        <div class="flex-1 bg-emerald-50/50 p-4 rounded-xl border border-emerald-100 text-gray-800 font-medium">Digitalisasi Pelayanan Administrasi</div>
                    </div>

                    <div class="relative flex items-center gap-6 group">
                        <div class="z-10 w-24 h-12 bg-primary text-white rounded-lg flex items-center justify-center font-bold shadow-lg group-hover:scale-110 transition">2023</div>
                        <div class="flex-1 bg-emerald-50/50 p-4 rounded-xl border border-emerald-100 text-gray-800 font-medium">Kelurahan Terbaik Se-Kecamatan Teluk Betung Utara</div>
                    </div>
                </div>
            </div>
        </div>

        <div id="tab-struktur" class="tab-content hidden animate-fade-in-up">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Struktur Organisasi</h2>
                <div class="w-24 h-1 bg-primary mx-auto rounded-full"></div>
            </div>

            <div class="relative flex flex-col items-center mb-20">
                
                <div class="relative z-10 bg-primary text-white p-6 rounded-2xl w-72 text-center shadow-xl mb-12">
                    <div class="w-24 h-24 mx-auto bg-white p-1 rounded-full mb-3 shadow-inner">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" class="w-full h-full rounded-full object-cover">
                    </div>
                    <div class="absolute -top-3 left-1/2 transform -translate-x-1/2 bg-yellow-400 text-yellow-900 text-[10px] font-bold px-3 py-1 rounded-full uppercase shadow-sm">
                        <i class="fa-solid fa-star mr-1"></i> Pimpinan
                    </div>
                    <h3 class="font-bold text-lg">Drs. Ahmad Fauzi, M.Si</h3>
                    <p class="text-emerald-100 text-sm">Lurah</p>
                    
                    <div class="absolute -bottom-12 left-1/2 w-0.5 h-12 bg-emerald-300"></div>
                </div>

                <div class="relative z-10 bg-white border-t-4 border-primary p-6 rounded-2xl w-64 text-center shadow-lg mb-12">
                    <div class="w-20 h-20 mx-auto bg-gray-100 rounded-full mb-3 shadow-inner">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" class="w-full h-full object-cover rounded-full">
                    </div>
                    <h3 class="font-bold text-gray-900">Siti Nurhaliza, S.Sos</h3>
                    <p class="text-primary text-sm font-semibold">Sekretaris Lurah</p>

                    <div class="absolute -top-12 left-1/2 w-0.5 h-12 bg-emerald-300"></div>
                    <div class="absolute -bottom-12 left-1/2 w-0.5 h-12 bg-emerald-300"></div>
                </div>

                <div class="relative w-full max-w-4xl">
                    <div class="absolute -top-12 left-[16.5%] right-[16.5%] h-0.5 bg-emerald-300"></div>
                    <div class="absolute -top-12 left-1/2 w-0.5 h-12 bg-emerald-300 transform -translate-x-1/2"></div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="relative bg-emerald-50/50 p-6 rounded-2xl border border-emerald-100 text-center hover:shadow-lg transition">
                            <div class="absolute -top-12 left-1/2 w-0.5 h-12 bg-emerald-300 hidden md:block"></div>
                            
                            <div class="w-16 h-16 mx-auto bg-white rounded-full mb-3 shadow-sm">
                                <img src="https://randomuser.me/api/portraits/men/86.jpg" class="w-full h-full object-cover rounded-full">
                            </div>
                            <h4 class="font-bold text-gray-800 text-sm">Bambang Suryanto, S.AP</h4>
                            <p class="text-primary text-xs font-semibold mt-1">Kepala Seksi Pemerintahan</p>
                            <div class="mt-4 text-[10px] text-gray-500 bg-white rounded p-2">
                                Staff: Agus Santoso, Eko Prasetyo
                            </div>
                        </div>

                        <div class="relative bg-emerald-50/50 p-6 rounded-2xl border border-emerald-100 text-center hover:shadow-lg transition">
                             <div class="absolute -top-12 left-1/2 w-0.5 h-12 bg-emerald-300 hidden md:block"></div>

                            <div class="w-16 h-16 mx-auto bg-white rounded-full mb-3 shadow-sm">
                                <img src="https://randomuser.me/api/portraits/women/65.jpg" class="w-full h-full object-cover rounded-full">
                            </div>
                            <h4 class="font-bold text-gray-800 text-sm">Dewi Lestari, S.Sos</h4>
                            <p class="text-primary text-xs font-semibold mt-1">Kepala Seksi Kesejahteraan</p>
                             <div class="mt-4 text-[10px] text-gray-500 bg-white rounded p-2">
                                Staff: Fitri Handayani, Yuni Astuti
                            </div>
                        </div>

                        <div class="relative bg-emerald-50/50 p-6 rounded-2xl border border-emerald-100 text-center hover:shadow-lg transition">
                             <div class="absolute -top-12 left-1/2 w-0.5 h-12 bg-emerald-300 hidden md:block"></div>

                            <div class="w-16 h-16 mx-auto bg-white rounded-full mb-3 shadow-sm">
                                <img src="https://randomuser.me/api/portraits/men/22.jpg" class="w-full h-full object-cover rounded-full">
                            </div>
                            <h4 class="font-bold text-gray-800 text-sm">Hendra Wijaya, S.E</h4>
                            <p class="text-primary text-xs font-semibold mt-1">Kepala Seksi Ekonomi</p>
                             <div class="mt-4 text-[10px] text-gray-500 bg-white rounded p-2">
                                Staff: Rudi Hartono, Dian Permata
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-12 w-full max-w-4xl bg-white border border-gray-200 rounded-xl p-4 flex flex-wrap justify-between items-center shadow-sm">
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider pl-2">Staff Umum</span>
                    <div class="flex gap-4 text-xs text-gray-600">
                        <span class="bg-gray-100 px-3 py-1 rounded">Rina Marlina, S.Kom (Adm. Umum)</span>
                        <span class="bg-gray-100 px-3 py-1 rounded">Budi Santoso (Keuangan)</span>
                        <span class="bg-gray-100 px-3 py-1 rounded">Lina Kusuma (Pelayanan)</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 mb-8 mt-16">
                <div class="w-10 h-10 bg-emerald-50 text-primary rounded-lg flex items-center justify-center text-lg">
                    <i class="fa-solid fa-users-viewfinder"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900">Daftar Aparatur</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                 <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 text-center hover:shadow-md transition">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                    <h4 class="font-bold text-gray-900">Drs. Ahmad Fauzi, M.Si</h4>
                    <p class="text-primary text-xs font-semibold">Lurah</p>
                 </div>
                  <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 text-center hover:shadow-md transition">
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                    <h4 class="font-bold text-gray-900">Siti Nurhaliza, S.Sos</h4>
                    <p class="text-primary text-xs font-semibold">Sekretaris Lurah</p>
                 </div>
                  <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 text-center hover:shadow-md transition">
                    <img src="https://randomuser.me/api/portraits/men/86.jpg" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                    <h4 class="font-bold text-gray-900">Bambang Suryanto, S.AP</h4>
                    <p class="text-primary text-xs font-semibold">Kepala Seksi Pemerintahan</p>
                 </div>
                  <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 text-center hover:shadow-md transition">
                    <img src="https://randomuser.me/api/portraits/women/65.jpg" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                    <h4 class="font-bold text-gray-900">Dewi Lestari, S.Sos</h4>
                    <p class="text-primary text-xs font-semibold">Kepala Seksi Kesejahteraan</p>
                 </div>
                  <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 text-center hover:shadow-md transition">
                    <img src="https://randomuser.me/api/portraits/men/22.jpg" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                    <h4 class="font-bold text-gray-900">Hendra Wijaya, S.E</h4>
                    <p class="text-primary text-xs font-semibold">Kepala Seksi Ekonomi</p>
                 </div>
                  <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 text-center hover:shadow-md transition">
                    <img src="https://randomuser.me/api/portraits/women/23.jpg" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                    <h4 class="font-bold text-gray-900">Rina Marlina, S.Kom</h4>
                    <p class="text-primary text-xs font-semibold">Staff Administrasi Umum</p>
                 </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
<script>
    function switchTab(tabName) {
        // 1. Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(el => {
            el.classList.add('hidden');
            el.classList.remove('block');
        });
        
        // 2. Reset all buttons
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('bg-primary', 'text-white', 'border-primary');
            btn.classList.add('bg-white', 'text-gray-600', 'border-gray-200');
        });

        // 3. Show selected content
        const selectedTab = document.getElementById('tab-' + tabName);
        selectedTab.classList.remove('hidden');
        selectedTab.classList.add('block');

        // 4. Highlight button
        const activeBtn = document.getElementById('btn-' + tabName);
        activeBtn.classList.remove('bg-white', 'text-gray-600', 'border-gray-200');
        activeBtn.classList.add('bg-primary', 'text-white', 'border-primary');
    }
</script>
@endpush