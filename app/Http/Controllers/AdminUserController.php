<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    // 1. DAFTAR SEMUA USER
    public function index(Request $request)
    {
        if(Auth::user()->role !== 'admin') abort(403);

        $query = User::query();

        // Filter Role
        if ($request->has('role')) {
            $query->where('role', $request->role);
        }

        // Filter Dosen Wali
        if ($request->has('dosen_wali')) {
            $query->where('role', 'mahasiswa')
                  ->where('dosen_wali_id', $request->dosen_wali);
            
            $dosen = User::find($request->dosen_wali);
            $dosenName = $dosen ? $dosen->name : 'Tidak Diketahui';
            session()->flash('info', "Menampilkan Mahasiswa Bimbingan: $dosenName");
        }

        // Urutkan: Aktif dulu, baru Alumni
        $users = $query->orderBy('status', 'asc')
                       ->orderBy('role', 'asc')
                       ->orderBy('name', 'asc')
                       ->get();
        
        return view('admin.users.index', compact('users'));
    }

    // 2. FORM TAMBAH
    public function create()
    {
        if(Auth::user()->role !== 'admin') abort(403);
        
        // Ambil data untuk dropdown (Hanya yg aktif)
        $dosens = User::where('role', 'dosen')->where('status', 'aktif')->get();
        $mahasiswas = User::where('role', 'mahasiswa')->where('status', 'aktif')->get();
        
        return view('admin.users.create', compact('dosens', 'mahasiswas'));
    }

    // 3. SIMPAN BARU
    public function store(Request $request)
    {
        if(Auth::user()->role !== 'admin') abort(403);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'role' => 'required|in:admin,dosen,mahasiswa,orang_tua,kaprodi',
            'status' => 'required|in:aktif,alumni', 
            'password' => 'required|string|min:8',
            'identity_number' => 'nullable|string',
            'program_studi' => 'nullable|string',
            'jurusan' => 'nullable|string',
            'dosen_wali_id' => 'nullable|exists:users,id',
            'anak_id' => 'nullable|exists:users,id', 
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'status' => $request->status ?? 'aktif',
            'password' => Hash::make($request->password),
            'identity_number' => $request->identity_number,
            'program_studi' => $request->program_studi,
            'jurusan' => $request->jurusan,
            'dosen_wali_id' => $request->role == 'mahasiswa' ? $request->dosen_wali_id : null,
        ]);

        if ($request->role == 'orang_tua' && $request->filled('anak_id')) {
            $anak = User::find($request->anak_id);
            if ($anak) {
                $anak->orang_tua_id = $user->id; 
                $anak->save();
            }
        }

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // 4. FORM EDIT
    public function edit($id)
    {
        if(Auth::user()->role !== 'admin') abort(403);
        
        $user = User::findOrFail($id);
        
        // Ambil semua dosen (termasuk non-aktif utk jaga-jaga saat edit)
        $dosens = User::where('role', 'dosen')->get();
        $mahasiswas = User::where('role', 'mahasiswa')->get();
        
        $currentAnak = User::where('orang_tua_id', $user->id)->first();

        return view('admin.users.edit', compact('user', 'dosens', 'mahasiswas', 'currentAnak'));
    }

    // 5. UPDATE USER (PERBAIKAN UTAMA)
    public function update(Request $request, $id)
    {
        if(Auth::user()->role !== 'admin') abort(403);
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:admin,dosen,mahasiswa,orang_tua,kaprodi',
            'status' => 'required|in:aktif,alumni', // Validasi input status
            'identity_number' => 'nullable|string',
            'program_studi' => 'nullable|string',
            'jurusan' => 'nullable|string',
            'dosen_wali_id' => 'nullable|exists:users,id',
            'anak_id' => 'nullable|exists:users,id',
        ]);

        // Mapping data eksplisit agar tidak ada yg terlewat
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'status' => $request->status, // <--- PENTING: Update status
            'identity_number' => $request->identity_number,
            'program_studi' => $request->program_studi,
            'jurusan' => $request->jurusan,
            'dosen_wali_id' => $request->role == 'mahasiswa' ? $request->dosen_wali_id : null,
        ];

        // Jika password diisi, update password
        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8']);
            $data['password'] = Hash::make($request->password);
        }

        // Eksekusi Update
        $user->update($data);

        // Update relasi orang tua jika ada perubahan
        if ($request->role == 'orang_tua') {
            if ($request->filled('anak_id')) {
                $anak = User::find($request->anak_id);
                if ($anak) {
                    $anak->orang_tua_id = $user->id;
                    $anak->save();
                }
            }
        }

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // 6. HAPUS USER
    public function destroy($id)
    {
        if(Auth::user()->role !== 'admin') abort(403);
        
        $user = User::findOrFail($id);
        if ($user->id == Auth::id()) return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        
        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}