<?php

namespace App\Http\Controllers;

use App\Models\Jurusan; // Tambahkan baris ini
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        // Mengambil semua data dari tabel jurusans
        $jurusans = Jurusan::all();
        
        // Menampilkan halaman index beserta datanya
        return view('jurusan.index', compact('jurusans'));
    }

    public function create()
    {
        // Menampilkan halaman form tambah data
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        // Poin Bonus: Validasi form agar data yang diisi tidak boleh kosong
        $request->validate([
            'nama_jurusan' => 'required|string|max:255',
            'akreditasi' => 'required|string|max:10',
        ]);

        // Menyimpan data ke tabel jurusans
        Jurusan::create([
            'nama_jurusan' => $request->nama_jurusan,
            'akreditasi' => $request->akreditasi,
        ]);

        // Mengembalikan ke halaman index dengan pesan sukses
        return redirect()->route('jurusan.index')->with('success', 'Data jurusan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Mencari data jurusan berdasarkan ID
        $jurusan = Jurusan::findOrFail($id);
        
        // Mengirim data ke halaman form edit
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, string $id)
    {
        // Validasi data
        $request->validate([
            'nama_jurusan' => 'required|string|max:255',
            'akreditasi' => 'required|string|max:10',
        ]);

        // Mencari data dan melakukan update
        $jurusan = Jurusan::findOrFail($id);
        $jurusan->update([
            'nama_jurusan' => $request->nama_jurusan,
            'akreditasi' => $request->akreditasi,
        ]);

        return redirect()->route('jurusan.index')->with('success', 'Data jurusan berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        // Mencari data dan menghapusnya
        $jurusan = Jurusan::findOrFail($id);
        $jurusan->delete();

        return redirect()->route('jurusan.index')->with('success', 'Data jurusan berhasil dihapus!');
    }
}