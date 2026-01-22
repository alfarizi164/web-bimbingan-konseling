<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Bimbingan;
use App\Models\Prestasi;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $data = [];

        // --- 1. ADMIN ---
        if ($user->role == 'admin') {
            $data['total_dosen'] = User::where('role', 'dosen')->where('status', 'aktif')->count();
            $data['total_mhs'] = User::where('role', 'mahasiswa')->where('status', 'aktif')->count();
            $data['total_ortu'] = User::where('role', 'orang_tua')->where('status', 'aktif')->count();
            $data['bimbingan_pending'] = Bimbingan::where('status', 'diajukan')->count();
        } 
        
        // --- 2. KAPRODI ---
        elseif ($user->role == 'kaprodi') {
            $prodi = $user->program_studi; 
            $jurusan = $user->jurusan;     

            // Ambil mahasiswa aktif di jurusan ini
            $mhsQuery = User::where('role', 'mahasiswa')
                        ->where('jurusan', $jurusan)
                        ->where('status', 'aktif');
            
            $mhsIds = $mhsQuery->pluck('id');

            $data['total_mhs_prodi'] = $mhsQuery->count();
            
            // Hitung prestasi hanya dari mahasiswa yang masih aktif
            $data['prestasi_prodi'] = Prestasi::whereIn('mahasiswa_id', $mhsIds)->count();
            $data['prestasi_pending'] = Prestasi::whereIn('mahasiswa_id', $mhsIds)
                                            ->where('status', 'pending')
                                            ->count();

            $data['list_mahasiswa'] = User::where('role', 'mahasiswa')
                                        ->where('jurusan', $jurusan)
                                        ->where('status', 'aktif')
                                        ->with('dosenWali') 
                                        ->latest()
                                        ->limit(10)
                                        ->get();
        }
        
        // --- 3. DOSEN (PERBAIKAN UTAMA DISINI) ---
        elseif ($user->role == 'dosen') {
            
            // 1. Data Jadwal Hari Ini (Hanya mahasiswa aktif)
            $data['jadwal_hari_ini'] = Bimbingan::where('dosen_id', $user->id)
                                        ->whereDate('jadwal_bimbingan', now())
                                        ->whereHas('mahasiswa', function($q) {
                                            $q->where('status', 'aktif');
                                        })
                                        ->with('mahasiswa')
                                        ->get();

            // 2. Notifikasi Bimbingan (Hanya mahasiswa aktif)
            $data['request_bimbingan'] = Bimbingan::where('dosen_id', $user->id)
                                        ->where('status', 'diajukan')
                                        ->whereHas('mahasiswa', function($q) {
                                            $q->where('status', 'aktif');
                                        })
                                        ->count();
            
            // 3. Notifikasi Prestasi (Hanya mahasiswa aktif)
            $data['request_prestasi'] = Prestasi::whereHas('mahasiswa', function($q) use($user){
                                            $q->where('dosen_wali_id', $user->id)
                                              ->where('status', 'aktif');
                                        })->where('status', 'pending')->count();

            // 4. Daftar Mahasiswa Bimbingan (Hanya mahasiswa aktif)
            // Pastikan filter status 'aktif' dipanggil dengan benar
            $data['mahasiswa_bimbingan'] = User::where('role', 'mahasiswa')
                                            ->where('dosen_wali_id', $user->id)
                                            ->where('status', 'aktif') 
                                            ->orderBy('name', 'asc') // Urutkan nama agar rapi
                                            ->get();
        } 
        
        // --- 4. MAHASISWA ---
        elseif ($user->role == 'mahasiswa') {
            $data['jadwal_saya'] = Bimbingan::where('mahasiswa_id', $user->id)
                                    ->where('status', 'disetujui')
                                    ->orderBy('jadwal_bimbingan', 'asc')
                                    ->with('dosen')
                                    ->first();
            $data['riwayat_count'] = Bimbingan::where('mahasiswa_id', $user->id)->count();
        } 
        
        // --- 5. ORANG TUA ---
        elseif ($user->role == 'orang_tua') {
            $anak = User::where('orang_tua_id', $user->id)->first();
            if($anak) {
                $data['anak'] = $anak;
                $data['bimbingan_terakhir'] = Bimbingan::where('mahasiswa_id', $anak->id)
                                                ->where('status', 'selesai')
                                                ->latest()
                                                ->first();
                $data['total_prestasi'] = Prestasi::where('mahasiswa_id', $anak->id)
                                            ->where('status', 'approved')
                                            ->count();
            }
        }

        return view('dashboard', compact('data'));
    }
}