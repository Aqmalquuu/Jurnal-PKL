@extends('layouts.app')

@section('title', 'Absensi')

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
    @if (session('error'))
    <div id="alert-danger"
        class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3 px-4 py-3 mt-2 small"
        role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('error') }}
    </div>

    <script>
        // Auto close after 3 seconds
        setTimeout(() => {
            const alert = document.getElementById('alert-danger');
            if (alert) {
                // Bootstrap 5's alert closing animation
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 3000);
    </script>
    @endif
    @if ($errors->any())
    <div id="alert-danger"
        class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3 px-4 py-3 mt-2 small"
        role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ $errors->first() }}
    </div>

    <script>
        // Auto close after 3 seconds
        setTimeout(() => {
            const alert = document.getElementById('alert-danger');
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
                <i class="bi bi-file-earmark-bar-graph-fill me-2"></i> Data Absensi
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('siswa.absensi.store') }}" method="POST" class="mt-4 mb-4">
                @csrf
                <div class="row">
                    <div class="col-3">
                        <div class="form-group">
                            <label for="status" class="form-label fw-semibold">Status</label>
                            <select name="status" id="status" class="form-select shadow-sm" required>
                                <option value="" selected disabled>-- Pilih Status --</option>
                                <option value="hadir">Hadir</option>
                                <option value="izin">Izin</option>
                                <option value="sakit">Sakit</option>
                                <option value="libur">Libur</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="form-group">
                            <label for="keterangan" class="form-label fw-semibold">Keterangan</label>
                            <input type="text" name="keterangan" id="keterangan" class="form-control shadow-sm" disabled>
                        </div>
                    </div>
                    <div class="col-3">
                        <button type="submit" class="btn btn-primary" style="margin-top: 32px;"> Simpan </button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle" id="table1">
                    <thead>
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th class="text-center">Nama Siswa</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Waktu Masuk</th>
                            <th class="text-center">Waktu Keluar</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Keterangan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($absensi as $no => $row)
                        <tr>
                            <td class="text-center">{{ $no + 1 }}</td>
                            <td class="text-center">{{ ucfirst($row->siswa->user->name ?? '-') }}</td>
                            <td class="text-center">{{ $row->tanggal ? \Carbon\Carbon::parse($row->tanggal)->format('d F Y') : '-' }}</td>
                            <td class="text-center">{{ $row->waktu_masuk ? \Carbon\Carbon::parse($row->waktu_masuk)->format('H:i') : '-' }}</td>
                            <td class="text-center">{{ $row->waktu_keluar ? \Carbon\Carbon::parse($row->waktu_keluar)->format('H:i') : '-' }}</td>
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
                            <td class="text-center">
                                @if ($row->status == 'hadir' && $row->waktu_keluar == null)
                                <a href="{{ route('siswa.absensi.pulang', $row->id) }}" class="btn btn-success btn-sm">Pulang</a>
                                @else
                                <span class="badge bg-secondary">Selesai</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="bi bi-info-circle me-1"></i> Belum ada data Absensi
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<script>
    const statusSelect = document.getElementById('status');
    const keteranganInput = document.getElementById('keterangan');

    statusSelect.addEventListener('change', function() {
        if (this.value === 'hadir' || this.value === '') {
            keteranganInput.value = '';
            keteranganInput.disabled = true;
            keteranganInput.placeholder = 'Tidak perlu diisi';
        } else {
            keteranganInput.disabled = false;
            keteranganInput.placeholder = 'Tuliskan keterangan';
        }
    });
</script>
@endsection