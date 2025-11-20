@extends('layouts.app')

@section('title', 'Edit Kelas')

@section('content')
    <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
        </a>
    </header>

    <div class="page-heading d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Tambah Dunia Industri</h3>
    </div>

    <div class="page-content">
        <section class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <form action="{{ route('admin.kelas.update', $kelas->id) }}" method="POST">
                            @csrf @method('put')
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label for="nama_kelas" class="form-label fw-semibold">Nama kelas</label>
                                    <input type="text" name="nama_kelas" id="nama_kelas"
                                        class="form-control"
                                        value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required>
                                    @error('nama_kelas')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-1"></i> Update Data
                                </button>
                                <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary ms-2">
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