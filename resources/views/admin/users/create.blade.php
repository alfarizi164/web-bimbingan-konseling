<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-900 leading-tight">
            {{ __('Tambah Pengguna Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-t-4 border-orange-500">
                
                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-gray-300 rounded p-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-gray-300 rounded p-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Role (Hak Akses)</label>
                        <select name="role" id="roleSelect" class="w-full border border-gray-300 rounded p-2 bg-white focus:ring-blue-500 focus:border-blue-500" onchange="toggleFormInputs()">
                            <option value="mahasiswa">Mahasiswa</option>
                            <option value="dosen">Dosen Wali</option>
                            <option value="kaprodi">Kaprodi (Ketua Prodi)</option>
                            <option value="orang_tua">Orang Tua</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    {{-- FORM AKADEMIK (Muncul untuk Mahasiswa, Dosen, Kaprodi) --}}
                    <div id="akademikContainer">
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Program Studi (Jenjang)</label>
                            <select name="program_studi" id="prodiSelect" class="w-full border border-gray-300 rounded p-2 bg-white" onchange="updateJurusanOptions()">
                                <option value="">-- Pilih Jenjang --</option>
                                <option value="D3">Diploma 3 (D3)</option>
                                <option value="D4">Diploma 4 (D4)</option>
                                <option value="S1">Sarjana (S1)</option>
                                <option value="S2">Magister (S2)</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Jurusan</label>
                            <select name="jurusan" id="jurusanSelect" class="w-full border border-gray-300 rounded p-2 bg-white">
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
                                <option value="{{ $dosen->id }}">{{ $dosen->name }}</option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Wajib dipilih agar mahasiswa bisa melakukan bimbingan.</p>
                    </div>

                    {{-- DROPDOWN KHUSUS ORANG TUA (Pilih Anak) --}}
                    <div class="mb-4 bg-orange-50 p-4 rounded border border-orange-200" id="anakContainer" style="display: none;">
                        <label class="block text-orange-800 font-bold mb-2">Hubungkan dengan Mahasiswa (Anak)</label>
                        <select name="anak_id" class="w-full border border-gray-300 rounded p-2">
                            <option value="">-- Pilih Mahasiswa --</option>
                            @foreach($mahasiswas as $mhs)
                                <option value="{{ $mhs->id }}">{{ $mhs->name }} ({{ $mhs->identity_number }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">ID (NIM / NIP / NIDN)</label>
                        <input type="text" name="identity_number" value="{{ old('identity_number') }}" class="w-full border border-gray-300 rounded p-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Password</label>
                        <input type="password" name="password" required class="w-full border border-gray-300 rounded p-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Minimal 8 karakter">
                    </div>

                    <div class="flex items-center justify-end">
                        <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded-lg font-bold hover:bg-orange-500 shadow transition duration-200">
                            Simpan Pengguna
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        const jurusanData = {
            'D3': ['D3 Administrasi Logistik', 'D3 Manajemen Pemasaran', 'D3 Teknik Informatika', 'D3 Akuntansi', 'D3 Manajemen Informatika'],
            'D4': ['D4 Teknik Informatika', 'D4 Akuntansi Keuangan', 'D4 Manajemen Perusahaan', 'D4 Logistik Bisnis', 'D4 Logistik Niaga/E-Commerce Logistics'],
            'S1': ['S1 Bisnis Digital', 'S1 Manajemen Rekayasa', 'S1 Manajemen Logistik', 'S1 Sains Data', 'S1 Manajemen Transportasi'],
            'S2': ['S2 Manajemen Logistik']
        };

        function updateJurusanOptions() {
            const prodi = document.getElementById('prodiSelect').value;
            const jurusanSelect = document.getElementById('jurusanSelect');
            jurusanSelect.innerHTML = '<option value="">-- Pilih Jurusan --</option>';
            if (prodi && jurusanData[prodi]) {
                jurusanData[prodi].forEach(jurusan => {
                    const opt = document.createElement('option');
                    opt.value = jurusan;
                    opt.text = jurusan;
                    jurusanSelect.appendChild(opt);
                });
            }
        }

        function toggleFormInputs() {
            const role = document.getElementById('roleSelect').value;
            const akademikContainer = document.getElementById('akademikContainer');
            const dosenContainer = document.getElementById('dosenWaliContainer');
            const anakContainer = document.getElementById('anakContainer');

            dosenContainer.style.display = 'none';
            anakContainer.style.display = 'none';
            akademikContainer.style.display = 'none';

            // Logika Tampilan
            if (role === 'mahasiswa') {
                dosenContainer.style.display = 'block';
                akademikContainer.style.display = 'block';
            } else if (role === 'dosen' || role === 'kaprodi') {
                akademikContainer.style.display = 'block';
            } else if (role === 'orang_tua') {
                anakContainer.style.display = 'block';
            }
        }
        
        document.addEventListener('DOMContentLoaded', toggleFormInputs);
    </script>
</x-app-layout>