@extends('layouts.app')

@section('title', 'Dashboard Perpustakaan')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold text-secondary">Dashboard Perpustakaan</h2>
        <p class="text-muted">Ringkasan statistik data perpustakaan saat ini.</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border-0 bg-primary text-white">
            <div class="card-body">
                <h5>📚 Statistik Buku</h5>
                <h2 class="fw-bold">{{ $stats['total_buku'] }} <small class="fs-6">Total</small></h2>
                <div class="d-flex justify-content-between mt-3 text-white-50">
                    <span>Tersedia: <strong>{{ $stats['buku_tersedia'] }}</strong></span>
                    <span>Habis: <strong>{{ $stats['buku_habis'] }}</strong></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border-0 bg-success text-white">
            <div class="card-body">
                <h5>👥 Statistik Anggota</h5>
                <h2 class="fw-bold">{{ $stats['total_anggota'] }} <small class="fs-6">Total</small></h2>
                <div class="d-flex justify-content-between mt-3 text-white-50">
                    <span>Aktif: <strong>{{ $stats['anggota_aktif'] }}</strong></span>
                    <span>Nonaktif: <strong>{{ $stats['anggota_nonaktif'] }}</strong></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100 border-0">
            <div class="card-header bg-white fw-bold">🆕 5 Buku Terbaru</div>
            <ul class="list-group list-group-flush">
                @forelse($buku_terbaru as $buku)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-semibold">{{ $buku->judul }}</span> <br>
                            <small class="text-muted">{{ $buku->pengarang }}</small>
                        </div>
                        <span class="badge bg-secondary">{{ $buku->tahun_terbit }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted text-center py-3">Belum ada data buku.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100 border-0">
            <div class="card-header bg-white fw-bold">🆕 5 Anggota Terbaru</div>
            <ul class="list-group list-group-flush">
                @forelse($anggota_terbaru as $agt)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-semibold">{{ $agt->nama }}</span> <br>
                            <small class="text-muted">{{ $agt->kode }}</small>
                        </div>
                        {!! $agt->status_badge !!}
                    </li>
                @empty
                    <li class="list-group-item text-muted text-center py-3">Belum ada data anggota.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-5">
    <div class="card-header bg-white fw-bold">🔗 Akses Cepat</div>
    <div class="card-body">
        <a href="{{ route('kategori.index') }}" class="btn btn-outline-primary me-2 mb-2">📁 Kelola Kategori</a>
        <a href="/anggota" class="btn btn-outline-success me-2 mb-2">👥 Kelola Anggota</a>
        <a href="/buku/search" class="btn btn-outline-dark me-2 mb-2">🔍 Cari & Filter Buku</a>
    </div>
</div>
@endsection