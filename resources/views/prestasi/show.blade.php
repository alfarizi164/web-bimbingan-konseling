<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-blue-900 leading-tight flex items-center gap-2">
            <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            {{ __('Detail Prestasi Mahasiswa') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Alert Error Validasi --}}
            @if ($errors->any())
                <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm">
                    <p class="font-bold">Gagal!</p>
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- KARTU UTAMA --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border-t-4 border-blue-900">
                <div class="p-6 sm:p-8">
                    
                    {{-- HEADER: JUDUL & STATUS --}}
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 border-b border-gray-100 pb-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">{{ $prestasi->judul }}</h3>
                            <p class="text-sm text-gray-500 mt-1">Diajukan oleh: <span class="font-bold text-blue-900">{{ $prestasi->mahasiswa->name }}</span> ({{ $prestasi->mahasiswa->identity_number }})</p>
                            <p class="text-xs text-gray-400">Tanggal Upload: {{ $prestasi->created_at->format('d F Y, H:i') }} WIB</p>
                        </div>
                        <div class="mt-4 md:mt-0">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'approved' => 'bg-green-100 text-green-800 border-green-200',
                                    'rejected' => 'bg-red-100 text-red-800 border-red-200',
                                ];
                            @endphp
                            <span class="px-4 py-2 rounded-full text-sm font-bold border {{ $statusColors[$prestasi->status] ?? 'bg-gray-100' }}">
                                {{ ucfirst($prestasi->status) }}
                            </span>
                        </div>
                    </div>

                    {{-- ALASAN PENOLAKAN (Jika Ada) --}}
                    @if($prestasi->status == 'rejected' && $prestasi->alasan_penolakan)
                        <div class="mb-8 bg-red-50 border border-red-200 rounded-lg p-4">
                            <h4 class="font-bold text-red-800 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Alasan Penolakan:
                            </h4>
                            <p class="text-red-700 mt-1 pl-7">{{ $prestasi->alasan_penolakan }}</p>
                        </div>
                    @endif

                    {{-- DESKRIPSI --}}
                    <div class="mb-8">
                        <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-2">Deskripsi Lengkap</h4>
                        <div class="bg-gray-50 p-4 rounded-lg text-gray-700 leading-relaxed border border-gray-100">
                            {{ $prestasi->deskripsi }}
                        </div>
                    </div>

                    {{-- FILE BUKTI --}}
                    <div class="mb-8">
                        <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-3">Bukti Dokumen / Foto</h4>
                        
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-4 flex flex-col items-center justify-center bg-gray-50">
                            @php
                                $extension = pathinfo($prestasi->file_bukti, PATHINFO_EXTENSION);
                                $fileUrl = Storage::url($prestasi->file_bukti);
                            @endphp

                            @if(in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']))
                                <img src="{{ $fileUrl }}" alt="Bukti Prestasi" class="max-h-96 rounded-lg shadow-md hover:scale-105 transition transform duration-300 cursor-pointer" onclick="window.open(this.src)">
                                <p class="text-xs text-gray-400 mt-2">Klik gambar untuk memperbesar</p>
                            @elseif(strtolower($extension) == 'pdf')
                                <div class="text-center">
                                    <svg class="w-16 h-16 text-red-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                    <p class="text-gray-700 font-bold mb-2">Dokumen PDF</p>
                                    <a href="{{ $fileUrl }}" target="_blank" class="text-blue-600 hover:underline text-sm font-bold">Lihat / Download PDF</a>
                                </div>
                            @else
                                <div class="text-center">
                                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <a href="{{ $fileUrl }}" target="_blank" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">Download File</a>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- TOMBOL AKSI (VALIDASI) UNTUK DOSEN/ADMIN --}}
                    @if(in_array(Auth::user()->role, ['dosen', 'admin']) && $prestasi->status == 'pending')
                        <div class="border-t pt-6" x-data="{ showReject: false }">
                            <p class="mb-3 font-bold text-gray-700">Tindakan:</p>
                            <div class="flex gap-3">
                                {{-- Tombol Validasi (Langsung) --}}
                                <form action="{{ route('prestasi.update', $prestasi->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <button name="status" value="approved" class="bg-blue-900 text-white px-5 py-2 rounded-lg font-bold hover:bg-orange-500 transition shadow-md flex items-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Validasi (Terima)
                                    </button>
                                </form>

                                {{-- Tombol Tolak (Buka Form) --}}
                                <button type="button" onclick="toggleRejectForm()" class="bg-white border border-red-300 text-red-700 px-5 py-2 rounded-lg font-bold hover:bg-red-50 transition shadow-sm flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    Tolak
                                </button>
                            </div>

                            {{-- Form Alasan Penolakan (Hidden) --}}
                            <div id="rejectForm" class="mt-4 bg-red-50 p-4 rounded-lg border border-red-200" style="display: none;">
                                <form action="{{ route('prestasi.update', $prestasi->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <label class="block text-red-800 font-bold mb-2">Alasan Penolakan (Wajib Diisi):</label>
                                    <textarea name="alasan_penolakan" class="w-full border-red-300 rounded-md focus:ring-red-500 focus:border-red-500" rows="3" placeholder="Contoh: Bukti sertifikat buram / Tingkatan lomba tidak sesuai." required></textarea>
                                    
                                    <div class="mt-3 flex justify-end gap-2">
                                        <button type="button" onclick="toggleRejectForm()" class="text-gray-600 hover:text-gray-800 px-3 py-1 text-sm font-bold">Batal</button>
                                        <button name="status" value="rejected" class="bg-red-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-red-700 shadow-sm text-sm">
                                            Kirim Penolakan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    <div class="mt-6">
                        <a href="{{ route('prestasi.index') }}" class="text-gray-500 hover:text-blue-900 font-bold flex items-center gap-1 text-sm">
                            &larr; Kembali ke Daftar
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Script Toggle Form --}}
    <script>
        function toggleRejectForm() {
            var form = document.getElementById('rejectForm');
            if (form.style.display === "none") {
                form.style.display = "block";
            } else {
                form.style.display = "none";
            }
        }
    </script>
</x-app-layout>