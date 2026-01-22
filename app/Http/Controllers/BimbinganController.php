<?php

namespace App\Http\Controllers;

use App\Models\Bimbingan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BimbinganController extends Controller
{
    // 1. MENAMPILKAN DAFTAR BIMBINGAN
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Bimbingan::query();

        // 1. FILTER BERDASARKAN ROLE
        if ($user->role == 'mahasiswa') {
            // Mahasiswa lihat punya sendiri
            $query->where('mahasiswa_id', $user->id);
        } 
        
        elseif ($user->role == 'dosen') {
            // Dosen lihat request yang masuk ke dia
            $query->where('dosen_id', $user->id)
                  ->whereHas('mahasiswa', function($q) {
                        $q->where('status', 'aktif'); // Filter Alumni
                  });
        } 
        
        elseif ($user->role == 'orang_tua') {
            // Ortu lihat punya anaknya
            $anak = User::where('orang_tua_id', $user->id)->first();
            if (!$anak) {
                return view('bimbingan.index', ['bimbingans' => collect([])]);
            }
            $query->where('mahasiswa_id', $anak->id);
        } 
        
        elseif ($user->role == 'kaprodi') {
            // Kaprodi: Filter Jurusan + Status Aktif
            $jurusan = $user->jurusan;
            
            // Ambil ID mahasiswa yang satu jurusan dengan Kaprodi DAN statusnya aktif
            $mhsIds = User::where('role', 'mahasiswa')
                        ->where('jurusan', $jurusan)
                        ->where('status', 'aktif') // Filter Alumni
                        ->pluck('id');
            
            $query->whereIn('mahasiswa_id', $mhsIds);
        }
        // Admin: Tidak ada filter role, lihat semua (termasuk alumni untuk arsip)

        // 2. FITUR SEARCH (Pencarian Nama Mahasiswa atau NIM)
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            // Cari di relasi mahasiswa, kolom name atau NIM
            $query->whereHas('mahasiswa', function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('identity_number', 'like', '%' . $searchTerm . '%');
            });
        }

        $bimbingans = $query->orderBy('created_at', 'desc')->with(['mahasiswa', 'dosen'])->get();

        return view('bimbingan.index', compact('bimbingans'));
    }

    // 2. FORM PENGAJUAN (KHUSUS MAHASISWA)
    public function create()
    {
        // Pastikan dosen wali ada
        $dosen_wali = Auth::user()->dosenWali; 
        return view('bimbingan.create', compact('dosen_wali'));
    }

    // 3. SIMPAN PENGAJUAN KE DATABASE
    public function store(Request $request)
    {
        $request->validate([
            'jadwal_bimbingan' => 'required|date|after:today', // Jadwal harus masa depan
            'tipe' => 'required',
            'keterangan_awal' => 'nullable|string' // Opsional, topik awal
        ]);

        Bimbingan::create([
            'mahasiswa_id' => Auth::id(),
            'dosen_id' => Auth::user()->dosen_wali_id, // Otomatis ke Dosen Wali
            'jadwal_bimbingan' => $request->jadwal_bimbingan,
            'tipe' => $request->tipe,
            'status' => 'diajukan',
            'permasalahan' => $request->keterangan_awal // Simpan sementara di sini atau buat kolom baru
        ]);

        return redirect()->route('bimbingan.index')->with('success', 'Jadwal berhasil diajukan, menunggu persetujuan Dosen.');
    }

    // 4. DETAIL BIMBINGAN & INPUT HASIL (REKAM JEJAK)
    public function show($id)
    {
        $bimbingan = Bimbingan::findOrFail($id);
        
        // Security check: Pastikan yang akses cuma yang berhak
        $user = Auth::user();
        if ($user->role == 'mahasiswa' && $bimbingan->mahasiswa_id != $user->id) abort(403);
        if ($user->role == 'dosen' && $bimbingan->dosen_id != $user->id) abort(403);
        
        // Kaprodi: Cek apakah mahasiswa ini satu jurusan dengan Kaprodi
        if ($user->role == 'kaprodi' && $bimbingan->mahasiswa->jurusan != $user->jurusan) abort(403);

        return view('bimbingan.show', compact('bimbingan'));
    }

    // 5. UPDATE STATUS / ISI HASIL (KHUSUS DOSEN)
    public function update(Request $request, $id)
    {
        $bimbingan = Bimbingan::findOrFail($id);
        
        // A. Jika tombol Approve/Reject yang ditekan
        if ($request->has('status_update')) {
            
            $status = $request->status_update;

            // Validasi khusus jika Ditolak
            if ($status == 'ditolak') {
                $request->validate([
                    'alasan_penolakan' => 'required|string|max:500',
                ], [
                    'alasan_penolakan.required' => 'Wajib mengisi alasan jika menolak bimbingan.'
                ]);

                $bimbingan->update([
                    'status' => 'ditolak',
                    'alasan_penolakan' => $request->alasan_penolakan
                ]);
            } else {
                // Jika Disetujui
                $bimbingan->update(['status' => 'disetujui']);
            }

            return back()->with('success', 'Status bimbingan diperbarui.');
        }

        // B. Jika Form Hasil (Rekam Jejak) yang diisi
        if ($request->has('simpan_hasil')) {
            $request->validate([
                'permasalahan' => 'required',
                'solusi' => 'required',
            ]);

            $bimbingan->update([
                'permasalahan' => $request->permasalahan,
                'solusi' => $request->solusi,
                'status' => 'selesai' // Otomatis close bimbingan
            ]);
            
            return back()->with('success', 'Rekam jejak bimbingan berhasil disimpan.');
        }
    }
}