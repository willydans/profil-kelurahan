@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 pt-16 pb-12 text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">Statistik Kelurahan</h1>
        <p class="text-gray-500 text-sm">Data lengkap kependudukan dan wilayah administratif Kelurahan Kupang Kota Lingkungan 1</p>
    </div>

    <div class="max-w-7xl mx-auto px-6 pb-20 -mt-8">
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <div class="bg-primary text-white p-6 rounded-xl shadow-lg flex flex-col justify-between h-32 relative overflow-hidden group">
                <div class="absolute right-[-10px] top-[-10px] opacity-20 transform rotate-12 group-hover:scale-110 transition">
                    <i class="fa-solid fa-users text-8xl"></i>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mb-2 backdrop-blur-sm">
                    <i class="fa-solid fa-users text-lg"></i>
                </div>
                <div>
                    <h3 class="text-3xl font-bold">8,542</h3>
                    <p class="text-xs font-medium opacity-90">Total Penduduk</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-between h-32 hover:shadow-md transition">
                <div class="w-10 h-10 bg-emerald-50 text-primary rounded-lg flex items-center justify-center mb-2">
                    <i class="fa-regular fa-building text-lg"></i>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-gray-800">5</h3>
                    <p class="text-xs text-gray-500">Rukun Warga (RW)</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-between h-32 hover:shadow-md transition">
                <div class="w-10 h-10 bg-emerald-50 text-primary rounded-lg flex items-center justify-center mb-2">
                    <i class="fa-solid fa-map-location-dot text-lg"></i>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-gray-800">15</h3>
                    <p class="text-xs text-gray-500">Rukun Tetangga (RT)</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-between h-32 hover:shadow-md transition">
                <div class="w-10 h-10 bg-emerald-50 text-primary rounded-lg flex items-center justify-center mb-2">
                    <i class="fa-solid fa-house-user text-lg"></i>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-gray-800">2,156</h3>
                    <p class="text-xs text-gray-500">Kepala Keluarga (KK)</p>
                </div>
            </div>
        </div>

        <h2 class="text-2xl font-bold text-gray-800 mb-6">Data Kependudukan</h2>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-10">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-emerald-100 text-primary rounded flex items-center justify-center">
                    <i class="fa-regular fa-calendar"></i>
                </div>
                <h3 class="font-bold text-lg text-gray-800">Berdasarkan Usia</h3>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-8">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 rounded-l-lg">Rentang Usia</th>
                                <th class="px-4 py-3">Jumlah</th>
                                <th class="px-4 py-3 rounded-r-lg text-right">Persentase</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr><td class="px-4 py-3">0-5 tahun</td><td class="px-4 py-3 font-semibold">512</td><td class="px-4 py-3 text-right text-emerald-600">6%</td></tr>
                            <tr><td class="px-4 py-3">6-12 tahun</td><td class="px-4 py-3 font-semibold">854</td><td class="px-4 py-3 text-right text-emerald-600">10%</td></tr>
                            <tr><td class="px-4 py-3">13-17 tahun</td><td class="px-4 py-3 font-semibold">683</td><td class="px-4 py-3 text-right text-emerald-600">8%</td></tr>
                            <tr><td class="px-4 py-3">18-25 tahun</td><td class="px-4 py-3 font-semibold">1,367</td><td class="px-4 py-3 text-right text-emerald-600">16%</td></tr>
                            <tr><td class="px-4 py-3">26-35 tahun</td><td class="px-4 py-3 font-semibold">1,708</td><td class="px-4 py-3 text-right text-emerald-600">20%</td></tr>
                            <tr><td class="px-4 py-3">36-45 tahun</td><td class="px-4 py-3 font-semibold">1,537</td><td class="px-4 py-3 text-right text-emerald-600">18%</td></tr>
                            <tr><td class="px-4 py-3">46-55 tahun</td><td class="px-4 py-3 font-semibold">1,196</td><td class="px-4 py-3 text-right text-emerald-600">14%</td></tr>
                            <tr><td class="px-4 py-3">56-65 tahun</td><td class="px-4 py-3 font-semibold">512</td><td class="px-4 py-3 text-right text-emerald-600">6%</td></tr>
                            <tr><td class="px-4 py-3">65+ tahun</td><td class="px-4 py-3 font-semibold">171</td><td class="px-4 py-3 text-right text-emerald-600">2%</td></tr>
                        </tbody>
                    </table>
                </div>

                <div>
                    <h4 class="text-xs font-bold text-gray-500 uppercase mb-4">Grafik Visual Distribusi Usia</h4>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-xs mb-1"><span class="text-gray-600">0-5 tahun</span><span class="text-emerald-600 font-bold">6%</span></div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5"><div class="bg-primary h-2.5 rounded-full" style="width: 6%"></div></div>
                        </div>
                        <div>
                            <div class="flex justify-between text-xs mb-1"><span class="text-gray-600">6-12 tahun</span><span class="text-emerald-600 font-bold">10%</span></div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5"><div class="bg-primary h-2.5 rounded-full" style="width: 10%"></div></div>
                        </div>
                        <div>
                            <div class="flex justify-between text-xs mb-1"><span class="text-gray-600">18-25 tahun</span><span class="text-emerald-600 font-bold">16%</span></div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5"><div class="bg-primary h-2.5 rounded-full" style="width: 16%"></div></div>
                        </div>
                        <div>
                            <div class="flex justify-between text-xs mb-1"><span class="text-gray-600">26-35 tahun</span><span class="text-emerald-600 font-bold">20%</span></div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5"><div class="bg-primary h-2.5 rounded-full" style="width: 20%"></div></div>
                        </div>
                        <div>
                            <div class="flex justify-between text-xs mb-1"><span class="text-gray-600">36-45 tahun</span><span class="text-emerald-600 font-bold">18%</span></div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5"><div class="bg-primary h-2.5 rounded-full" style="width: 18%"></div></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-emerald-50/50 p-4 rounded-lg border border-emerald-100">
                    <p class="text-xs text-gray-500 mb-1">Kelompok Terbanyak</p>
                    <h4 class="text-lg font-bold text-primary">26-35 tahun</h4>
                    <p class="text-[10px] text-gray-400">1.708 Jiwa (20%)</p>
                </div>
                <div class="bg-emerald-50/50 p-4 rounded-lg border border-emerald-100">
                    <p class="text-xs text-gray-500 mb-1">Usia Produktif (18-55)</p>
                    <h4 class="text-lg font-bold text-primary">5,808 Jiwa</h4>
                    <p class="text-[10px] text-gray-400">68% dari total penduduk</p>
                </div>
                <div class="bg-emerald-50/50 p-4 rounded-lg border border-emerald-100">
                    <p class="text-xs text-gray-500 mb-1">Usia Lanjut (65+)</p>
                    <h4 class="text-lg font-bold text-primary">171 Jiwa</h4>
                    <p class="text-[10px] text-gray-400">2% dari total penduduk</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-10">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-emerald-100 text-primary rounded flex items-center justify-center">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <h3 class="font-bold text-lg text-gray-800">Berdasarkan Pendidikan</h3>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-8">
                 <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr><th class="px-4 py-3 rounded-l-lg">Tingkat Pendidikan</th><th class="px-4 py-3">Jumlah</th><th class="px-4 py-3 rounded-r-lg text-right">Persentase</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr><td class="px-4 py-3">Tidak/Belum Sekolah</td><td class="px-4 py-3 font-semibold">598</td><td class="px-4 py-3 text-right text-emerald-600">7%</td></tr>
                            <tr><td class="px-4 py-3">SD/Sederajat</td><td class="px-4 py-3 font-semibold">1,537</td><td class="px-4 py-3 text-right text-emerald-600">18%</td></tr>
                            <tr><td class="px-4 py-3">SMP/Sederajat</td><td class="px-4 py-3 font-semibold">1,708</td><td class="px-4 py-3 text-right text-emerald-600">20%</td></tr>
                            <tr><td class="px-4 py-3">SMA/Sederajat</td><td class="px-4 py-3 font-semibold">2,562</td><td class="px-4 py-3 text-right text-emerald-600">30%</td></tr>
                            <tr><td class="px-4 py-3">Diploma</td><td class="px-4 py-3 font-semibold">854</td><td class="px-4 py-3 text-right text-emerald-600">10%</td></tr>
                            <tr><td class="px-4 py-3">Sarjana (S1)</td><td class="px-4 py-3 font-semibold">1,025</td><td class="px-4 py-3 text-right text-emerald-600">12%</td></tr>
                            <tr><td class="px-4 py-3">Pascasarjana (S2/S3)</td><td class="px-4 py-3 font-semibold">256</td><td class="px-4 py-3 text-right text-emerald-600">3%</td></tr>
                        </tbody>
                    </table>
                </div>
                 <div class="space-y-4">
                    <h4 class="text-xs font-bold text-gray-500 uppercase mb-4">Grafik Visual Tingkat Pendidikan</h4>
                    <div><div class="flex justify-between text-xs mb-1"><span class="text-gray-600">SMA/Sederajat</span><span class="text-emerald-600 font-bold">30%</span></div><div class="w-full bg-gray-100 rounded-full h-2.5"><div class="bg-primary h-2.5 rounded-full" style="width: 30%"></div></div></div>
                    <div><div class="flex justify-between text-xs mb-1"><span class="text-gray-600">SMP/Sederajat</span><span class="text-emerald-600 font-bold">20%</span></div><div class="w-full bg-gray-100 rounded-full h-2.5"><div class="bg-primary h-2.5 rounded-full" style="width: 20%"></div></div></div>
                    <div><div class="flex justify-between text-xs mb-1"><span class="text-gray-600">SD/Sederajat</span><span class="text-emerald-600 font-bold">18%</span></div><div class="w-full bg-gray-100 rounded-full h-2.5"><div class="bg-primary h-2.5 rounded-full" style="width: 18%"></div></div></div>
                    <div><div class="flex justify-between text-xs mb-1"><span class="text-gray-600">Sarjana (S1)</span><span class="text-emerald-600 font-bold">12%</span></div><div class="w-full bg-gray-100 rounded-full h-2.5"><div class="bg-primary h-2.5 rounded-full" style="width: 12%"></div></div></div>
                </div>
            </div>
             <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-emerald-50/50 p-4 rounded-lg border border-emerald-100">
                    <p class="text-xs text-gray-500 mb-1">Pendidikan Tertinggi</p>
                    <h4 class="text-lg font-bold text-primary">SMA/Sederajat</h4>
                    <p class="text-[10px] text-gray-400">2.562 Jiwa (30%)</p>
                </div>
                <div class="bg-emerald-50/50 p-4 rounded-lg border border-emerald-100">
                    <p class="text-xs text-gray-500 mb-1">Lulusan Perguruan Tinggi</p>
                    <h4 class="text-lg font-bold text-primary">1.281 Jiwa</h4>
                    <p class="text-[10px] text-gray-400">15% dari total penduduk</p>
                </div>
                <div class="bg-emerald-50/50 p-4 rounded-lg border border-emerald-100">
                    <p class="text-xs text-gray-500 mb-1">Belum/Tidak Sekolah</p>
                    <h4 class="text-lg font-bold text-primary">598 Jiwa</h4>
                    <p class="text-[10px] text-gray-400">7% dari total penduduk</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-12">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-emerald-100 text-primary rounded flex items-center justify-center">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
                <h3 class="font-bold text-lg text-gray-800">Berdasarkan Pekerjaan</h3>
            </div>

             <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-8">
                 <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr><th class="px-4 py-3 rounded-l-lg">Jenis Pekerjaan</th><th class="px-4 py-3">Jumlah</th><th class="px-4 py-3 rounded-r-lg text-right">Persentase</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr><td class="px-4 py-3">Pegawai Swasta</td><td class="px-4 py-3 font-semibold">1,879</td><td class="px-4 py-3 text-right text-emerald-600">22%</td></tr>
                            <tr><td class="px-4 py-3">Wiraswasta/Pedagang</td><td class="px-4 py-3 font-semibold">1,537</td><td class="px-4 py-3 text-right text-emerald-600">18%</td></tr>
                            <tr><td class="px-4 py-3">PNS/TNI/Polri</td><td class="px-4 py-3 font-semibold">1,025</td><td class="px-4 py-3 text-right text-emerald-600">12%</td></tr>
                            <tr><td class="px-4 py-3">Buruh/Karyawan</td><td class="px-4 py-3 font-semibold">854</td><td class="px-4 py-3 text-right text-emerald-600">10%</td></tr>
                            <tr><td class="px-4 py-3">Pelajar/Mahasiswa</td><td class="px-4 py-3 font-semibold">854</td><td class="px-4 py-3 text-right text-emerald-600">10%</td></tr>
                             <tr><td class="px-4 py-3">Belum Bekerja</td><td class="px-4 py-3 font-semibold">342</td><td class="px-4 py-3 text-right text-emerald-600">4%</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="space-y-4">
                     <h4 class="text-xs font-bold text-gray-500 uppercase mb-4">Grafik Visual Jenis Pekerjaan</h4>
                     <div><div class="flex justify-between text-xs mb-1"><span class="text-gray-600">Pegawai Swasta</span><span class="text-emerald-600 font-bold">22%</span></div><div class="w-full bg-gray-100 rounded-full h-2.5"><div class="bg-primary h-2.5 rounded-full" style="width: 22%"></div></div></div>
                     <div><div class="flex justify-between text-xs mb-1"><span class="text-gray-600">Wiraswasta/Pedagang</span><span class="text-emerald-600 font-bold">18%</span></div><div class="w-full bg-gray-100 rounded-full h-2.5"><div class="bg-primary h-2.5 rounded-full" style="width: 18%"></div></div></div>
                     <div><div class="flex justify-between text-xs mb-1"><span class="text-gray-600">PNS/TNI/Polri</span><span class="text-emerald-600 font-bold">12%</span></div><div class="w-full bg-gray-100 rounded-full h-2.5"><div class="bg-primary h-2.5 rounded-full" style="width: 12%"></div></div></div>
                </div>
             </div>

             <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-emerald-50/50 p-4 rounded-lg border border-emerald-100">
                    <p class="text-xs text-gray-500 mb-1">Pekerjaan Terbanyak</p>
                    <h4 class="text-lg font-bold text-primary">Pegawai Swasta</h4>
                    <p class="text-[10px] text-gray-400">1.879 Jiwa (22%)</p>
                </div>
                <div class="bg-emerald-50/50 p-4 rounded-lg border border-emerald-100">
                    <p class="text-xs text-gray-500 mb-1">Wirausaha</p>
                    <h4 class="text-lg font-bold text-primary">1.537 Jiwa</h4>
                    <p class="text-[10px] text-gray-400">18% dari total penduduk</p>
                </div>
                 <div class="bg-emerald-50/50 p-4 rounded-lg border border-emerald-100">
                    <p class="text-xs text-gray-500 mb-1">Tingkat Pengangguran</p>
                    <h4 class="text-lg font-bold text-primary">342 Jiwa</h4>
                    <p class="text-[10px] text-gray-400">4% dari total penduduk</p>
                </div>
            </div>
        </div>

        <h2 class="text-2xl font-bold text-gray-800 mb-6">Data Wilayah Administratif</h2>
        
        <div class="space-y-4">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col md:flex-row items-center">
                <div class="bg-primary p-6 h-full flex flex-col items-center justify-center w-full md:w-24 text-white shrink-0">
                    <span class="text-xs font-bold opacity-80">RW</span>
                    <span class="text-2xl font-bold">001</span>
                </div>
                <div class="p-6 flex-1 w-full">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="font-bold text-lg text-gray-800">Rukun Warga 001</h3>
                            <p class="text-xs text-gray-500">3 Rukun Tetangga</p>
                        </div>
                        <div class="text-right">
                             <span class="text-xl font-bold text-primary block">1,708</span>
                             <span class="text-[10px] text-gray-400 uppercase">Penduduk</span>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-gray-50 rounded-lg p-3">
                         <div class="flex items-center gap-3">
                             <div class="w-8 h-8 rounded-full bg-emerald-100 text-primary flex items-center justify-center text-xs"><i class="fa-solid fa-map-pin"></i></div>
                             <div><p class="text-[10px] text-gray-500 font-bold">Daftar RT</p><p class="text-xs text-gray-700">RT 001, RT 002, RT 003</p></div>
                         </div>
                         <div class="flex items-center gap-3">
                             <div class="w-8 h-8 rounded-full bg-emerald-100 text-primary flex items-center justify-center text-xs"><i class="fa-solid fa-users"></i></div>
                             <div><p class="text-[10px] text-gray-500 font-bold">Jumlah Penduduk</p><p class="text-xs text-gray-700">1,708 Jiwa</p></div>
                         </div>
                         <div class="flex items-center gap-3">
                             <div class="w-8 h-8 rounded-full bg-emerald-100 text-primary flex items-center justify-center text-xs"><i class="fa-solid fa-house-user"></i></div>
                             <div><p class="text-[10px] text-gray-500 font-bold">Kepala Keluarga</p><p class="text-xs text-gray-700">342 KK</p></div>
                         </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col md:flex-row items-center">
                <div class="bg-primary p-6 h-full flex flex-col items-center justify-center w-full md:w-24 text-white shrink-0">
                    <span class="text-xs font-bold opacity-80">RW</span>
                    <span class="text-2xl font-bold">002</span>
                </div>
                <div class="p-6 flex-1 w-full">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="font-bold text-lg text-gray-800">Rukun Warga 002</h3>
                            <p class="text-xs text-gray-500">3 Rukun Tetangga</p>
                        </div>
                        <div class="text-right">
                             <span class="text-xl font-bold text-primary block">1,708</span>
                             <span class="text-[10px] text-gray-400 uppercase">Penduduk</span>
                        </div>
                    </div>
                     <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-gray-50 rounded-lg p-3">
                         <div class="flex items-center gap-3">
                             <div class="w-8 h-8 rounded-full bg-emerald-100 text-primary flex items-center justify-center text-xs"><i class="fa-solid fa-map-pin"></i></div>
                             <div><p class="text-[10px] text-gray-500 font-bold">Daftar RT</p><p class="text-xs text-gray-700">RT 004, RT 005, RT 006</p></div>
                         </div>
                         <div class="flex items-center gap-3">
                             <div class="w-8 h-8 rounded-full bg-emerald-100 text-primary flex items-center justify-center text-xs"><i class="fa-solid fa-users"></i></div>
                             <div><p class="text-[10px] text-gray-500 font-bold">Jumlah Penduduk</p><p class="text-xs text-gray-700">1,708 Jiwa</p></div>
                         </div>
                         <div class="flex items-center gap-3">
                             <div class="w-8 h-8 rounded-full bg-emerald-100 text-primary flex items-center justify-center text-xs"><i class="fa-solid fa-house-user"></i></div>
                             <div><p class="text-[10px] text-gray-500 font-bold">Kepala Keluarga</p><p class="text-xs text-gray-700">431 KK</p></div>
                         </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col md:flex-row items-center">
                <div class="bg-primary p-6 h-full flex flex-col items-center justify-center w-full md:w-24 text-white shrink-0">
                    <span class="text-xs font-bold opacity-80">RW</span>
                    <span class="text-2xl font-bold">003</span>
                </div>
                <div class="p-6 flex-1 w-full">
                    <div class="flex justify-between items-start mb-4">
                        <div><h3 class="font-bold text-lg text-gray-800">Rukun Warga 003</h3><p class="text-xs text-gray-500">3 Rukun Tetangga</p></div>
                        <div class="text-right"><span class="text-xl font-bold text-primary block">1,708</span><span class="text-[10px] text-gray-400 uppercase">Penduduk</span></div>
                    </div>
                     <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-gray-50 rounded-lg p-3">
                         <div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-emerald-100 text-primary flex items-center justify-center text-xs"><i class="fa-solid fa-map-pin"></i></div><div><p class="text-[10px] text-gray-500 font-bold">Daftar RT</p><p class="text-xs text-gray-700">RT 007, RT 008, RT 009</p></div></div>
                         <div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-emerald-100 text-primary flex items-center justify-center text-xs"><i class="fa-solid fa-users"></i></div><div><p class="text-[10px] text-gray-500 font-bold">Jumlah Penduduk</p><p class="text-xs text-gray-700">1,708 Jiwa</p></div></div>
                         <div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-emerald-100 text-primary flex items-center justify-center text-xs"><i class="fa-solid fa-house-user"></i></div><div><p class="text-[10px] text-gray-500 font-bold">Kepala Keluarga</p><p class="text-xs text-gray-700">431 KK</p></div></div>
                    </div>
                </div>
            </div>

             <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col md:flex-row items-center">
                <div class="bg-primary p-6 h-full flex flex-col items-center justify-center w-full md:w-24 text-white shrink-0">
                    <span class="text-xs font-bold opacity-80">RW</span>
                    <span class="text-2xl font-bold">004</span>
                </div>
                <div class="p-6 flex-1 w-full">
                    <div class="flex justify-between items-start mb-4">
                        <div><h3 class="font-bold text-lg text-gray-800">Rukun Warga 004</h3><p class="text-xs text-gray-500">3 Rukun Tetangga</p></div>
                        <div class="text-right"><span class="text-xl font-bold text-primary block">1,708</span><span class="text-[10px] text-gray-400 uppercase">Penduduk</span></div>
                    </div>
                     <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-gray-50 rounded-lg p-3">
                         <div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-emerald-100 text-primary flex items-center justify-center text-xs"><i class="fa-solid fa-map-pin"></i></div><div><p class="text-[10px] text-gray-500 font-bold">Daftar RT</p><p class="text-xs text-gray-700">RT 010, RT 011, RT 012</p></div></div>
                         <div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-emerald-100 text-primary flex items-center justify-center text-xs"><i class="fa-solid fa-users"></i></div><div><p class="text-[10px] text-gray-500 font-bold">Jumlah Penduduk</p><p class="text-xs text-gray-700">1,708 Jiwa</p></div></div>
                         <div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-emerald-100 text-primary flex items-center justify-center text-xs"><i class="fa-solid fa-house-user"></i></div><div><p class="text-[10px] text-gray-500 font-bold">Kepala Keluarga</p><p class="text-xs text-gray-700">431 KK</p></div></div>
                    </div>
                </div>
            </div>
            
             <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col md:flex-row items-center">
                <div class="bg-primary p-6 h-full flex flex-col items-center justify-center w-full md:w-24 text-white shrink-0">
                    <span class="text-xs font-bold opacity-80">RW</span>
                    <span class="text-2xl font-bold">005</span>
                </div>
                <div class="p-6 flex-1 w-full">
                    <div class="flex justify-between items-start mb-4">
                        <div><h3 class="font-bold text-lg text-gray-800">Rukun Warga 005</h3><p class="text-xs text-gray-500">3 Rukun Tetangga</p></div>
                        <div class="text-right"><span class="text-xl font-bold text-primary block">1,710</span><span class="text-[10px] text-gray-400 uppercase">Penduduk</span></div>
                    </div>
                     <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-gray-50 rounded-lg p-3">
                         <div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-emerald-100 text-primary flex items-center justify-center text-xs"><i class="fa-solid fa-map-pin"></i></div><div><p class="text-[10px] text-gray-500 font-bold">Daftar RT</p><p class="text-xs text-gray-700">RT 013, RT 014, RT 015</p></div></div>
                         <div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-emerald-100 text-primary flex items-center justify-center text-xs"><i class="fa-solid fa-users"></i></div><div><p class="text-[10px] text-gray-500 font-bold">Jumlah Penduduk</p><p class="text-xs text-gray-700">1,710 Jiwa</p></div></div>
                         <div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-emerald-100 text-primary flex items-center justify-center text-xs"><i class="fa-solid fa-house-user"></i></div><div><p class="text-[10px] text-gray-500 font-bold">Kepala Keluarga</p><p class="text-xs text-gray-700">432 KK</p></div></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection