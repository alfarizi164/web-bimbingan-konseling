<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-blue-900 leading-tight flex items-center gap-2">
            <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            Detail Bimbingan
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            {{-- ALERT ERROR (Jika ada error validasi) --}}
            @if ($errors->any())
                <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm">
                    <p class="font-bold">Perhatian!</p>
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- KARTU INFORMASI UTAMA --}}
            <div class="bg-white shadow-xl sm:rounded-xl border-t-4 border-blue-900 p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide font-bold">Mahasiswa</p>
                        <p class="font-bold text-lg text-gray-800">{{ $bimbingan->mahasiswa->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide font-bold">Dosen Wali</p>
                        <p class="font-bold text-lg text-gray-800">{{ $bimbingan->dosen->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide font-bold">Jadwal Pengajuan</p>
                        <p class="font-bold text-lg text-blue-600">{{ $bimbingan->jadwal_bimbingan->format('d F Y') }} <span class="text-sm text-gray-600">pukul {{ $bimbingan->jadwal_bimbingan->format('H:i') }} WIB</span></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide font-bold">Status Saat Ini</p>
                        @php
                            $statusClasses = [
                                'diajukan' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                'disetujui' => 'bg-blue-100 text-blue-800 border-blue-200',
                                'selesai' => 'bg-green-100 text-green-800 border-green-200',
                                'ditolak' => 'bg-red-100 text-red-800 border-red-200',
                            ];
                        @endphp
                        <span class="px-3 py-1 mt-1 inline-block rounded-full text-sm font-bold border {{ $statusClasses[$bimbingan->status] ?? 'bg-gray-100' }}">
                            {{ strtoupper($bimbingan->status) }}
                        </span>
                    </div>
                </div>

                {{-- TAMPILAN ALASAN PENOLAKAN (Jika Ditolak) --}}
                @if($bimbingan->status == 'ditolak' && $bimbingan->alasan_penolakan)
                    <div class="mt-6 bg-red-50 border border-red-200 rounded-lg p-4">
                        <h4 class="font-bold text-red-800 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Alasan Penolakan:
                        </h4>
                        <p class="text-red-700 mt-1 pl-7">{{ $bimbingan->alasan_penolakan }}</p>
                    </div>
                @endif

                {{-- AREA TOMBOL TINDAKAN (KHUSUS DOSEN JIKA STATUS DIAJUKAN) --}}
                @if(Auth::user()->role == 'dosen' && $bimbingan->status == 'diajukan')
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <p class="mb-3 font-bold text-gray-700">Tindakan Dosen:</p>
                    
                    <div class="flex gap-3">
                        {{-- Tombol Setuju --}}
                        <form action="{{ route('bimbingan.update', $bimbingan->id) }}" method="POST">
                            @csrf @method('PUT')
                            <button name="status_update" value="disetujui" class="bg-blue-600 text-white px-5 py-2 rounded-lg font-bold hover:bg-blue-700 shadow transition flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Setujui Jadwal
                            </button>
                        </form>

                        {{-- Tombol Tolak (Memunculkan Form) --}}
                        <button type="button" onclick="toggleRejectForm()" class="bg-red-100 text-red-700 border border-red-300 px-5 py-2 rounded-lg font-bold hover:bg-red-200 transition flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            Tolak Jadwal
                        </button>
                    </div>

                    {{-- Form Penolakan (Hidden by Default) --}}
                    <div id="rejectForm" class="mt-4 bg-red-50 p-4 rounded-lg border border-red-200" style="display: none;">
                        <form action="{{ route('bimbingan.update', $bimbingan->id) }}" method="POST">
                            @csrf @method('PUT')
                            
                            <label class="block text-red-800 font-bold mb-2">Alasan Penolakan (Wajib Diisi):</label>
                            <textarea name="alasan_penolakan" class="w-full border-red-300 rounded-md focus:ring-red-500 focus:border-red-500" rows="3" placeholder="Contoh: Saya sedang dinas luar kota, silakan ajukan tanggal lain." required></textarea>
                            
                            <div class="mt-3 flex justify-end gap-2">
                                <button type="button" onclick="toggleRejectForm()" class="text-gray-600 hover:text-gray-800 px-3 py-1">Batal</button>
                                <button name="status_update" value="ditolak" class="bg-red-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-red-700 shadow-sm text-sm">
                                    Kirim Penolakan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                @endif
            </div>

            {{-- AREA REKAM JEJAK (MEDICAL RECORD STYLE) --}}
            <div class="bg-white shadow-xl sm:rounded-xl border-t-4 border-orange-500 p-6">
                <h3 class="text-lg font-bold border-b pb-3 mb-4 text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Rekam Jejak Konsultasi
                </h3>

                @if($bimbingan->status == 'selesai')
                    {{-- JIKA SUDAH SELESAI --}}
                    <div class="space-y-4">
                        <div class="bg-orange-50 p-4 rounded-lg border border-orange-100">
                            <label class="font-bold text-orange-800 text-xs uppercase tracking-wide block mb-1">Permasalahan / Keluhan:</label>
                            <p class="text-gray-800">{{ $bimbingan->permasalahan }}</p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                            <label class="font-bold text-blue-800 text-xs uppercase tracking-wide block mb-1">Solusi / Saran Dosen:</label>
                            <p class="text-gray-800">{{ $bimbingan->solusi }}</p>
                        </div>
                    </div>
                
                @elseif(Auth::user()->role == 'dosen' && $bimbingan->status == 'disetujui')
                    {{-- JIKA SEDANG BERLANGSUNG --}}
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 mb-4">
                        <p class="text-sm text-blue-800">Sesi bimbingan sedang berlangsung. Silakan isi form di bawah ini setelah sesi selesai.</p>
                    </div>

                    <form action="{{ route('bimbingan.update', $bimbingan->id) }}" method="POST">
                        @csrf @method('PUT')
                        <input type="hidden" name="simpan_hasil" value="true">
                        
                        <div class="mb-4">
                            <label class="block font-bold text-gray-700 mb-2">Permasalahan Mahasiswa</label>
                            <textarea name="permasalahan" class="w-full border-gray-300 rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500" rows="4" placeholder="Catat keluhan mahasiswa..." required>{{ $bimbingan->permasalahan }}</textarea>
                        </div>
                        <div class="mb-6">
                            <label class="block font-bold text-gray-700 mb-2">Solusi / Saran</label>
                            <textarea name="solusi" class="w-full border-gray-300 rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500" rows="4" placeholder="Berikan saran..." required></textarea>
                        </div>
                        <button type="submit" class="w-full bg-blue-900 text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-800 shadow transition flex justify-center items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                            Simpan Rekam Jejak & Selesaikan Sesi
                        </button>
                    </form>

                @else
                    <div class="text-center py-8 text-gray-400">
                        <p class="italic">Rekam jejak belum tersedia.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- SCRIPT SEDERHANA UNTUK TOGGLE FORM (Tanpa Alpine.js) --}}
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