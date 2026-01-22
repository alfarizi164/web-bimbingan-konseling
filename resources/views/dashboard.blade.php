<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-900 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- WELCOME BANNER --}}
            <div class="bg-gradient-to-r from-blue-900 to-blue-700 rounded-2xl shadow-xl p-8 mb-8 text-white relative overflow-hidden">
                <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center">
                    <div>
                        <h3 class="text-3xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h3>
                        
                        <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                            <p class="text-blue-100 opacity-90">
                                Anda login sebagai <span class="font-bold bg-orange-500 px-2 py-1 rounded text-xs uppercase tracking-wider">{{ Auth::user()->role }}</span>
                            </p>

                            {{-- TAMPILKAN INFO JURUSAN (Jika Ada) --}}
                            @if(Auth::user()->program_studi && Auth::user()->jurusan)
                                <div class="hidden sm:block text-blue-400">|</div>
                                <div class="inline-flex items-center text-blue-100 bg-blue-800 bg-opacity-40 px-3 py-1 rounded-lg border border-blue-600">
                                    <svg class="w-4 h-4 text-orange-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    <span class="font-semibold text-sm">
                                        {{ Auth::user()->program_studi }} - {{ Auth::user()->jurusan }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- JAM REALTIME (Tanpa Detik) --}}
                    <div class="mt-4 md:mt-0 text-right">
                        <div class="text-4xl font-bold tracking-widest font-mono" id="realtime-clock">--:--</div>
                        <div class="text-blue-200 text-sm font-medium" id="realtime-date">Loading tanggal...</div>
                    </div>
                </div>
                
                {{-- Decorative Circle --}}
                <div class="absolute right-0 top-0 h-64 w-64 bg-white opacity-10 rounded-full -mr-16 -mt-16 z-0"></div>
                <div class="absolute right-20 bottom-0 h-32 w-32 bg-orange-500 opacity-20 rounded-full z-0"></div>
            </div>
            
            {{-- ================= TAMPILAN KHUSUS KAPRODI (BARU) ================= --}}
            @if(Auth::user()->role == 'kaprodi')
            <div class="mb-8">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-gray-800 border-l-4 border-orange-500 pl-3">
                        Monitoring Program Studi
                    </h3>
                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded border border-blue-400">
                        {{ Auth::user()->jurusan }}
                    </span>
                </div>
                
                {{-- Kartu Statistik Kaprodi --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <!-- Total Mahasiswa -->
                    <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-blue-900 flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Mahasiswa Aktif</p>
                            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data['total_mhs_prodi'] }}</p>
                            <p class="text-xs text-gray-400 mt-1">Total di jurusan ini</p>
                        </div>
                        <div class="bg-blue-50 p-3 rounded-full text-blue-900">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                    </div>

                    <!-- Total Prestasi -->
                    <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-orange-500 flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Total Prestasi</p>
                            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data['prestasi_prodi'] }}</p>
                            <p class="text-xs text-gray-400 mt-1">Akumulasi prestasi</p>
                        </div>
                        <div class="bg-orange-50 p-3 rounded-full text-orange-600">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                        </div>
                    </div>

                    <!-- Prestasi Pending -->
                    <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-green-500 flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Menunggu Validasi</p>
                            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data['prestasi_pending'] }}</p>
                            <p class="text-xs text-gray-400 mt-1">Perlu dicek Dosen/Admin</p>
                        </div>
                        <div class="bg-green-50 p-3 rounded-full text-green-600">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                </div>

                {{-- Tabel Daftar Mahasiswa di Jurusan Ini --}}
                <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl border border-gray-100">
                    <div class="px-6 py-4 border-b border-gray-100 bg-blue-50 flex justify-between items-center">
                        <h4 class="font-bold text-blue-900">Daftar Mahasiswa {{ Auth::user()->jurusan }}</h4>
                        <span class="text-xs text-gray-500 bg-white px-2 py-1 rounded border">10 Data Terbaru</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Mahasiswa</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">NIM</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Dosen Wali</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($data['list_mahasiswa'] as $mhs)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-800">{{ $mhs->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-600 font-mono text-sm">{{ $mhs->identity_number }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-600 text-sm">{{ $mhs->email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($mhs->dosenWali)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ $mhs->dosenWali->name }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Belum Ada
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-10 h-10 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                            <p>Belum ada mahasiswa terdaftar di jurusan ini.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            {{-- TAMPILAN KHUSUS ADMIN --}}
            @if(Auth::user()->role == 'admin')
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Card Dosen -->
                <a href="{{ route('users.index', ['role' => 'dosen']) }}" class="block bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-900 flex items-center justify-between hover:shadow-xl hover:-translate-y-1 transition transform duration-200 cursor-pointer group">
                    <div>
                        <p class="text-gray-500 text-sm font-medium group-hover:text-blue-900 transition">Total Dosen</p>
                        <p class="text-3xl font-bold text-gray-800 group-hover:text-blue-700 transition">{{ $data['total_dosen'] }}</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full text-blue-900 group-hover:bg-blue-200 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                </a>

                <!-- Card Mahasiswa -->
                <a href="{{ route('users.index', ['role' => 'mahasiswa']) }}" class="block bg-white rounded-xl shadow-md p-6 border-l-4 border-orange-500 flex items-center justify-between hover:shadow-xl hover:-translate-y-1 transition transform duration-200 cursor-pointer group">
                    <div>
                        <p class="text-gray-500 text-sm font-medium group-hover:text-orange-600 transition">Total Mahasiswa</p>
                        <p class="text-3xl font-bold text-gray-800 group-hover:text-orange-500 transition">{{ $data['total_mhs'] }}</p>
                    </div>
                    <div class="bg-orange-100 p-3 rounded-full text-orange-600 group-hover:bg-orange-200 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                </a>

                <!-- Card Orang Tua -->
                <a href="{{ route('users.index', ['role' => 'orang_tua']) }}" class="block bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500 flex items-center justify-between hover:shadow-xl hover:-translate-y-1 transition transform duration-200 cursor-pointer group">
                    <div>
                        <p class="text-gray-500 text-sm font-medium group-hover:text-purple-600 transition">Total Orang Tua</p>
                        <p class="text-3xl font-bold text-gray-800 group-hover:text-purple-500 transition">{{ $data['total_ortu'] }}</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full text-purple-600 group-hover:bg-purple-200 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                </a>

                <!-- Card Bimbingan -->
                <a href="{{ route('bimbingan.index') }}" class="block bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500 flex items-center justify-between hover:shadow-xl hover:-translate-y-1 transition transform duration-200 cursor-pointer group">
                    <div>
                        <p class="text-gray-500 text-sm font-medium group-hover:text-green-600 transition">Bimbingan Pending</p>
                        <p class="text-3xl font-bold text-gray-800 group-hover:text-green-500 transition">{{ $data['bimbingan_pending'] }}</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full text-green-600 group-hover:bg-green-200 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                </a>
            </div>
            @endif

            {{-- TAMPILAN KHUSUS DOSEN --}}
            @if(Auth::user()->role == 'dosen')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-blue-900">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        Notifikasi & Tugas
                    </h3>
                    <div class="space-y-3">
                        <a href="{{ route('bimbingan.index') }}" class="flex justify-between items-center p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition cursor-pointer group">
                            <span class="text-gray-700 font-medium group-hover:text-blue-900">Permintaan Bimbingan Baru</span>
                            <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-xs font-bold group-hover:bg-blue-700">{{ $data['request_bimbingan'] }}</span>
                        </a>
                        <a href="{{ route('prestasi.index') }}" class="flex justify-between items-center p-3 bg-orange-50 rounded-lg hover:bg-orange-100 transition cursor-pointer group">
                            <span class="text-gray-700 font-medium group-hover:text-orange-900">Validasi Prestasi Pending</span>
                            <span class="bg-orange-500 text-white px-3 py-1 rounded-full text-xs font-bold group-hover:bg-orange-600">{{ $data['request_prestasi'] }}</span>
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-orange-500">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            Jadwal Hari Ini
                        </h3>
                        <a href="{{ route('bimbingan.index') }}" class="text-xs text-blue-600 hover:text-blue-800 font-bold underline">Lihat Semua</a>
                    </div>
                    
                    <div class="space-y-2">
                        @forelse($data['jadwal_hari_ini'] as $jadwal)
                            <a href="{{ route('bimbingan.show', $jadwal->id) }}" class="flex items-center justify-between p-3 border border-gray-100 rounded-lg hover:bg-gray-50 transition cursor-pointer group">
                                <div>
                                    <p class="font-bold text-gray-800 group-hover:text-blue-900">{{ $jadwal->mahasiswa->name }}</p>
                                    <p class="text-xs text-gray-500">{{ strtoupper($jadwal->tipe) }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="block text-lg font-bold text-blue-900 group-hover:text-orange-500">
                                        {{ $jadwal->jadwal_bimbingan->setTimezone('Asia/Jakarta')->format('H:i') }}
                                    </span>
                                    <span class="text-xs text-gray-400">WIB</span>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-6 text-gray-400">
                                <p>Tidak ada jadwal bimbingan hari ini.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- TABEL MAHASISWA BIMBINGAN --}}
                <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-green-500 col-span-1 md:col-span-2">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Mahasiswa Bimbingan Anda
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Mahasiswa</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">NIM</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Prodi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($data['mahasiswa_bimbingan'] ?? [] as $mhs)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-800">{{ $mhs->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-600 font-mono text-sm">{{ $mhs->identity_number }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-600 text-sm">{{ $mhs->email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-600 text-sm">
                                        {{ $mhs->program_studi ?? '-' }} - {{ $mhs->jurusan ?? '-' }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-10 h-10 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                            <p>Belum ada mahasiswa bimbingan.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            {{-- TAMPILAN KHUSUS MAHASISWA --}}
            @if(Auth::user()->role == 'mahasiswa')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-blue-900 relative overflow-hidden hover:shadow-lg transition">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Jadwal Bimbingan Terdekat</h3>
                    @if($data['jadwal_saya'])
                        <a href="{{ route('bimbingan.show', $data['jadwal_saya']->id) }}" class="block text-center py-4 group cursor-pointer">
                            <span class="block text-4xl font-bold text-blue-900 mb-1 group-hover:text-orange-500 transition">
                                {{ $data['jadwal_saya']->jadwal_bimbingan->setTimezone('Asia/Jakarta')->format('d') }}
                            </span>
                            <span class="block text-xl text-orange-500 font-medium uppercase mb-2">
                                {{ $data['jadwal_saya']->jadwal_bimbingan->setTimezone('Asia/Jakarta')->format('F Y') }}
                            </span>
                            <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-bold group-hover:bg-blue-200">
                                {{ $data['jadwal_saya']->jadwal_bimbingan->setTimezone('Asia/Jakarta')->format('H:i') }} WIB
                            </span>
                            <p class="mt-4 text-gray-600 text-sm">Klik untuk detail</p>
                        </a>
                    @else
                        <div class="flex flex-col items-center justify-center h-40 text-gray-400">
                            <svg class="w-12 h-12 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <p>Belum ada jadwal disetujui.</p>
                            <a href="{{ route('bimbingan.create') }}" class="mt-2 text-blue-600 hover:underline text-sm font-bold">Ajukan Sekarang</a>
                        </div>
                    @endif
                </div>

                <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-orange-500">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Ringkasan Aktivitas</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('bimbingan.index') }}" class="bg-gray-50 p-4 rounded-lg text-center hover:bg-gray-100 transition cursor-pointer group">
                            <p class="text-gray-500 text-xs uppercase tracking-wide group-hover:text-blue-900">Total Bimbingan</p>
                            <p class="text-2xl font-bold text-gray-800 group-hover:text-orange-500">{{ $data['riwayat_count'] }}</p>
                        </a>
                        <div class="bg-gray-50 p-4 rounded-lg text-center">
                            <p class="text-gray-500 text-xs uppercase tracking-wide">Status Dosen</p>
                            @if(Auth::user()->dosen_wali_id)
                                <p class="text-sm font-bold text-green-600 mt-1">Terhubung</p>
                            @else
                                <p class="text-sm font-bold text-red-500 mt-1">Belum Ada</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- TAMPILAN KHUSUS ORANG TUA --}}
            @if(Auth::user()->role == 'orang_tua')
            <div class="bg-white overflow-hidden shadow-md sm:rounded-xl p-6 border-t-4 border-blue-900">
                @if(isset($data['anak']))
                    <div class="flex items-center justify-between border-b pb-4 mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">Monitoring Mahasiswa</h3>
                            <p class="text-blue-600 font-medium">
                                {{ $data['anak']->name }} ({{ $data['anak']->identity_number }})
                                @if($data['anak']->program_studi)
                                    <span class="text-xs text-gray-500 block">{{ $data['anak']->program_studi }} - {{ $data['anak']->jurusan }}</span>
                                @endif
                            </p>
                        </div>
                        <div class="bg-blue-100 p-2 rounded-full">
                            <svg class="w-6 h-6 text-blue-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Kartu Prestasi (Orange) -->
                        <a href="{{ route('prestasi.index') }}" class="bg-gradient-to-br from-orange-500 to-red-500 p-6 rounded-xl text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-bold opacity-90">Total Prestasi</h4>
                                    <p class="text-xs opacity-75">Klik untuk detail</p>
                                </div>
                            </div>
                            <p class="text-4xl font-bold mt-4">{{ $data['total_prestasi'] }}</p>
                        </a>

                        <!-- Kartu Bimbingan Terakhir -->
                        <a href="{{ route('bimbingan.index') }}" class="bg-white border border-gray-200 p-6 rounded-xl shadow-sm hover:shadow-md transition cursor-pointer group">
                            <h4 class="font-bold text-gray-700 mb-2 group-hover:text-blue-900">Bimbingan Terakhir</h4>
                            @if($data['bimbingan_terakhir'])
                                <div class="text-sm">
                                    <p class="mb-1"><span class="text-gray-500">Tanggal:</span> <span class="font-bold">{{ $data['bimbingan_terakhir']->jadwal_bimbingan->setTimezone('Asia/Jakarta')->format('d M Y') }}</span></p>
                                    <p class="mb-2"><span class="text-gray-500">Status:</span> <span class="px-2 py-0.5 bg-green-100 text-green-800 rounded-full text-xs font-bold">Selesai</span></p>
                                    <div class="bg-gray-50 p-3 rounded text-gray-600 italic border-l-2 border-blue-500 text-xs group-hover:bg-blue-50">
                                        "{{ Str::limit($data['bimbingan_terakhir']->solusi, 80) }}"
                                    </div>
                                </div>
                            @else
                                <p class="text-sm text-gray-500 mt-2">Belum ada data bimbingan selesai.</p>
                            @endif
                        </a>
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <p>Data anak tidak ditemukan. Hubungi Admin untuk menghubungkan akun.</p>
                    </div>
                @endif
            </div>
            @endif

        </div>
    </div>

    {{-- SCRIPT JAM DIGITAL REAL-TIME --}}
    <script>
        function updateClock() {
            const now = new Date();
            // Format: Jam:Menit (Tanpa Detik)
            const timeOptions = { hour: '2-digit', minute: '2-digit', hour12: false };
            const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            
            const timeString = now.toLocaleTimeString('id-ID', timeOptions);
            const dateString = now.toLocaleDateString('id-ID', dateOptions);

            document.getElementById('realtime-clock').textContent = timeString + ' WIB';
            document.getElementById('realtime-date').textContent = dateString;
        }

        setInterval(updateClock, 1000);
        updateClock();
    </script>
</x-app-layout>