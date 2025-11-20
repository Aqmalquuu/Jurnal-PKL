@extends('layouts.app')

@section('title', 'Absensi Siswa')

@section('content')
<section class="section">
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
                    <small class="text-white dark:text-gray-300 mb-0">
                        Kelas: {{ $siswa->kelas->nama_kelas }}
                    </small>
                    <small class="text-white dark:text-gray-300">
                        DUDI: {{ $siswa->dudi->nama_dudi }}
                    </small>
                </div>
            </div>
        </div>

        <div class="card-body">
            {{-- Tabel Absensi --}}
            <div class="table-responsive">
                <table class="table table-striped align-middle" id="table1">
                    <thead>
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Waktu Masuk</th>
                            <th class="text-center">Waktu Pulang</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($absensi as $no => $row)
                        <tr>
                            <td class="text-center">{{ $no + 1 }}</td>

                            <td class="text-center">
                                {{ \Carbon\Carbon::parse($row->tanggal)->format('d F Y') }}
                            </td>

                            <td class="text-center">
                                {{ $row->waktu_masuk ? \Carbon\Carbon::parse($row->waktu_masuk)->format('H:i:s') : '-' }}
                            </td>

                            <td class="text-center">
                                {{ $row->waktu_keluar ? \Carbon\Carbon::parse($row->waktu_keluar)->format('H:i:s') : '-' }}
                            </td>

                            <td class="text-center">
                                @php
                                $status = strtolower($row->status ?? '-');
                                $badgeClass = match ($status) {
                                'hadir' => 'bg-success',
                                'alpa' => 'bg-danger',
                                'izin' => 'bg-warning text-dark',
                                'sakit' => 'bg-warning text-dark',
                                'libur' => 'bg-orange text-white',
                                default => 'bg-secondary'
                                };
                                @endphp
                                <span class="badge {{ $badgeClass }} status-badge">{{ ucfirst($status) }}</span>
                            </td>

                            <td class="text-center">
                                {{ $row->keterangan ?? '-' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-info-circle"></i> Belum ada data absensi.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Tombol Kembali --}}
            <div class="mt-3">
                <a href="{{ route('pembimbing.siswa.index') }}"
                    class="btn btn-secondary btn-sm shadow-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

        </div>
    </div>
</section>
@endsection