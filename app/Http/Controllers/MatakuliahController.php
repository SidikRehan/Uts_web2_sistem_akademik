<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah; // Wajib dipanggil
use App\Models\Jurusan;    // Wajib dipanggil untuk relasi
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Menangkap input pencarian dari URL
        $search = $request->input('search');

        // Mengambil data matakuliah beserta relasi 'jurusan' + Fitur Pencarian (Bonus Poin)
        $matakuliahs = Matakuliah::with('jurusan')
            ->when($search, function ($query, $search) {
                return $query->where('nama_matakuliah', 'like', "%{$search}%")
                             ->orWhereHas('jurusan', function ($q) use ($search) {
                                 $q->where('nama_jurusan', 'like', "%{$search}%");
                             });
            })
            ->paginate(5)->withQueryString();
        
        return view('matakuliah.index', compact('matakuliahs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Mengambil data jurusan untuk ditampilkan di dropdown form
        $jurusans = Jurusan::all();
        return view('matakuliah.create', compact('jurusans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input form (Bonus Poin)
        $request->validate([
            'nama_matakuliah' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:6', // SKS biasanya berupa angka 1-6
            'id_jurusan' => 'required|exists:jurusans,id_jurusan',
        ]);

        // Menyimpan data ke database
        Matakuliah::create([
            'nama_matakuliah' => $request->nama_matakuliah,
            'sks' => $request->sks,
            'id_jurusan' => $request->id_jurusan,
        ]);

        return redirect()->route('matakuliah.index')->with('success', 'Data matakuliah berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Biasanya tidak terlalu dipakai jika sudah ada halaman index
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Mencari data matakuliah berdasarkan ID
        $matakuliah = Matakuliah::findOrFail($id);
        
        // Mengambil semua data jurusan untuk dropdown pilihan di form edit
        $jurusans = Jurusan::all();
        
        return view('matakuliah.edit', compact('matakuliah', 'jurusans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validasi data baru
        $request->validate([
            'nama_matakuliah' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:6',
            'id_jurusan' => 'required|exists:jurusans,id_jurusan',
        ]);

        // Mencari dan mengupdate data matakuliah
        $matakuliah = Matakuliah::findOrFail($id);
        $matakuliah->update([
            'nama_matakuliah' => $request->nama_matakuliah,
            'sks' => $request->sks,
            'id_jurusan' => $request->id_jurusan,
        ]);

        return redirect()->route('matakuliah.index')->with('success', 'Data matakuliah berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Mencari data matakuliah lalu menghapusnya
        $matakuliah = Matakuliah::findOrFail($id);
        $matakuliah->delete();

        return redirect()->route('matakuliah.index')->with('success', 'Data matakuliah berhasil dihapus!');
    }
}