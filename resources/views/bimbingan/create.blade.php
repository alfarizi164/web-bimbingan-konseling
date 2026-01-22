<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajukan Bimbingan Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('bimbingan.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Dosen Wali</label>
                        <input type="text" value="{{ $dosen_wali->name ?? 'Belum diset' }}" disabled class="w-full bg-gray-100 border border-gray-300 rounded p-2">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Pilih Tanggal & Jam</label>
                        <input type="datetime-local" name="jadwal_bimbingan" required class="w-full border border-gray-300 rounded p-2">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Tipe Bimbingan</label>
                        <select name="tipe" class="w-full border border-gray-300 rounded p-2">
                            <option value="offline">Offline (Tatap Muka)</option>
                            <option value="online">Online (Chat/Zoom)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Topik Awal (Opsional)</label>
                        <textarea name="keterangan_awal" class="w-full border border-gray-300 rounded p-2" rows="3"></textarea>
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 w-full">
                        Ajukan Jadwal
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>