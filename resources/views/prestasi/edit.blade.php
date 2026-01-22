<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-blue-900 leading-tight flex items-center gap-2">
            <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
            Edit Prestasi: {{ $prestasi->judul }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-t-4 border-blue-900">
                <div class="p-8">
                    
                    @if ($errors->any())
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r shadow-sm">
                            <div class="flex">
                                <div class="ml-3">
                                    <h3 class="text-sm font-bold text-red-800">Gagal Update</h3>
                                    <ul class="list-disc pl-5 mt-2 text-sm text-red-700">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('prestasi.update', $prestasi->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        
                        {{-- Judul --}}
                        <div class="mb-6">
                            <label class="block text-gray-700 font-bold mb-2 text-sm uppercase tracking-wide">Judul Prestasi</label>
                            <input type="text" name="judul" value="{{ old('judul', $prestasi->judul) }}" required 
                                   class="w-full border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition shadow-sm">
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-6">
                            <label class="block text-gray-700 font-bold mb-2 text-sm uppercase tracking-wide">Deskripsi Singkat</label>
                            <textarea name="deskripsi" class="w-full border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition shadow-sm" rows="4" required>{{ old('deskripsi', $prestasi->deskripsi) }}</textarea>
                        </div>

                        {{-- Upload File Baru (Opsional) --}}
                        <div class="mb-8">
                            <label class="block text-gray-700 font-bold mb-2 text-sm uppercase tracking-wide">Ganti Bukti File (Opsional)</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 bg-gray-50">
                                <p class="text-xs text-gray-500 mb-2">File saat ini: <a href="{{ Storage::url($prestasi->file_bukti) }}" target="_blank" class="text-blue-600 hover:underline">Lihat File Lama</a></p>
                                <input type="file" name="file_bukti" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                <p class="text-xs text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengubah file.</p>
                            </div>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex items-center justify-end border-t border-gray-200 pt-6 gap-3">
                            <a href="{{ route('prestasi.index') }}" class="text-gray-500 hover:text-gray-700 font-bold text-sm uppercase tracking-wide px-4">Batal</a>
                            <button type="submit" class="bg-blue-900 text-white font-bold py-3 px-8 rounded-lg shadow-md hover:bg-blue-800 hover:shadow-xl transition duration-200">
                                Update Data
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>