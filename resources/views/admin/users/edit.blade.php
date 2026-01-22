<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-900 leading-tight">
            Edit Pengguna: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-t-4 border-blue-900">
                
                {{-- Tampilkan Error Validasi --}}
                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf @method('PUT')
                    
                    {{-- Nama Lengkap --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border border-gray-300 rounded p-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full border border-gray-300 rounded p-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    {{-- Grid untuk Role dan Status --}}
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        {{-- Role --}}
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Role</label>
                            <select name="role" id="roleSelect" class="w-full border border-gray-300 rounded p-2 bg-white" onchange="toggleFormInputs()">
                                <option value="mahasiswa" {{ $user->role == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                                <option value="dosen" {{ $user->role == 'dosen' ? 'selected' : '' }}>Dosen Wali</option>
                                <option value="kaprodi" {{ $user->role == 'kaprodi' ? 'selected' : '' }}>Kaprodi</option>
                                <option value="orang_tua" {{ $user->role == 'orang_tua' ? 'selected' : '' }}>Orang Tua</option>
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>

                        {{-- Status (Aktif/Alumni) --}}
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Status Akun</label>
                            <select name="status" class="w-full border border-gray-300 rounded p-2 bg-white font-bold {{ $user->status == 'alumni' ? 'text-red-600' : 'text-green-600' }}">
                                <option value="aktif" {{ $user->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="alumni" {{ $user->status == 'alumni' ? 'selected' : '' }}>Alumni / Non-Aktif</option>
                            </select>
                            <p class="text-[10px] text-gray-500 mt-1">Status 'Alumni' menyembunyikan data dari statistik.</p>
                        </div>
                    </div>

                    {{-- SECTION AKADEMIK (Hanya Dosen, Kaprodi & Mahasiswa) --}}
                    <div id="akademikContainer">
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Program Studi (Jenjang)</label>
                            <select name="program_studi" id="prodiSelect" class="w-full border border-gray-300 rounded p-2 bg-white" onchange="updateJurusanOptions()">
                                <option value="">-- Pilih Jenjang --</option>
                                <option value="D3" {{ $user->program_studi == 'D3' ? 'selected' : '' }}>Diploma 3 (D3)</option>
                                <option value="D4" {{ $user->program_studi == 'D4' ? 'selected' : '' }}>Diploma 4 (D4)</option>
                                <option value="S1" {{ $user->program_studi == 'S1' ? 'selected' : '' }}>Sarjana (S1)</option>
                                <option value="S2" {{ $user->program_studi == 'S2' ? 'selected' : '' }}>Magister (S2)</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Jurusan</label>
                            {{-- Atribut data-selected digunakan JS untuk memilih otomatis --}}
                            <select name="jurusan" id="jurusanSelect" data-selected="{{ $user->jurusan }}" class="w-full border border-gray-300 rounded p-2 bg-white">
                                <option value="">-- Pilih Jenjang Terlebih Dahulu --</option>
                            </select>
                        </div>
                    </div>

                    {{-- DROPDOWN KHUSUS MAHASISWA (Pilih Dosen Wali) --}}
                    <div class="mb-4 bg-blue-50 p-4 rounded border border-blue-200" id="dosenWaliContainer" style="display: none;">
                        <label class="block text-blue-800 font-bold mb-2">Pilih Dosen Wali</label>
                        <select name="dosen_wali_id" class="w-full border border-gray-300 rounded p-2">
                            <option value="">-- Pilih Dosen --</option>
                            @foreach($dosens as $dosen)
                                <option value="{{ $dosen->id }}" {{ $user->dosen_wali_id == $dosen->id ? 'selected' : '' }}>
                                    {{ $dosen->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- DROPDOWN KHUSUS ORANG TUA (Pilih Anak) --}}
                    <div class="mb-4 bg-orange-50 p-4 rounded border border-orange-200" id="anakContainer" style="display: none;">
                        <label class="block text-orange-800 font-bold mb-2">Hubungkan dengan Mahasiswa (Anak)</label>
                        <select name="anak_id" class="w-full border border-gray-300 rounded p-2">
                            <option value="">-- Pilih Mahasiswa --</option>
                            @foreach($mahasiswas as $mhs)
                                <option value="{{ $mhs->id }}" {{ ($currentAnak && $currentAnak->id == $mhs->id) ? 'selected' : '' }}>
                                    {{ $mhs->name }} ({{ $mhs->identity_number }})
                                </option>
                            @endforeach
                        </select>
                        @if($currentAnak)
                            <p class="text-xs text-green-600 mt-1 font-bold">Saat ini terhubung dengan: {{ $currentAnak->name }}</p>
                        @else
                            <p class="text-xs text-red-500 mt-1">Belum terhubung dengan mahasiswa manapun.</p>
                        @endif
                    </div>

                    {{-- ID (NIM/NIP) --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">ID (NIM / NIP / NIDN)</label>
                        <input type="text" name="identity_number" value="{{ old('identity_number', $user->identity_number) }}" class="w-full border border-gray-300 rounded p-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    {{-- Password --}}
                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Ganti Password (Opsional)</label>
                        <input type="password" name="password" class="w-full border border-gray-300 rounded p-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Biarkan kosong jika tidak ingin ubah">
                        <p class="text-xs text-gray-500 mt-1">Isi hanya jika ingin mereset password user ini.</p>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('users.index') }}" class="text-gray-600 hover:text-gray-900 font-bold px-4">Batal</a>
                        <button type="submit" class="bg-yellow-500 text-white px-6 py-2 rounded-lg font-bold hover:bg-yellow-600 shadow transition duration-200">
                            Update Data
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- SCRIPT JAVASCRIPT --}}
    <script>
        // Data Jurusan ULBI
        const jurusanData = {
            'D3': [
                'D3 Administrasi Logistik', 
                'D3 Manajemen Pemasaran', 
                'D3 Teknik Informatika', 
                'D3 Akuntansi', 
                'D3 Manajemen Informatika'
            ],
            'D4': [
                'D4 Teknik Informatika', 
                'D4 Akuntansi Keuangan', 
                'D4 Manajemen Perusahaan', 
                'D4 Logistik Bisnis', 
                'D4 Logistik Niaga/E-Commerce Logistics'
            ],
            'S1': [
                'S1 Bisnis Digital', 
                'S1 Manajemen Rekayasa', 
                'S1 Manajemen Logistik', 
                'S1 Sains Data', 
                'S1 Manajemen Transportasi'
            ],
            'S2': [
                'S2 Manajemen Logistik'
            ]
        };

        function updateJurusanOptions() {
            const prodi = document.getElementById('prodiSelect').value;
            const jurusanSelect = document.getElementById('jurusanSelect');
            const selectedJurusan = jurusanSelect.getAttribute('data-selected'); // Ambil nilai lama
            
            // Kosongkan opsi lama
            jurusanSelect.innerHTML = '<option value="">-- Pilih Jurusan --</option>';

            if (prodi && jurusanData[prodi]) {
                jurusanData[prodi].forEach(function(jurusan) {
                    const option = document.createElement('option');
                    option.value = jurusan;
                    option.text = jurusan;
                    
                    // Pilih otomatis jika sama dengan data di database
                    if (jurusan === selectedJurusan) {
                        option.selected = true;
                    }
                    
                    jurusanSelect.appendChild(option);
                });
            }
        }

        function toggleFormInputs() {
            const role = document.getElementById('roleSelect').value;
            const akademikContainer = document.getElementById('akademikContainer');
            const dosenContainer = document.getElementById('dosenWaliContainer');
            const anakContainer = document.getElementById('anakContainer');

            // Reset tampilan
            dosenContainer.style.display = 'none';
            anakContainer.style.display = 'none';
            akademikContainer.style.display = 'none';

            // Tampilkan sesuai role
            if (role === 'mahasiswa') {
                dosenContainer.style.display = 'block';
                akademikContainer.style.display = 'block';
            } else if (role === 'dosen' || role === 'kaprodi') {
                akademikContainer.style.display = 'block';
            } else if (role === 'orang_tua') {
                anakContainer.style.display = 'block';
            }
        }
        
        // Jalankan fungsi saat halaman baru dibuka
        document.addEventListener('DOMContentLoaded', function() {
            toggleFormInputs();
            updateJurusanOptions(); // Load jurusan saat halaman dibuka
        });
    </script>
</x-app-layout>