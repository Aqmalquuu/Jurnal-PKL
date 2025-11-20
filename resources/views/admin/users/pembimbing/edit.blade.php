@extends('layouts.app')

@section('title', 'Edit Pembimbing')

@section('content')
    <div class="page-content">
        <section class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <form action="{{ route('admin.pembimbing.update', $pembimbing->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row g-3">

                                <div class="col-md-12">
                                    <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                                    <input type="text" name="name" id="name"
                                        class="form-control"
                                        value="{{ old('name', $pembimbing->name) }}" placeholder="Masukkan Nama Lengkap">
                                    @error('name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <label for="email" class="form-label fw-semibold">Email</label>
                                    <input type="text" name="email" id="email"
                                        class="form-control"
                                        value="{{ old('email', $pembimbing->email) }}" placeholder="Masukkan Email">
                                    @error('email')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <label for="password" class="form-label fw-semibold">Password</label>
                                    <input type="password" name="password" id="password"
                                        class="form-control"
                                        value="{{ old('password') }}" placeholder="Masukkan Password">
                                    @error('password')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-1"></i> Simpan Data
                                </button>
                                <a href="{{ route('admin.pembimbing.index') }}" class="btn btn-secondary ms-2">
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