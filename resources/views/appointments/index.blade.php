@extends('layouts.app')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Jadwal Pertemuan</h3>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary">+ Tambah Jadwal Pertemuan</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Hewan</th>
                        <th>Layanan</th>
                        <th>Tanggal & Jam</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($appointments as $appointment)
                        <tr>
                            <td>{{ $appointments->firstItem() + $loop->index }}</td>
                            <td>{{ $appointment->pet->name ?? '-' }}</td>
                            <td>{{ $appointment->service->name ?? '-' }}</td>
                            <td>{{ $appointment->appointment_date->format('d-m-Y H:i') }}</td>
                            <td>
                                @php
                                    $badge = match ($appointment->status) {
                                        'selesai' => 'bg-success',
                                        'dibatalkan' => 'bg-danger',
                                        default => 'bg-warning text-dark',
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">{{ ucfirst($appointment->status) }}</span>
                            </td>
                            <td>{{ $appointment->notes ?? '-' }}</td>
                            <td>
                                <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('appointments.destroy', $appointment) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Hapus jadwal pertemuan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $appointments->links() }}
        </div>
    </div>
</div>
@endsection