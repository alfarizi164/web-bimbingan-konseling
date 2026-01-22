<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-gray-800">Buat Akun Baru</h2>
        <p class="text-gray-500 text-sm">Bergabunglah dengan civitas akademika.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-bold mb-2 text-sm uppercase tracking-wide">Nama Lengkap</label>
            <input id="name" class="block mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition" type="text" name="name" :value="old('name')" required autofocus placeholder="Masukkan nama lengkap" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mb-4">
            <label for="email" class="block text-gray-700 font-bold mb-2 text-sm uppercase tracking-wide">Email</label>
            <input id="email" class="block mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition" type="email" name="email" :value="old('email')" required placeholder="email@contoh.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Role Selection -->
        <div class="mb-4">
            <label for="role" class="block text-gray-700 font-bold mb-2 text-sm uppercase tracking-wide">Daftar Sebagai</label>
            <div class="relative">
                <select name="role" id="roleSelect" onchange="toggleAkademik()" class="block appearance-none w-full bg-white border border-gray-300 text-gray-700 py-3 px-4 pr-8 rounded-lg shadow-sm focus:outline-none focus:bg-white focus:border-orange-500 focus:ring focus:ring-orange-200 transition">
                    <option value="mahasiswa">Mahasiswa</option>
                    <option value="dosen">Dosen Wali</option>
                    <option value="orang_tua">Orang Tua</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                </div>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- AKADEMIK SECTION (Prodi & Jurusan) -->
        <div id="akademikContainer">
            
            {{-- Keterangan Dinamis Sesuai Role --}}
            <div class="mb-4 bg-blue-50 border-l-4 border-blue-500 p-3 rounded-r-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-blue-700" id="akademikHint">
                            Silakan pilih Program Studi dan Jurusan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2 text-sm uppercase tracking-wide">Program Studi (Jenjang)</label>
                <div class="relative">
                    <select name="program_studi" id="prodiSelect" onchange="updateJurusanOptions()" class="block appearance-none w-full bg-white border border-gray-300 text-gray-700 py-3 px-4 pr-8 rounded-lg shadow-sm focus:outline-none focus:bg-white focus:border-orange-500 focus:ring focus:ring-orange-200 transition">
                        <option value="">-- Pilih Jenjang --</option>
                        <option value="D3">Diploma 3 (D3)</option>
                        <option value="D4">Diploma 4 (D4)</option>
                        <option value="S1">Sarjana (S1)</option>
                        <option value="S2">Magister (S2)</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2 text-sm uppercase tracking-wide">Jurusan</label>
                <div class="relative">
                    <select name="jurusan" id="jurusanSelect" class="block appearance-none w-full bg-white border border-gray-300 text-gray-700 py-3 px-4 pr-8 rounded-lg shadow-sm focus:outline-none focus:bg-white focus:border-orange-500 focus:ring focus:ring-orange-200 transition">
                        <option value="">-- Pilih Jenjang Terlebih Dahulu --</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Identity Number -->
        <div class="mb-4">
            <label for="identity_number" class="block text-gray-700 font-bold mb-2 text-sm uppercase tracking-wide">NIM / NIDN (Opsional)</label>
            <input id="identity_number" class="block mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition" type="text" name="identity_number" :value="old('identity_number')" placeholder="Nomor Induk..." />
            <x-input-error :messages="$errors->get('identity_number')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="block text-gray-700 font-bold mb-2 text-sm uppercase tracking-wide">Password</label>
            <input id="password" class="block mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition" type="password" name="password" required placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mb-6">
            <label for="password_confirmation" class="block text-gray-700 font-bold mb-2 text-sm uppercase tracking-wide">Konfirmasi Password</label>
            <input id="password_confirmation" class="block mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition" type="password" name="password_confirmation" required placeholder="Ulangi password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex flex-col gap-3">
            <button class="w-full bg-blue-900 text-white font-bold py-3 px-4 rounded-lg shadow-md hover:bg-orange-500 hover:shadow-lg transition duration-300 transform hover:-translate-y-0.5 uppercase tracking-wide text-sm">
                {{ __('Daftar Sekarang') }}
            </button>

            <div class="text-center mt-2">
                <a class="underline text-sm text-gray-600 hover:text-blue-900 hover:font-bold transition" href="{{ route('login') }}">
                    {{ __('Sudah punya akun? Login') }}
                </a>
            </div>
        </div>
    </form>

    {{-- SCRIPT LOGIKA JURUSAN & ROLE --}}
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
            
            // Kosongkan opsi lama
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

        function toggleAkademik() {
            const role = document.getElementById('roleSelect').value;
            const container = document.getElementById('akademikContainer');
            const hint = document.getElementById('akademikHint');

            // Sembunyikan jika Orang Tua, Tampilkan jika Dosen/Mahasiswa
            if (role === 'orang_tua') {
                container.style.display = 'none';
            } else {
                container.style.display = 'block';
                // Ubah teks hint sesuai role
                if (role === 'dosen') {
                    hint.textContent = 'Silakan pilih Program Studi dan Jurusan tempat Anda mengajar (Homebase).';
                } else {
                    hint.textContent = 'Silakan pilih Program Studi dan Jurusan yang sedang Anda tempuh.';
                }
            }
        }
        
        // Jalankan saat load untuk reset state awal
        document.addEventListener('DOMContentLoaded', toggleAkademik);
    </script>
</x-guest-layout>