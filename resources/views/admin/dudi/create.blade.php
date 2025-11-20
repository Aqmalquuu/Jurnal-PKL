@extends('layouts.app')

@section('title', 'Tambah Industri')

@section('content')
<header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
        <i class="bi bi-justify fs-3"></i>
    </a>
</header>

<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="{{ route('admin.dudi.store') }}" method="POST">
                        @csrf @method('post')
                        <div class="row-6">

                            <div class="col-12">
                                <label for="nama_dudi" class="form-label fw-semibold">Nama DUDI</label>
                                <input type="text" name="nama_dudi" id="nama_dudi" class="form-control"
                                    value="{{ old('nama_dudi') }}" placeholder="Masukkan nama Dunia Industri">
                                @error('nama_dudi')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="bidang_usaha" class="form-label fw-semibold">Bidang Usaha</label>
                                <input type="text" name="bidang_usaha" id="bidang_usaha" class="form-control"
                                    value="{{ old('bidang_usaha') }}" placeholder="Masukkan bidang usaha">
                                @error('bidang_usaha')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="alamat" class="form-label fw-semibold">Alamat</label>
                                <textarea name="alamat" id="alamat" rows="3" class="form-control"
                                    placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                                @error('alamat')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="nama_direktur" class="form-label fw-semibold">Nama Direktur</label>
                                <input type="text" name="nama_direktur" id="nama_direktur" class="form-control"
                                    value="{{ old('nama_direktur') }}" placeholder="Masukkan nama direktur">
                                @error('nama_direktur')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="nama_pembimbing" class="form-label fw-semibold">Nama Pembimbing</label>
                                <input type="text" name="nama_pembimbing" id="nama_pembimbing" class="form-control"
                                    value="{{ old('nama_pembimbing') }}" placeholder="Masukkan nama pembimbing">
                                @error('nama_pembimbing')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="kontak" class="form-label fw-semibold">Kontak</label>
                                <input type="text" name="kontak" id="kontak" class="form-control"
                                    value="{{ old('kontak') }}" placeholder="Masukkan nomor telepon / email">
                                @error('kontak')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Simpan Data
                            </button>
                            <a href="{{ route('admin.dudi.index') }}" class="btn btn-secondary ms-2">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection