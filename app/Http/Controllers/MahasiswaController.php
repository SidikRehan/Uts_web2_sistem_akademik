<?php

namespace App\Http\Controllers;
use App\Models\Mahasiswa; // Pastikan baris ini ada
use App\Models\Jurusan;   // Pastikan baris ini ada
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        // Menangkap input pencarian dari URL
        $search = $request->input('search');

        // Mengambil data mahasiswa beserta relasi 'jurusan'-nya + Fitur Pencarian
        $mahasiswas = Mahasiswa::with('jurusan')
            ->when($search, function ($query, $search) {
                return $query->where('nama', 'like', "%{$search}%")
                             ->orWhere('nim', 'like', "%{$search}%") // Pencarian berdasarkan NIM
                             ->orWhereHas('jurusan', function ($q) use ($search) {
                                 $q->where('nama_jurusan', 'like', "%{$search}%"); // Pencarian berdasarkan Jurusan
                             });
            })
            ->paginate(5)->withQueryString();
        
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        // Ambil semua data jurusan untuk isi dropdown di form
        $jurusans = Jurusan::all();
        return view('mahasiswa.create', compact('jurusans'));
    }

    public function store(Request $request)
    {
        // Validasi data (Poin Bonus)
        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim|max:20',
            'nama' => 'required|string|max:255',
            'id_jurusan' => 'required|exists:jurusans,id_jurusan',
        ]);

        // Simpan ke database
        Mahasiswa::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'id_jurusan' => $request->id_jurusan,
        ]);

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan!');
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
        // Mencari data mahasiswa yang akan diedit
        $mahasiswa = Mahasiswa::findOrFail($id);
        // Mengambil data jurusan untuk pilihan di dropdown
        $jurusans = Jurusan::all();
        
        return view('mahasiswa.edit', compact('mahasiswa', 'jurusans'));
    }

    public function update(Request $request, string $id)
    {
        // Validasi data (Pengecualian unik NIM untuk ID yang sedang diedit)
        $request->validate([
            'nim' => 'required|max:20|unique:mahasiswas,nim,'.$id.',id_mahasiswa',
            'nama' => 'required|string|max:255',
            'id_jurusan' => 'required|exists:jurusans,id_jurusan',
        ]);

        // Proses update data
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->update([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'id_jurusan' => $request->id_jurusan,
        ]);

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        // Proses hapus data
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus!');
    }

    public function exportCsv()
    {
        $fileName = 'Mahasiswa.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName .'"',
        ];

        $callback = function (){
            $file = fopen('php://output', 'w');

            //Tambahan BOM agar karakter UTF-8 terbaca baik di exel 
            fprintf($file,chr(0xEF) . chr(0xBB) . chr(0xBF));

            //header kolom 
            fputcsv($file,[
                'ID',
                'NIM',
                'NAMA',
                'Jurusan'
            ],':');

            $mahasiswa = Mahasiswa::with('Jurusan')->get();

            foreach($mahasiswa as $item){
                fputcsv($file,[
                    $item->id,
                    $item->nim,
                    $item->nama,
                    $item->jurusan->nama_jurusan ?? '-',
                ],';');
            }

            fclose($file);
        };

        return response()->stream($callback,200,$headers);
    }

    //Print PDF 
    public function print()
    {
        $mahasiswa = Mahasiswa::with('Jurusan')->get();

        return view('mahasiswa.print', compact('mahasiswa'));

    }

    // Print exel 
    public function exportExcel()
    {
        $mahasiswa = Mahasiswa::with('jurusan')->get();
        return response()
        ->view('mahasiswa.excel', compact('mahasiswa')) // Pastikan nama file blade-nya juga disesuaikan jika perlu
        ->header('Content-Type', 'application/vnd.ms-excel') // Perbaikan typo ms-excel
        ->header('Content-Disposition', 'attachment; filename=mahasiswa.xls');
    }
}