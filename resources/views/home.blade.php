@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <h3 class="card-title mb-0">Selamat Datang, {{ Auth::user()->name }}!</h3>
                </div>
            </div>
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        @if(Auth::user()->isAdmin())
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold text-primary mb-3">Kelola Kategori</h5>
                        <p class="card-text text-muted mb-3">Buat, edit, dan hapus kategori acara untuk organisasi yang lebih baik.</p>
                        <a href="/dashboard" class="btn btn-primary">Kelola Kategori</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold text-primary mb-3">Kelola Acara</h5>
                        <p class="card-text text-muted mb-3">Buat, edit, dan hapus acara yang akan ditampilkan ke publik.</p>
                        <a href="/events" class="btn btn-primary">Kelola Acara</a>
                    </div>
                </div>
            </div>
        @else
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold text-primary mb-3">Jelajahi Acara Sekolah</h5>
                        <p class="card-text text-muted mb-3">Lihat daftar acara dan detail acara di halaman utama.</p>
                        <a href="{{ url('/') }}" class="btn btn-primary">Lihat Katalog Acara</a>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 fw-bold">Informasi Akun</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2"><strong class="text-primary">Nama:</strong> {{ Auth::user()->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-0"><strong class="text-primary">Email:</strong> {{ Auth::user()->email }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
