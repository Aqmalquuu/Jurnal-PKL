@extends('layouts.app')

@section('title', 'Laporan Kegiatan')

@section('content')
<section class="section">
    @if (session('success'))
    <div id="alert-success"
        class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3 px-4 py-3 mt-2 small"
        role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
    </div>

    <script>
        // Auto close after 3 seconds
        setTimeout(() => {
            const alert = document.getElementById('alert-success');
            if (alert) {
                // Bootstrap 5's alert closing animation
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 3000);
    </script>
    @endif
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-file-earmark-bar-graph-fill me-2"></i> Data Laporan Siswa
            </h5>
            <a href="{{ route('siswa.kegiatan.create') }}" class="btn btn-light btn-sm fw-semibold shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Kegiatan
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle" id="table1">
                    <thead>
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th class="text-center">Nama Siswa</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Waktu Mulai</th>
                            <th class="text-center">Waktu Selesai</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kegiatan as $no => $row)
                        <tr>
                            <td class="text-center">{{ $no + 1 }}</td>
                            <td class="text-center">{{ ucfirst($row->siswa->user->name) }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($row->waktu_mulai)->translatedFormat('d F Y') }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($row->waktu_mulai)->translatedFormat('H:i') }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($row->waktu_selesai)->translatedFormat('H:i') }}</td>
                            <td class="text-center">
                                <a href="{{ route('siswa.kegiatan.edit', $row->id) }}"
                                    class="btn btn-sm btn-warning me-1 shadow-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('siswa.kegiatan.destroy', $row->id) }}" method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger shadow-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                                <button type="button" class="btn btn-info btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#detailKegiatan{{ $row->id }}">
                                    Detail
                                </button>
                            </td>
                        </tr>
                        <!-- Modal Detail Kegiatan -->
                        <div class="modal fade" id="detailKegiatan{{ $row->id }}" tabindex="-1"
                            aria-labelledby="detailKegiatanLabel{{ $row->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg rounded-4 bg-dark text-light">

                                    <!-- Header -->
                                    <div class="modal-header bg-primary border-0 text-white rounded-top-4">
                                        <h5 class="modal-title fw-semibold" id="detailKegiatanLabel{{ $row->id }}">
                                            <i class="bi bi-info-circle-fill me-2"></i> Detail Kegiatan
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white shadow-none"
                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <!-- Body -->
                                    <div class="modal-body bg-dark-subtle text-light">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold small text-secondary">Nama lengkap</label>
                                                <div class="form-control bg-dark text-light border-0 shadow-sm rounded-3">
                                                    {{ $row->siswa->user->name }}
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold small text-secondary">Kelas</label>
                                                <div class="form-control bg-dark text-light border-0 shadow-sm rounded-3">
                                                    {{ $row->siswa->kelas->nama_kelas }}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold small text-secondary">DUDI</label>
                                                <div class="form-control bg-dark text-light border-0 shadow-sm rounded-3">
                                                    {{ $row->siswa->dudi->nama_dudi }}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold small text-secondary">Tanggal</label>
                                                <div class="form-control bg-dark text-light border-0 shadow-sm rounded-3">
                                                    {{ \Carbon\Carbon::parse($row->waktu_mulai)->translatedFormat('d F Y')}}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold small text-secondary">Waktu Mulai</label>
                                                <div class="form-control bg-dark text-light border-0 shadow-sm rounded-3">
                                                    {{ \Carbon\Carbon::parse($row->waktu_mulai)->translatedFormat('H:i:s') }}
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold small text-secondary">Waktu Selesai</label>
                                                <div class="form-control bg-dark text-light border-0 shadow-sm rounded-3">
                                                    {{ \Carbon\Carbon::parse($row->waktu_selesai)->translatedFormat('H:i:s') }}
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <label class="form-label fw-semibold small text-secondary">Kegiatan</label>
                                                <div class="form-control bg-dark text-light border-0 shadow-sm rounded-3" style="min-height: 100px;">
                                                    {{ $row->kegiatan }}
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <label class="form-label fw-semibold small text-secondary">Catatan Pembimbing</label>
                                                <div class="form-control bg-dark text-light border-0 shadow-sm rounded-3" style="min-height: 100px;">
                                                    {{ $row->catatan_pembimbing ?? '-' }}
                                                </div>
                                            </div>

                                            <div class="col-md-12 text-center">
                                                <label class="form-label fw-semibold small text-secondary d-block mb-2">Dokumentasi</label>
                                                @if ($row->dokumentasi)
                                                <img src="{{ asset('storage/' . $row->dokumentasi) }}"
                                                    alt="Dokumentasi"
                                                    class="img-fluid rounded-4 shadow border border-secondary"
                                                    style="max-width: 70%; object-fit: cover;">
                                                @else
                                                <div class="text-muted fst-italic">Tidak ada dokumentasi</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Footer -->
                                    <div class="modal-footer bg-dark border-0 rounded-bottom-4">
                                        <button type="button" class="btn btn-outline-light fw-semibold shadow-sm px-4"
                                            data-bs-dismiss="modal">
                                            <i class="bi bi-x-circle me-1"></i> Tutup
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="bi bi-info-circle me-1"></i> Belum ada data Laporan Siswa.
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