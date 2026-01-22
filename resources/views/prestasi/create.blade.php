<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-blue-900 leading-tight flex items-center gap-2">
            {{-- Ikon Piala/Prestasi --}}
            <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
            {{ __('Upload Prestasi Baru') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-t-4 border-blue-900">
                <div class="p-8">
                    
                    {{-- Tampilan Error jika Validasi Gagal --}}
                    @if ($errors->any())
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r shadow-sm">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-bold text-red-800">Gagal Upload</h3>
                                    <div class="mt-2 text-sm text-red-700">
                                        <ul class="list-disc pl-5 space-y-1">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('prestasi.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        {{-- Input Judul --}}
                        <div class="mb-6">
                            <label class="block text-gray-700 font-bold mb-2 text-sm uppercase tracking-wide">Judul Prestasi</label>
                            <input type="text" name="judul" value="{{ old('judul') }}" required 
                                   class="w-full border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition shadow-sm placeholder-gray-400" 
                                   placeholder="Contoh: Juara 1 Lomba Web Design Nasional">
                        </div>

                        {{-- Input Deskripsi --}}
                        <div class="mb-6">
                            <label class="block text-gray-700 font-bold mb-2 text-sm uppercase tracking-wide">Deskripsi Singkat</label>
                            <textarea name="deskripsi" class="w-full border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition shadow-sm placeholder-gray-400" rows="4" required placeholder="Jelaskan detail lomba, penyelenggara, dan tingkatan (Lokal/Nasional/Internasional)...">{{ old('deskripsi') }}</textarea>
                        </div>

                        {{-- Area Upload File yang Modern --}}
                        <div class="mb-8">
                            <label class="block text-gray-700 font-bold mb-2 text-sm uppercase tracking-wide">Upload Bukti (Sertifikat/Foto)</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-orange-400 transition bg-gray-50 group">
                                <div class="space-y-1 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-orange-500 transition" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex text-sm text-gray-600 justify-center">
                                        <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-orange-600 hover:text-orange-500 focus-within:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                                            <span class="px-2">Pilih file</span>
                                            <input id="file-upload" name="file_bukti" type="file" class="sr-only">
                                        </label>
                                        <p class="pl-1">atau drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500">
                                        PDF, JPG, PNG (Maksimal 2MB)
                                    </p>
                                </div>
                            </div>
                            {{-- Tempat menampilkan nama file yang dipilih --}}
                            <p class="text-sm text-blue-600 mt-2 font-medium italic" id="file-name-display"></p>
                        </div>

                        {{-- Tombol Simpan --}}
                        <div class="flex items-center justify-end border-t border-gray-200 pt-6">
                            <a href="{{ route('prestasi.index') }}" class="text-gray-500 hover:text-gray-700 font-bold mr-6 text-sm uppercase tracking-wide">Batal</a>
                            <button type="submit" class="w-full sm:w-auto bg-blue-900 text-white font-bold py-3 px-8 rounded-lg shadow-md hover:bg-blue-800 hover:shadow-xl transition duration-200 flex items-center justify-center gap-2 transform hover:-translate-y-0.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                Simpan & Upload
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    {{-- Script JavaScript Sederhana untuk Menampilkan Nama File saat dipilih --}}
    <script>
        document.getElementById('file-upload').addEventListener('change', function() {
            var fileName = this.files[0].name;
            var display = document.getElementById('file-name-display');
            display.textContent = 'File terpilih: ' + fileName;
            display.classList.add('animate-pulse'); // Efek kedip sedikit biar sadar sudah terpilih
        });
    </script>
</x-app-layout>