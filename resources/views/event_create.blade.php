@extends('layouts.app')

@section('content')
<div class="container mt-5 mb-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h5>Formulir Tambah Acara Baru</h5>
        </div>

        <div class="card-body">

          <form action="/event/store" method="POST" enctype="multipart/form-data"> 
                @csrf

                <!-- Dropdown Kategori -->
                <div class="mb-3">
                    <label>Pilih Kategori</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- Pilih --</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label>Judul</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Tanggal</label>
                    <input type="date" name="event_date" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Lokasi</label>
                    <input type="text" name="location" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Kuota</label>
                    <input type="number" name="quota" class="form-control @error('quota') is-invalid @enderror" min="1" max="99999" required>
                    @error('quota')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Maksimal 99.999 peserta.</small>
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Poster Acara (Maks. 2MB)</label>
                    {{-- Tempat penampung gambar sementara (Cermin Ajaib) --}}
                    <img class="img-preview img-fluid mb-2 rounded shadow-sm border" style="display: none; max-height: 250px;">
                    <input type="file" class="form-control" id="poster" name="poster" accept="image/*" onchange="previewImage()">
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Simpan
                </button>

            </form>

        </div>
    </div>
</div>

<script>
    function previewImage() {
        const image = document.querySelector('#poster');
        const imgPreview = document.querySelector('.img-preview');
        
        imgPreview.style.display = 'block';
        
        const oFReader = new FileReader();
        oFReader.readAsDataURL(image.files[0]);
        
        oFReader.onload = function(oFREvent) {
            imgPreview.src = oFREvent.target.result;
        }
    }
</script>
@endsection
