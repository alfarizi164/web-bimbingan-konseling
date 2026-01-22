<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-blue-900 leading-tight flex items-center gap-2">
                <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                {{ __('Kelola Pengguna (Admin Panel)') }}
            </h2>
            <a href="{{ route('users.create') }}" class="bg-blue-900 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-orange-500 shadow transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah User Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Pesan Info Filter (Muncul jika sedang filter mahasiswa per dosen) --}}
            @if(session('info'))
                <div class="mb-4 bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 rounded shadow-sm relative flex justify-between items-center">
                    <div>
                        <span class="font-bold">Info:</span> {{ session('info') }}
                    </div>
                    <a href="{{ route('users.index') }}" class="text-sm font-bold underline hover:text-blue-900">Reset Filter</a>
                </div>
            @endif

            {{-- Pesan Sukses --}}
            @if(session('success'))
                <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm relative">
                    <span class="font-bold">Berhasil!</span> {{ session('success') }}
                </div>
            @endif
            
            {{-- Pesan Error --}}
            @if(session('error'))
                <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm relative">
                    <span class="font-bold">Error!</span> {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border-t-4 border-orange-500">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-blue-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-blue-800 uppercase tracking-wider">Nama Lengkap</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-blue-800 uppercase tracking-wider">Akademik (Prodi/Jurusan)</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-blue-800 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-blue-800 uppercase tracking-wider">Role</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-blue-800 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach($users as $user)
                            <tr class="hover:bg-gray-50 transition {{ $user->status == 'alumni' ? 'bg-gray-50' : '' }}">
                                {{-- Nama & Email --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-900">{{ $user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $user->email }}</div>
                                </td>
                                
                                {{-- Akademik --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($user->program_studi || $user->jurusan)
                                        <div class="flex flex-col">
                                            <span class="text-xs font-bold text-blue-700 bg-blue-100 px-2 py-0.5 rounded-full w-fit mb-1">
                                                {{ $user->program_studi ?? '-' }}
                                            </span>
                                            <span class="text-xs text-gray-600 font-medium truncate max-w-xs" title="{{ $user->jurusan }}">
                                                {{ Str::limit($user->jurusan, 25) ?? '-' }}
                                            </span>
                                            <span class="text-[10px] text-gray-400 font-mono mt-1">{{ $user->identity_number ?? '' }}</span>
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Non-Akademik</span>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($user->status == 'aktif')
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-200 text-gray-600">
                                            Alumni / Non-Aktif
                                        </span>
                                    @endif
                                </td>
                                
                                {{-- Role --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase
                                        {{ $user->role == 'admin' ? 'bg-red-100 text-red-800 border border-red-200' : 
                                          ($user->role == 'dosen' ? 'bg-blue-100 text-blue-800 border border-blue-200' : 
                                          ($user->role == 'kaprodi' ? 'bg-purple-100 text-purple-800 border border-purple-200' :
                                          ($user->role == 'mahasiswa' ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-yellow-100 text-yellow-800 border border-yellow-200'))) }}">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                
                                {{-- Aksi --}}
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    <div class="flex item-center justify-center gap-2">
                                        
                                        {{-- TOMBOL LIHAT MAHASISWA BIMBINGAN (HANYA UNTUK DOSEN) --}}
                                        @if($user->role == 'dosen')
                                            <a href="{{ route('users.index', ['dosen_wali' => $user->id]) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-700 hover:bg-blue-200 transition shadow-sm" title="Lihat Mahasiswa Bimbingan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                            </a>
                                        @endif

                                        {{-- Edit --}}
                                        <a href="{{ route('users.edit', $user->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-yellow-100 text-yellow-700 hover:bg-yellow-200 transition shadow-sm" title="Edit Data">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </a>
                                        
                                        {{-- Hapus --}}
                                        @if($user->id != Auth::id())
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('PERINGATAN: Menghapus user ini akan menghapus semua data terkait. Yakin?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-red-100 text-red-700 hover:bg-red-200 transition shadow-sm" title="Hapus Permanen">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>