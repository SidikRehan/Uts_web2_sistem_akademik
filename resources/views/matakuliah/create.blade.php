<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Matakuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Tambah Data Matakuliah</h2>
        <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary mb-3">Kembali</a>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form action="{{ route('matakuliah.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Matakuliah</label>
                        <input type="text" name="nama_matakuliah" class="form-control" placeholder="Contoh: Pemrograman Web 2" value="{{ old('nama_matakuliah') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">SKS</label>
                        <input type="number" name="sks" class="form-control" placeholder="Contoh: 3" value="{{ old('sks') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <select name="id_jurusan" class="form-select">
                            <option value="">-- Pilih Jurusan --</option>
                            @foreach ($jurusans as $j)
                                <option value="{{ $j->id_jurusan }}">{{ $j->nama_jurusan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success">Simpan Matakuliah</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>