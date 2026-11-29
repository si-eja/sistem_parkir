@extends('layout.dashboard-master')

@section('title', 'Menunggu Penempatan Pos - E-Parkir UNSIL')

@section('content')
<div class="container-fluid p-0 d-flex align-items-center justify-content-center" style="min-height: 75vh;" data-aos="fade-up">
    <div class="dash-card text-center p-4 p-md-5" style="max-width: 540px; border-top: 5px solid var(--unsil-yellow);">
        
        <!-- Ikon Status -->
        <div class="mx-auto mb-4 rounded-circle d-flex align-items-center justify-content-center shadow-sm" 
             style="width: 85px; height: 85px; background-color: #fefce8; border: 2px dashed #eab308; color: #b45309;">
            <i class="bi bi-geo-alt-fill fs-1"></i>
        </div>

        <span class="badge rounded-pill px-3 py-2 mb-3 fw-bold" 
              style="background-color: #fefce8; color: #854d0e; border: 1px solid #fde047;">
            <i class="bi bi-hourglass-split me-1"></i> Status Akun: Belum Bertugas
        </span>

        <h4 class="fw-bold text-dark mb-2">Pos Parkir Belum Ditentukan</h4>
        <p class="text-muted small mb-4" style="line-height: 1.6;">
            Halo, <strong>{{ Auth::user()->name }}</strong>. Akun petugas Anda saat ini belum ditempatkan pada area parkir manapun. Silakan hubungi <strong>Admin E-Parkir UNSIL</strong> untuk menetapkan lokasi pos penjagaan Anda.
        </p>

        <!-- Detail Info Akun -->
        <div class="p-3 rounded-3 mb-4 text-start small" style="background-color: var(--unsil-green-light); border: 1px solid #b7e4c7;">
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Nama Petugas:</span>
                <strong class="text-dark">{{ Auth::user()->name }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Email Akun:</span>
                <strong class="text-dark">{{ Auth::user()->email }}</strong>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted">Lokasi Tugas:</span>
                <span class="badge bg-danger">Belum Ditempatkan</span>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center">
            <a href="{{ route('jukir.dashboard') }}" class="btn fw-semibold px-4 py-2 rounded-3 text-white" style="background-color: var(--unsil-green);">
                <i class="bi bi-arrow-clockwise me-1"></i> Cek Status Penempatan
            </a>

            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-danger fw-semibold px-4 py-2 rounded-3 w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>

    </div>
</div>
@endsection