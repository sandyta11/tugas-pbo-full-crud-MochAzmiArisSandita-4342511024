@extends('layouts.admin')

@push('title', 'Tambah Siswa')

@section('content')
<div class="page-heading">
    <h1 class="h3 mb-0 text-gray-800">Tambah Siswa</h1>
    <a href="{{ url('/student') }}" class="btn btn-danger shadow-sm">Kembali</a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Tambah Siswa</h6>
    </div>

    <form action="{{ url('/student/add') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card-body">
            @if(session('notifikasi'))
                <div class="alert alert-{{ session('type') }}">
                    {{ session('notifikasi') }}
                </div>
            @endif

            <div class="form-group">
                <label>NIM <span class="text-danger">*</span></label>
                <input type="text"
                       name="nim"
                       class="form-control @error('nim') is-invalid @enderror"
                       value="{{ old('nim') }}"
                       placeholder="Masukkan NIM"
                       required>
                @error('nim')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Nama <span class="text-danger">*</span></label>
                <input type="text"
                       name="nama"
                       class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama') }}"
                       placeholder="Masukkan Nama"
                       required>
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Email <span class="text-danger">*</span></label>
                <input type="email"
                       name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       placeholder="Masukkan Email"
                       required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Foto <span class="text-danger">*</span></label>
                <input type="file"
                       accept="image/png, image/jpeg, image/jpg"
                       id="foto"
                       name="foto"
                       class="form-control @error('foto') is-invalid @enderror"
                       required>
                <small class="text-muted">Format file: JPEG, JPG, atau PNG. Ukuran maksimal 2 MB.</small>
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Prodi <span class="text-danger">*</span></label>
                <select name="prodi" class="form-control @error('prodi') is-invalid @enderror" required>
                    <option value="">- Pilih Prodi -</option>
                    <option value="Teknik Informatika" {{ old('prodi') == 'Teknik Informatika' ? 'selected' : '' }}>Teknik Informatika</option>
                    <option value="Teknik Rekayasa Keamanan Siber" {{ old('prodi') == 'Teknik Rekayasa Keamanan Siber' ? 'selected' : '' }}>Teknik Rekayasa Keamanan Siber</option>
                    <option value="Teknik Rekayasa Perangkat Lunak" {{ old('prodi') == 'Teknik Rekayasa Perangkat Lunak' ? 'selected' : '' }}>Teknik Rekayasa Perangkat Lunak</option>
                </select>
                @error('prodi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="card-footer">
            <a href="{{ url('/student') }}" class="btn btn-danger">Batal</a>
            <button type="reset" class="btn btn-warning">Reset</button>
            <button type="submit" class="btn btn-success">Simpan</button>
        </div>
    </form>
</div>
@endsection

@push('addon-script-footer')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputFoto = document.getElementById('foto');
        if (!inputFoto) return;

        inputFoto.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;

            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            const maxSize = 2 * 1024 * 1024;

            if (!allowedTypes.includes(file.type)) {
                alert('Tipe file harus JPEG, JPG, atau PNG.');
                this.value = '';
                return;
            }

            if (file.size > maxSize) {
                alert('Ukuran foto maksimal 2 MB.');
                this.value = '';
            }
        });
    });
</script>
@endpush
