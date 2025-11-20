@extends('layouts.app')

@section('title', 'Edit Kegiatan')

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
                        <form action="{{ route('siswa.kegiatan.update', $kegiatan->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf 
                            @method('PUT')
                            <div class="row g-3">

                                <div class="col-md-12">
                                    <label for="waktu_mulai" class="form-label fw-semibold">Waktu Mulai</label>
                                    <input type="datetime-local" name="waktu_mulai" id="waktu_mulai" class="form-control"
                                        value="{{ old('waktu_mulai', $kegiatan->waktu_mulai) }}" placeholder="Masukkan Waktu Mulai">
                                    @error('waktu_mulai')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label for="waktu_selesai" class="form-label fw-semibold">Waktu Selesai</label>
                                    <input type="datetime-local" name="waktu_selesai" id="waktu_selesai"
                                        class="form-control" value="{{ old('waktu_selesai', $kegiatan->waktu_selesai) }}"
                                        placeholder="Masukkan Waktu Selesai">
                                    @error('waktu_selesai')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label for="kegitaan" class="form-label fw-semibold">Kegiatan</label>
                                    <textarea name="kegiatan" id="kegiatan" rows="3" class="form-control"
                                        placeholder="Masukan Kegiatan Anda">{{ old('kegiatan', $kegiatan->kegiatan) }}</textarea>
                                    @error('kegiatan')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label for="dokumentasi" class="form-label fw-semibold">Dokumentasi</label><br>
                                    <img src="{{ asset('storage/'. $kegiatan->dokumentasi) }}" alt="Dokumentasi" width="300px">
                                    <input type="file" name="dokumentasi" id="dokumentasi" class="form-control">
                                    @error('dokumentasi')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-1"></i> Simpan Data
                                </button>
                                <a href="{{ route('siswa.kegiatan.index') }}" class="btn btn-secondary ms-2">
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