@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<section class="section">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-person-fill me-2"></i> Data Siswa
            </h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle" id="table1">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 60px;">No</th>
                            <th class="text-center">Nama Siswa</th>
                            <th class="text-center">Nis</th>
                            <th class="text-center">Jenis Kelamin</th>
                            <th class="text-center">Kelas</th>
                            <th class="text-center">Nama DUDI</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($siswa as $no => $row)
                        <tr>
                            <td class="text-center">{{ $no + 1 }}</td>
                            <td>{{ ucfirst($row->user->name) }}</td> 
                            <td class="text-center">{{ $row->nis ?? '-' }}</td> 
                            <td class="text-center">{{ ucfirst($row->jenis_kelamin) }}</td>  
                            <td class="text-center">{{ ucfirst($row->kelas->nama_kelas) }}</td>
                            <td>{{ $row->dudi->nama_dudi ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('pembimbing.siswa.kegiatan', $row->id) }}"
                                    class="btn btn-sm btn-secondary me-1 shadow-sm">
                                    <i class="bi bi-journal-text"></i> Kegiatan
                                </a>
                                <a href="{{ route('pembimbing.siswa.absensi', $row->id) }}"
                                    class="btn btn-sm btn-primary me-1 shadow-sm">
                                    <i class="bi bi-list-check"></i> Absensi
                                </a>

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-info-circle me-1"></i> Belum ada data siswa.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
