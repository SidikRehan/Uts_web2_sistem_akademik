<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - Administrator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 1rem;
        }
        .table th {
            font-weight: 600;
            color: #6c757d;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        .btn-action {
            border-radius: 0.5rem;
        }
        .nim-badge {
            font-family: monospace;
            font-size: 0.95rem;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        
        <div class="row align-items-center mb-4 gap-3 gap-md-0">
            <div class="col-md-3">
                <h2 class="fw-bold mb-0">Data Mahasiswa</h2>
                <p class="text-muted mb-0">Manajemen database mahasiswa aktif</p>
            </div>
            
            <div class="col-md-4">
                <form action="{{ route('mahasiswa.index') }}" method="GET" class="d-flex w-100">
                    <input type="text" name="search" class="form-control me-2" placeholder="Cari NIM, Nama, atau Jurusan..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-outline-primary btn-action me-2 shadow-sm">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    @if(request('search'))
                        <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-danger btn-action shadow-sm" title="Hapus Pencarian">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </form>
            </div>

            <div class="col-md-5 text-md-end">
                <a href="{{ url('/dashboard') }}" class="btn btn-outline-secondary btn-action shadow-sm me-1">
                    <i class="bi bi-arrow-left mt-1"></i> Kembali
                </a>
                <a href="{{ route('mahasiswa.print') }}" target="_blank" class="btn btn-outline-danger btn-sm shadow-sm me-2">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                </a>
                <a href="{{ route('mahasiswa.export-excel') }}" target="_blank" class="btn btn-outline-success btn-sm shadow-sm">
                    <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
                </a>
                <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary shadow-sm btn-action">
                    <i class="bi bi-person-plus-fill me-1"></i> Tambah Baru
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">NIM</th>
                                <th>Nama Lengkap</th>
                                <th width="25%">Program Studi (Jurusan)</th> 
                                <th width="20%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mahasiswas as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <span class="badge bg-secondary bg-opacity-10 text-dark px-2 py-1 nim-badge border border-secondary border-opacity-25">
                                        {{ $item->nim }}
                                    </span>
                                </td>
                                <td class="fw-bold text-dark">{{ $item->nama }}</td>
                                <td>
                                    <span class="text-primary fw-medium">
                                        <i class="bi bi-building me-1 opacity-75"></i> {{ $item->jurusan->nama_jurusan ?? 'Tidak Ada Jurusan' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('mahasiswa.edit', $item->id_mahasiswa) }}" class="btn btn-warning btn-sm btn-action text-white shadow-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('mahasiswa.destroy', $item->id_mahasiswa) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm btn-action shadow-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data mahasiswa ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="bi bi-search fs-1 text-secondary"></i>
                                    </div>
                                    
                                    @if(request('search'))
                                        <h5 class="fw-bold text-dark">Data Tidak Ditemukan</h5>
                                        <p>Tidak ada Mahasiswa atau Jurusan yang cocok dengan kata kunci "<strong>{{ request('search') }}</strong>".</p>
                                    @else
                                        <h5 class="fw-bold text-dark">Data Kosong</h5>
                                        <p>Belum ada data mahasiswa yang terdaftar di sistem.</p>
                                    @endif
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $mahasiswas->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>