<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jurusan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Edit Data Jurusan</h2>
        
        <a href="{{ route('jurusan.index') }}" class="btn btn-secondary mb-3">Kembali</a>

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
                <form action="{{ route('jurusan.update', $jurusan->id_jurusan) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Jurusan</label>
                        <input type="text" name="nama_jurusan" class="form-control" value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Akreditasi</label>
                        <select name="akreditasi" class="form-select">
                            <option value="A" {{ $jurusan->akreditasi == 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" {{ $jurusan->akreditasi == 'B' ? 'selected' : '' }}>B</option>
                            <option value="C" {{ $jurusan->akreditasi == 'C' ? 'selected' : '' }}>C</option>
                            <option value="Unggul" {{ $jurusan->akreditasi == 'Unggul' ? 'selected' : '' }}>Unggul</option>
                            <option value="Baik Sekali" {{ $jurusan->akreditasi == 'Baik Sekali' ? 'selected' : '' }}>Baik Sekali</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-warning">Update Data</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>