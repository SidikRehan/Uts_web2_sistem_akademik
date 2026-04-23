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
    public function index()
    {
        // Mengambil data matakuliah beserta relasi 'jurusan'
        $matakuliahs = Matakuliah::with('jurusan')->get();
        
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
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
