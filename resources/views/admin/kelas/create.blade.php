@extends('layouts.app')

@section('title', 'Tambah Kelas')

@section('content')
    <div class="page-content">
        <section class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <form action="{{ route('admin.kelas.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">

                                <div class="col-md-12">
                                    <label for="nama_kelas" class="form-label fw-semibold">Nama kelas</label>
                                    <input type="text" name="nama_kelas" id="nama_kelas"
                                        class="form-control"
                                        value="{{ old('nama_kelas') }}" placeholder="Masukkan nama Kelas">
                                    @error('nama_kelas')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-1"></i> Simpan Data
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