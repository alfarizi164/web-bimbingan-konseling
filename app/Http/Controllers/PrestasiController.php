<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PrestasiController extends Controller
{
    // 1. NAMPILKEUN DAFTAR PRESTASI
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Prestasi::query();

        // 1. FILTER DUMASAR ROLE
        if ($user->role == 'mahasiswa') {
            $query->where('mahasiswa_id', $user->id);
        } elseif ($user->role == 'dosen') {
            // Dosen ningali prestasi mahasiswa bimbinganna
            $query->whereHas('mahasiswa', function($q) use($user){
                $q->where('dosen_wali_id', $user->id);
            });
        } elseif ($user->role == 'kaprodi') {
            // Kaprodi ningali prestasi hiji jurusan
            $jurusan = $user->jurusan;
            $mhsIds = User::where('role', 'mahasiswa')->where('jurusan', $jurusan)->pluck('id');
            $query->whereIn('mahasiswa_id', $mhsIds);
        } elseif ($user->role == 'orang_tua') {
            $anak = User::where('orang_tua_id', $user->id)->first();
            if (!$anak) {
                 return view('prestasi.index', ['prestasis' => collect([])]);
            }
            $query->where('mahasiswa_id', $anak->id);
        }
        // Admin: Ningali sadayana

        // 2. FITUR SEARCH (Nami Mahasiswa atanapi Judul Prestasi)
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                // Milarian dumasar Judul Prestasi
                $q->where('judul', 'like', '%' . $searchTerm . '%')
                  // ATAU milarian dumasar Nami Mahasiswa
                  ->orWhereHas('mahasiswa', function($subQ) use ($searchTerm) {
                      $subQ->where('name', 'like', '%' . $searchTerm . '%')
                           ->orWhere('identity_number', 'like', '%' . $searchTerm . '%');
                  });
            });
        }

        $prestasis = $query->latest()->get();

        return view('prestasi.index', compact('prestasis'));
    }

    // 2. FORM UPLOAD (KHUSUS MAHASISWA)
    public function create()
    {
        if(Auth::user()->role != 'mahasiswa') abort(403);
        return view('prestasi.create');
    }

    // 3. PROSES NYIMPEN DATA & FILE
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required',
            'file_bukti' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048', // Max 2MB
        ]);

        // Proses Upload File
        $path = $request->file('file_bukti')->store('public/bukti_prestasi');

        Prestasi::create([
            'mahasiswa_id' => Auth::id(),
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_bukti' => $path, // Simpen path-na
            'status' => 'pending'
        ]);

        return redirect()->route('prestasi.index')->with('success', 'Prestasi parantos diajukeun, ngantosan validasi.');
    }
    
    // 4. NAMPILKEUN DETAIL
    public function show($id)
    {
        $prestasi = Prestasi::findOrFail($id);
        
        // Proteksi Kaprodi (Cek jurusan mahasiswa nu gaduh prestasi)
        if(Auth::user()->role == 'kaprodi' && $prestasi->mahasiswa->jurusan != Auth::user()->jurusan) {
            abort(403, 'Akses Ditolak: Mahasiswa sanes ti jurusan anjeun.');
        }

        return view('prestasi.show', compact('prestasi'));
    }

    // 5. FORM EDIT (KHUSUS ADMIN)
    public function edit($id)
    {
        if(Auth::user()->role !== 'admin') abort(403);
        $prestasi = Prestasi::findOrFail($id);
        return view('prestasi.edit', compact('prestasi'));
    }

    // 6. UPDATE DATA / STATUS
    public function update(Request $request, $id)
    {
        $prestasi = Prestasi::findOrFail($id);

        // A. PAMI UPDATE STATUS (Tombol Validasi Dosen/Admin/Kaprodi)
        if($request->has('status')) {
             // Kaprodi oge tiasa validasi prestasi jurusanana
             if(!in_array(Auth::user()->role, ['dosen', 'admin', 'kaprodi'])) abort(403);
             
             if ($request->status == 'rejected') {
                 $request->validate(['alasan_penolakan' => 'required|string|max:500']);
                 $prestasi->update(['status' => 'rejected', 'alasan_penolakan' => $request->alasan_penolakan]);
             } else {
                 $prestasi->update(['status' => 'approved']);
             }
             return back()->with('success', 'Status prestasi diropéa.');
        }

        // B. EDIT DATA (Admin Only)
        if(Auth::user()->role === 'admin') {
            $request->validate([
                'judul' => 'required|string|max:255',
                'deskripsi' => 'required',
                'file_bukti' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048', 
            ]);

            $data = ['judul' => $request->judul, 'deskripsi' => $request->deskripsi];

            if ($request->hasFile('file_bukti')) {
                if($prestasi->file_bukti) Storage::delete($prestasi->file_bukti);
                $data['file_bukti'] = $request->file('file_bukti')->store('public/bukti_prestasi');
            }

            $prestasi->update($data);
            return redirect()->route('prestasi.index')->with('success', 'Data prestasi hasil diropéa.');
        }

        abort(403);
    }
    
    // 7. HAPUS DATA (KHUSUS ADMIN)
    public function destroy($id)
    {
        if(Auth::user()->role !== 'admin') abort(403);
        
        $prestasi = Prestasi::findOrFail($id);
        
        // Hapus file fisik tina panyimpenan supados henteu numpuk
        if($prestasi->file_bukti) {
            Storage::delete($prestasi->file_bukti);
        }
        
        $prestasi->delete();
        return back()->with('success', 'Data prestasi hasil dihapus.');
    }
}