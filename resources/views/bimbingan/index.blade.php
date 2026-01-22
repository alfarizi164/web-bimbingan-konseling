<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-blue-900 leading-tight flex items-center gap-2">
            <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            {{ __('Daftar Bimbingan Konseling') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex justify-between items-center mb-6">
                {{-- Form Pencarian (Kecuali Orang Tua) --}}
                @if(Auth::user()->role != 'orang_tua')
                <form action="{{ route('bimbingan.index') }}" method="GET" class="flex items-center gap-2 w-full max-w-md">
                    <div class="relative w-full">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" class="block w-full p-2.5 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-blue-500 focus:border-blue-500" placeholder="Cari Nama Mahasiswa atau NIM...">
                    </div>
                    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2.5">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('bimbingan.index') }}" class="text-gray-600 hover:text-gray-800 font-medium text-sm underline px-2">Reset</a>
                    @endif
                </form>
                @else
                <div></div> {{-- Spacer --}}
                @endif

                {{-- Tombol Ajukan (Hanya Mahasiswa) --}}
                @if(Auth::user()->role == 'mahasiswa')
                <a href="{{ route('bimbingan.create') }}" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-blue-700 to-blue-900 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:from-blue-800 hover:to-blue-950 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg">
                    + Ajukan Jadwal Baru
                </a>
                @endif
            </div>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border-t-4 border-orange-500">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-blue-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-blue-800 uppercase tracking-wider">Tanggal & Waktu</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-blue-800 uppercase tracking-wider">Mahasiswa / Dosen</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-blue-800 uppercase tracking-wider">Tipe</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-blue-800 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-blue-800 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($bimbingans as $bim)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-900">{{ $bim->jadwal_bimbingan->format('d M Y') }}</div>
                                    <div class="text-xs text-gray-500">{{ $bim->jadwal_bimbingan->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 font-medium">
                                        @if(Auth::user()->role == 'dosen' || Auth::user()->role == 'kaprodi' || Auth::user()->role == 'admin')
                                            {{ $bim->mahasiswa->name }} <br>
                                            <span class="text-xs text-gray-500">{{ $bim->mahasiswa->identity_number }}</span>
                                        @else
                                            {{ $bim->dosen->name }}
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full {{ $bim->tipe == 'online' ? 'bg-purple-100 text-purple-800' : 'bg-pink-100 text-pink-800' }}">
                                        {{ strtoupper($bim->tipe) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @php
                                        $statusClasses = [
                                            'diajukan' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                            'disetujui' => 'bg-blue-100 text-blue-800 border-blue-200',
                                            'selesai' => 'bg-green-100 text-green-800 border-green-200',
                                            'ditolak' => 'bg-red-100 text-red-800 border-red-200',
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full {{ $statusClasses[$bim->status] ?? 'bg-gray-100' }}">
                                        {{ ucfirst($bim->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <a href="{{ route('bimbingan.show', $bim->id) }}" class="text-orange-600 hover:text-orange-900 font-bold hover:underline">Detail</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 00-2-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="mt-2 text-sm font-medium">Belum ada data bimbingan{{ request('search') ? ' yang sesuai pencarian' : '' }}.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>