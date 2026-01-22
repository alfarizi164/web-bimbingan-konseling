<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-blue-900 leading-tight flex items-center gap-2">
            <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
            Chat dengan {{ $otherUser->name }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-xl border-t-4 border-blue-900 flex flex-col h-[600px]">
                
                {{-- HEADER CHAT --}}
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-blue-50 rounded-t-xl">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-blue-200 flex items-center justify-center text-blue-800 font-bold mr-3 border-2 border-white shadow-sm">
                            {{ substr($otherUser->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">{{ $otherUser->name }}</h3>
                            <p class="text-xs text-gray-500">{{ $otherUser->role == 'dosen' ? 'Dosen Wali' : 'Mahasiswa' }}</p>
                        </div>
                    </div>
                    <a href="{{ route('chat.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                </div>

                {{-- AREA PESAN --}}
                <div class="flex-1 p-6 overflow-y-auto bg-gray-50 space-y-4" id="chatContainer">
                    @forelse($chats as $chat)
                        @php
                            $isMe = $chat->sender_id == Auth::id();
                            // Konversi waktu ke WIB
                            $time = $chat->created_at->setTimezone('Asia/Jakarta');
                            
                            // Logika Format Waktu ala WhatsApp
                            if ($time->isToday()) {
                                $timestamp = $time->format('H:i');
                            } elseif ($time->isYesterday()) {
                                $timestamp = 'Kemarin ' . $time->format('H:i');
                            } else {
                                $timestamp = $time->format('d/m/y H:i');
                            }
                        @endphp

                        <div class="flex w-full {{ $isMe ? 'justify-end' : 'justify-start' }}">
                            <div class="flex flex-col {{ $isMe ? 'items-end' : 'items-start' }} max-w-[75%]">
                                
                                {{-- Bubble Chat --}}
                                <div class="{{ $isMe ? 'bg-blue-600 text-white rounded-l-2xl rounded-tr-2xl' : 'bg-white border border-gray-200 text-gray-800 rounded-r-2xl rounded-tl-2xl' }} px-4 py-2 shadow-sm relative group text-sm leading-relaxed">
                                    <p>{{ $chat->message }}</p>
                                    
                                    {{-- Time & Checkmark --}}
                                    <div class="flex items-center justify-end gap-1 mt-1 opacity-80 {{ $isMe ? 'text-blue-100' : 'text-gray-400' }}">
                                        <span class="text-[10px]">{{ $timestamp }}</span>
                                        @if($isMe)
                                            {{-- Simbol Centang (Read/Unread) --}}
                                            <svg class="w-3 h-3 {{ $chat->is_read ? 'text-blue-200' : 'text-blue-300 opacity-60' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center h-full text-gray-400">
                            <svg class="w-16 h-16 mb-2 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            <p class="text-sm">Belum ada pesan. Mulai percakapan sekarang!</p>
                        </div>
                    @endforelse
                </div>

                {{-- FORM KIRIM --}}
                <div class="bg-white p-4 border-t border-gray-100 rounded-b-xl">
                    <form action="{{ route('chat.store', $otherUser->id) }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        <input type="text" name="message" class="flex-1 border border-gray-300 rounded-full px-5 py-3 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition text-sm bg-gray-50" placeholder="Ketik pesan..." required autocomplete="off">
                        <button type="submit" class="bg-blue-900 text-white p-3 rounded-full hover:bg-orange-500 hover:shadow-lg transition duration-200 flex-shrink-0 transform active:scale-95">
                            <svg class="w-5 h-5 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
    
    {{-- Script Auto Scroll ke Bawah --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chatContainer = document.getElementById('chatContainer');
            if(chatContainer) {
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }
        });
    </script>
</x-app-layout>