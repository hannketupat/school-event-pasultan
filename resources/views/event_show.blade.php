@extends('layouts.app')

@section('title', $event->title)

@section('content')

<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $event->title }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row g-4">
    {{-- Kolom Poster (lebar penuh di HP, setengah di desktop) --}}
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm overflow-hidden">
            @if($event->poster)
                <img src="{{ asset('storage/'.$event->poster) }}"
                     alt="Poster {{ $event->title }}"
                     class="img-fluid w-100"
                     style="max-height: 520px; object-fit: cover;">
            @else
                <div class="bg-primary text-white d-flex justify-content-center align-items-center"
                     style="min-height: 320px;">
                    <span class="fs-5 fw-semibold">Tanpa Poster</span>
                </div>
            @endif
        </div>
    </div>

    {{-- Kolom Informasi Acara --}}
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <span class="badge badge-category mb-3">{{ $event->category->name }}</span>

                <h1 class="fw-bold mb-4">{{ $event->title }}</h1>

                <div class="row g-3 mb-4">
                    <div class="col-12 col-sm-6">
                        <div class="border rounded p-3 h-100 bg-light">
                            <small class="text-muted d-block mb-1">Tanggal Acara</small>
                            <strong class="fs-6">{{ date('d F Y', strtotime($event->event_date)) }}</strong>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="border rounded p-3 h-100 bg-light">
                            <small class="text-muted d-block mb-1">Kuota Peserta</small>
                            <strong class="fs-6">{{ number_format($event->quota) }} orang</strong>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="border rounded p-3 bg-light">
                            <small class="text-muted d-block mb-1">Lokasi</small>
                            <strong class="fs-6">{{ $event->location }}</strong>
                        </div>
                    </div>
                </div>

                <h5 class="fw-bold border-bottom pb-2 mb-3">Deskripsi Lengkap</h5>
                <p class="text-muted mb-0" style="white-space: pre-line;">{{ $event->description }}</p>
            </div>
        </div>
    </div>
</div>

{{-- Baris Tombol Aksi --}}
<div class="row mt-4">
    <div class="col-12">
        <a href="{{ url('/') }}" class="btn btn-primary fw-bold w-100 w-sm-auto">
            &larr; Kembali ke Katalog
        </a>
    </div>
</div>

@endsection
