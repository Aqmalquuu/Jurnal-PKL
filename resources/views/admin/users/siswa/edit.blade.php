@extends('layouts.app')

@section('title', 'Edit Siswa')

@section('content')
    <div class="page-content">
        <section class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row g-3">

                                <div class="col-md-12">
                                    <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                                    <input type="text" name="name" id="name"
                                        class="form-control"
                                        value="{{ old('name', $siswa->user->name) }}" placeholder="Masukkan Nama Lengkap">
                                    @error('name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <label for="email" class="form-label fw-semibold">Email</label>
                                    <input type="text" name="email" id="email"
                                        class="form-control"
                                        value="{{ old('email', $siswa->user->email) }}" placeholder="Masukkan Email">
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
                                <div class="col-md-12">
                                    <label for="nama_kelas" class="form-label fw-semibold">Kelas</label>
                                    <select class="form-control" name="nama_kelas" id="nama_kelas">
                                        <option value="">-- Pilih Kelas --</option>
                                        @foreach ($kelas as $data)
                                            <option value="{{ $data->id }}" {{ old('id_kelas', $siswa->id_kelas) ==  $data->id ? 'selected' : '' }}>{{ $data->nama_kelas }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label for="nama_dudi" class="form-label fw-semibold">Dunia Industri</label>
                                    <select class="form-control" name="nama_dudi" id="nama_dudi">
                                        <option value="">-- Pilih Dunia Industri --</option>
                                        @foreach ($dudi as $data)
                                            <option value="{{ $data->id }}" {{ old('id_dudi', $siswa->id_dudi) ==  $data->id ? 'selected' : '' }}>{{ $data->nama_dudi }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label for="nama_pembimbing" class="form-label fw-semibold">Nama Pembimbing</label>
                                    <select class="form-control" name="nama_pembimbing" id="nama_pembimbing">
                                        <option value="">-- Pilih Pembimbing --</option>
                                        @foreach ($pembimbing as $data)
                                            <option value="{{ $data->id }}" {{ old('id_pembimbing', $siswa->id_pembimbing) ==  $data->id ? 'selected' : '' }}>{{ $data->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label for="nis" class="form-label fw-semibold">Nis</label>
                                    <input type="text" name="nis" id="nis"
                                        class="form-control"
                                        value="{{ old('nis', $siswa->nis) }}" placeholder="Masukkan Nis">
                                    @error('nis')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <label for="tempat_lahir" class="form-label fw-semibold">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" id="tempat_lahir"
                                        class="form-control"
                                        value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}" placeholder="Masukkan Tempat Lahir">
                                    @error('tempat_lahir')
                                        <div class="tempat_lahir">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <label for="tanggal_lahir" class="form-label fw-semibold">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                                        class="form-control"
                                        value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}" placeholder="Masukkan Tanggal Lahir">
                                    @error('tanggal_lahir')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <label for="jenis_kelamin" class="form-label fw-semibold">Jenis Kelamin</label>
                                    <select class="form-control" name="jenis_kelamin" id="jenis_kelamin">
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="laki-laki" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="perempuan" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label for="alamat" class="form-label fw-semibold">Alamat</label>
                                    <textarea class="form-control" name="alamat" id="alamat">{{ old('alamat', $siswa->alamat) }}</textarea>
                                    @error('alamat')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-1"></i> Simpan Data
                                </button>
                                <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary ms-2">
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