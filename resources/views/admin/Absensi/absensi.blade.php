@extends('layouts.app')

@section('title', 'Laporan Absensi')

@section('content')
<section class="section">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-person-fill me-2"></i> Data Laporan Absensi
            </h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle" id="table1">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 60px;">No</th>
                            <th class="text-center">Nama Siswa</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Waktu Masuk</th>
                            <th class="text-center">Waktu Keluar</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($absensi as $no => $row)
                        <tr>
                            <td class="text-center">{{ $no + 1 }}</td>
                            <td class="text-center">{{ ucfirst($row->siswa->user->name) }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($row->waktu_masuk)->translatedFormat('d F Y') }}</td>
                            <td class="text-center">{{ $row->waktu_masuk ? \Carbon\Carbon::parse($row->waktu_masuk)->translatedFormat('H:i') : '-' }}</td>
                            <td class="text-center">{{ $row->waktu_keluar ? \Carbon\Carbon::parse($row->waktu_keluar)->translatedFormat('H:i') : '-' }}</td>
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
                            <td class="text-center">{{ $row->keterangan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-info-circle me-1"></i> Belum ada data Laporan Absensi.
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