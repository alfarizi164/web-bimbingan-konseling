<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-blue-900 leading-tight flex items-center gap-2">
            <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
            {{ __('Data Prestasi Mahasiswa') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                {{-- Form Pencarian (Kecuali Orang Tua) --}}
                @if(Auth::user()->role != 'orang_tua')
                <form action="{{ route('prestasi.index') }}" method="GET" class="flex items-center gap-2 w-full max-w-md">
                    <div class="relative w-full">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" class="block w-full p-2.5 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-blue-500 focus:border-blue-500" placeholder="Cari Nama Mahasiswa atau Judul Prestasi...">
                    </div>
                    <button type="submit" class="text-white bg-blue-900 hover:bg-orange-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2.5 transition duration-200">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('prestasi.index') }}" class="text-gray-600 hover:text-orange-600 font-medium text-sm underline px-2 transition">Reset</a>
                    @endif
                </form>
                @else
                <div></div> {{-- Spacer --}}
                @endif

                {{-- Tombol Tambah (Khusus Mahasiswa) --}}
                @if(Auth::user()->role == 'mahasiswa')
                <a href="{{ route('prestasi.create') }}" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-blue-700 to-blue-900 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:from-blue-800 hover:to-blue-950 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg w-full md:w-auto justify-center">
                    + Upload Prestasi Baru
                </a>
                @endif
            </div>

            {{-- Pesan Sukses --}}
            @if(session('success'))
                <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border-t-4 border-orange-500">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-blue-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-blue-800 uppercase tracking-wider">Mahasiswa</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-blue-800 uppercase tracking-wider">Judul Prestasi</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-blue-800 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-blue-800 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($prestasis as $p)
                            <tr class="hover:bg-gray-50 transition group">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-900">{{ $p->mahasiswa->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $p->mahasiswa->identity_number }}</div>
                                    @if(Auth::user()->role == 'admin' || Auth::user()->role == 'kaprodi')
                                        <div class="text-[10px] text-gray-400 mt-1">{{ $p->mahasiswa->jurusan ?? '-' }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    {{-- LINK JUDUL KE DETAIL --}}
                                    <a href="{{ route('prestasi.show', $p->id) }}" class="text-sm font-bold text-blue-700 hover:text-orange-600 hover:underline block mb-1 transition">
                                        {{ $p->judul }}
                                    </a>
                                    <p class="text-xs text-gray-500 line-clamp-1">{{ Str::limit($p->deskripsi, 60) }}</p>
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                            'approved' => 'bg-green-100 text-green-800 border-green-200',
                                            'rejected' => 'bg-red-100 text-red-800 border-red-200',
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full border {{ $statusColors[$p->status] ?? 'bg-gray-100' }}">
                                        {{ ucfirst($p->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        {{-- Lihat Detail (Semua Role) --}}
                                        <a href="{{ route('prestasi.show', $p->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-700 hover:bg-blue-200 transition shadow-sm" title="Lihat Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </a>

                                        {{-- AKSI KHUSUS ADMIN: EDIT & HAPUS --}}
                                        @if(Auth::user()->role == 'admin')
                                            {{-- Edit --}}
                                            <a href="{{ route('prestasi.edit', $p->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-yellow-100 text-yellow-700 hover:bg-yellow-200 transition shadow-sm" title="Edit Data">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>
                                            
                                            {{-- Hapus --}}
                                            <form action="{{ route('prestasi.destroy', $p->id) }}" method="POST" onsubmit="return confirm('PERINGATAN: Yakin ingin menghapus data prestasi ini secara permanen?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-red-100 text-red-700 hover:bg-red-200 transition shadow-sm" title="Hapus Data">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                                    {{-- Pesan Jika Kosong (Tanpa Bintang) --}}
                                    <div class="flex flex-col items-center justify-center">
                                        <p class="text-sm font-medium italic text-gray-400">Belum ada prestasi{{ request('search') ? ' yang sesuai pencarian' : '' }}.</p>
                                    </div>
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