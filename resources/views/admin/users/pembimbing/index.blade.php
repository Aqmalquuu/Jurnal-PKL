@extends('layouts.app')

@section('title', 'Pembimbing')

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
                {{ session('error   ') }}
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
                <h5 class="mb-0">
                    <i class="bi bi-mortarboard me-2"></i> Data Pembimbing
                </h5>
                <a href="{{ route('admin.pembimbing.create') }}" class="btn btn-light btn-sm fw-semibold shadow-sm px-4 py-2">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Pembimbing
                </a>
            </div>
            <div class="card-body">
                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pembimbing as $data)
                            <tr>
                                <td>{{ $loop->iteration}}</td>
                                <td>{{ ucfirst($data->name) }}</td>
                                <td>{{ $data->email }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.pembimbing.edit', $data->id) }}" class="btn btn-sm btn-warning me-2">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.pembimbing.destroy', $data->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus pembimbing ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="bi bi-info-circle me-1"></i> Belum ada data pembimbing
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </section>
@endsection