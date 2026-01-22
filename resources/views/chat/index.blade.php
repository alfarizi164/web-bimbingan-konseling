<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pilih Mahasiswa untuk Konsultasi
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="mb-4 font-bold text-lg">Daftar Mahasiswa Bimbingan</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @forelse($contacts as $mhs)
                    <a href="{{ route('chat.show', $mhs->id) }}" class="block p-4 border rounded hover:bg-blue-50 transition cursor-pointer flex items-center">
                        <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold mr-3">
                            {{ substr($mhs->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="font-bold text-gray-800">{{ $mhs->name }}</div>
                            <div class="text-xs text-gray-500">NIM: {{ $mhs->identity_number }}</div>
                        </div>
                    </a>
                    @empty
                    <p class="text-gray-500">Belum ada mahasiswa bimbingan.</p>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</x-app-layout>