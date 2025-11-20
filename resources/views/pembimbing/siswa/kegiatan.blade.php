@extends('layouts.app')

@section('title', 'Kegiatan Siswa')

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
        <div class="card-header d-flex justify-content-between align-items-center 
            rounded-top bg-primary text-white dark:bg-dark dark:text-light">
            <div class="d-flex align-items-center">
                {{-- FOTO PROFIL --}}
                @if($siswa->foto)
                <img src="{{ asset('storage/' . $siswa->foto) }}"
                    alt="Foto Profil"
                    class="rounded-circle shadow-sm me-3 border"
                    style="width: 60px; height: 60px; object-fit: cover;">
                @else
                <div class="rounded-circle bg-primary text-white 
                        dark:bg-secondary dark:text-light
                        d-flex justify-content-center align-items-center me-3 shadow-sm"
                    style="width: 60px; height: 60px; font-size: 22px; font-weight: bold;">
                    {{ strtoupper(substr($siswa->user->name, 0, 1)) }}
                </div>
                @endif
                <div class="d-flex flex-column">
                    <h6 class="mb-1 fw-bold text-white dark:text-light">
                        {{ $siswa->user->name }}
                    </h6>
                    <small class="text-white">
                        Kelas: {{ $siswa->kelas->nama_kelas }}
                    </small>
                    <small class="text-white">
                        DUDI: {{ $siswa->dudi->nama_dudi }}
                    </small>
                </div>
            </div>
        </div>


        <div class="card-body">
            <div class="table-responsive mt-3">
                <table class="table align-middle table-striped" id="table1">
                    <thead>
                        <tr>
                            <th style="width: 60px;">No</th>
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
                            <td class="text-center">{{ \Carbon\Carbon::parse($row->waktu_mulai)->translatedFormat('d F Y') }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($row->waktu_mulai)->translatedFormat('H:i:s') }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($row->waktu_selesai)->translatedFormat('H:i:s') }}</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-info btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#detailKegiatan{{ $row->id }}">
                                    Detail
                                </button>
                                <button type="button" class="btn btn-warning btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#catatanPembimbing{{ $row->id }}">
                                    Catatan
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
                                    </div>

                                    <!-- Body -->
                                    <div class="modal-body bg-dark-subtle text-light">
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <label class="form-label fw-semibold small text-secondary">Tanggal</label>
                                                <div class="form-control bg-dark text-light border-0 shadow-sm rounded-3" style="min-height: 20px;">
                                                    {{ \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d F Y') }}
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold small text-secondary">Waktu Mulai</label>
                                                <div class="form-control bg-dark text-light border-0 shadow-sm rounded-3" style="min-height: 20px;">
                                                    {{ \Carbon\Carbon::parse( $row->waktu_mulai)->translatedFormat('H:i:s') }}
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold small text-secondary">Waktu Selesai</label>
                                                <div class="form-control bg-dark text-light border-0 shadow-sm rounded-3" style="min-height: 20px;">
                                                    {{ \Carbon\Carbon::parse($row->waktu_selesai)->translatedFormat('H:i:s') }}
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <label class="form-label fw-semibold small text-secondary">Kegiatan Siswa</label>
                                                <div class="form-control bg-dark text-light border-0 shadow-sm rounded-3" style="min-height: 100px;">
                                                    {{ $row->kegiatan ?? '-' }}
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
                        <!-- Modal Catatan Pembimbing -->
                        <div class="modal fade" id="catatanPembimbing{{ $row->id }}" tabindex="-1"
                            aria-labelledby="catatanPembimbing{{ $row->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg rounded-4 bg-dark text-light">
                                    <!-- Header -->
                                    <div class="modal-header bg-primary border-0 text-white rounded-top-4">
                                        <h5 class="modal-title fw-semibold" id="catatanPembimbing{{ $row->id }}">
                                            <i class="bi bi-pen me-1"></i> Catatan Kegiatan
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white shadow-none"
                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <!-- Body -->
                                    <form action="{{ route('pembimbing.siswa.kegiatan.update', $row->id) }}" method="post">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body bg-dark-subtle text-light">
                                            <div class="row g-3">
                                                <div class="col-md-12">
                                                    <label class="form-label fw-semibold small text-secondary">Catatan Pembimbing</label>
                                                    <textarea name="catatan_pembimbing" id="catatan_pembimbing" class="form-control" rows="4"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-dark border-0 rounded-bottom-4">
                                            <button type="submit" class="btn btn-primary fw-semibold shadow-sm px-4">
                                                <i class="fa-solid fa-paper-plane me-1"></i> Kirim
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-info-circle"></i> Belum ada kegiatan diinput.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-0 rounded-bottom-4">
                <a href="{{ route('pembimbing.siswa.index') }}"
                    class="btn btn-secondary btn-sm shadow-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</section>
@endsection