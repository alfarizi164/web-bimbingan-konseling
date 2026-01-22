<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    // 1. HALAMAN DAFTAR KONTAK
    public function index()
    {
        $user = Auth::user();

        if ($user->role == 'mahasiswa') {
            // Mahasiswa chat ke Dosen Wali
            // Pastikan Dosen Walinya juga masih aktif (opsional, biasanya dosen jarang 'alumni')
            if(!$user->dosen_wali_id) {
                return back()->with('error', 'Anda belum memiliki Dosen Wali.');
            }
            return redirect()->route('chat.show', $user->dosen_wali_id);
        
        } elseif ($user->role == 'dosen') {
            // Dosen melihat daftar mahasiswa bimbingannya yang STATUSNYA AKTIF
            // Filter 'where status aktif' ditambahkan di sini
            $contacts = User::where('dosen_wali_id', $user->id)
                            ->where('status', 'aktif') // <--- FILTER ALUMNI
                            ->get();

            return view('chat.index', compact('contacts'));
        
        } else {
            return abort(403, 'Fitur Chat hanya untuk Dosen dan Mahasiswa.');
        }
    }

    // 2. HALAMAN ROOM CHAT
    public function show($id)
    {
        $me = Auth::user();
        $otherUser = User::findOrFail($id);

        // Validasi Relasi
        if ($me->role == 'mahasiswa' && $me->dosen_wali_id != $otherUser->id) abort(403);
        if ($me->role == 'dosen' && $otherUser->dosen_wali_id != $me->id) abort(403);

        // Validasi Tambahan: Jika Dosen mencoba akses chat mahasiswa Alumni lewat URL langsung
        if ($me->role == 'dosen' && $otherUser->role == 'mahasiswa' && $otherUser->status != 'aktif') {
             return redirect()->route('chat.index')->with('error', 'Mahasiswa ini sudah berstatus Alumni.');
        }

        // Ambil semua chat
        $chats = Chat::where(function($q) use ($me, $otherUser) {
                    $q->where('sender_id', $me->id)
                      ->where('receiver_id', $otherUser->id);
                })->orWhere(function($q) use ($me, $otherUser) {
                    $q->where('sender_id', $otherUser->id)
                      ->where('receiver_id', $me->id);
                })
                ->orderBy('created_at', 'asc')
                ->get();

        // Tandai pesan sudah dibaca
        Chat::where('sender_id', $otherUser->id)
            ->where('receiver_id', $me->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('chat.show', compact('chats', 'otherUser'));
    }

    // 3. KIRIM PESAN
    public function store(Request $request, $id)
    {
        $request->validate(['message' => 'required']);

        // Cek status penerima sebelum kirim (opsional, untuk keamanan ganda)
        $receiver = User::findOrFail($id);
        if ($receiver->status != 'aktif' && $receiver->role == 'mahasiswa') {
            return back()->with('error', 'Tidak dapat mengirim pesan ke Alumni.');
        }

        Chat::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $id,
            'message' => $request->message
        ]);

        return redirect()->route('chat.show', $id);
    }

    // 4. API UNTUK CEK PESAN BARU (AJAX Polling)
    public function checkUnread()
    {
        $unreadCount = Chat::where('receiver_id', Auth::id())
                           ->where('is_read', false)
                           ->count();
        
        return response()->json(['unread_count' => $unreadCount]);
    }
}