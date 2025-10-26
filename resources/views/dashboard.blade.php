<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Galeri Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .gallery-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }
        .gallery-card {
            transition: 0.3s;
        }
        .gallery-card:hover {
            transform: scale(1.03);
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('dashboard') }}">Galeri Sekolah</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('galleries.index') ? 'active' : '' }}" href="{{ route('galleries.index') }}">Kelola Galeri</a>
                </li>
            </ul>
            <form action="{{ route('logout') }}" method="POST" class="d-flex">
                @csrf
                <button class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-3">Selamat Datang di Dashboard</h2>

    <div class="alert alert-info">
        <strong>Total Foto di Galeri:</strong> {{ $totalGalleries }}
    </div>

    <a href="{{ route('galleries.create') }}" class="btn btn-success mb-4">+ Tambah Foto Baru</a>

    <h4>📸 Daftar Foto Galeri</h4>
    @if($galleries->isEmpty())
        <div class="alert alert-warning">Belum ada foto di galeri.</div>
    @else
        <div class="row">
            @foreach($galleries as $gallery)
                <div class="col-md-3 mb-4">
                    <div class="card gallery-card">
                        <img src="{{ asset('storage/'.$gallery->image) }}" class="gallery-img" alt="{{ $gallery->title }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $gallery->title }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($gallery->description, 50) }}</p>
                            <a href="{{ route('galleries.edit', $gallery->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('galleries.destroy', $gallery->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin hapus foto ini?')">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

</body>
</html>
