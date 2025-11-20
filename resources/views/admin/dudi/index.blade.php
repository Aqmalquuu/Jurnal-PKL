@extends('layouts.app')

@section('title', 'Kelola Industri')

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
        <i class="bi bi-patch-exclamation-fill me-2"></i>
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

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-building me-2"></i> Data Dunia Industri
            </h5>
            <a href="{{ route('admin.dudi.create') }}" class="btn btn-light btn-sm fw-semibold shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Industri
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle" id="table1">
                    <thead>
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Nama Dudi</th>
                            <th>Bidang Usaha</th>
                            <th>Alamat</th>
                            <th>Nama Direktur</th>
                            <th>Nama Pembimbing</th>
                            <th>Kontak</th>
                            <th style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dudi as $no => $row)
                        <tr>
                            <td class="text-center">{{ $no + 1 }}</td>
                            <td>{{ ucfirst($row->nama_dudi) }}</td>
                            <td>{{ $row->bidang_usaha }}</td>
                            <td>{{ $row->alamat }}</td>
                            <td>{{ $row->nama_direktur }}</td>
                            <td>{{ $row->nama_pembimbing }}</td>
                            <td>{{ $row->kontak }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.dudi.edit', $row->id) }}"
                                    class="btn btn-sm btn-warning me-1 shadow-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('admin.dudi.destroy', $row->id) }}" method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus DUDI ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger shadow-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-info-circle me-1"></i> Belum ada data Dunia Industri.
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