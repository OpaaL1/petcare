@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-1">Dashboard</h3>
    <p class="text-muted">Selamat datang, {{ Auth::user()->name }}.</p>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card text-bg-primary h-100">
                <div class="card-body">
                    <div class="fs-1 fw-bold">{{ $totalOwners }}</div>
                    <div>Total Pemilik</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-success h-100">
                <div class="card-body">
                    <div class="fs-1 fw-bold">{{ $totalPets }}</div>
                    <div>Total Hewan</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-warning h-100">
                <div class="card-body">
                    <div class="fs-1 fw-bold">{{ $totalServices }}</div>
                    <div>Total Layanan</div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <a href="{{ route('owners.create') }}" class="btn btn-outline-primary">+ Tambah Pemilik</a>
        <a href="{{ route('pets.create') }}" class="btn btn-outline-success">+ Tambah Hewan</a>
    </div>

    <div class="card">
        <div class="card-header">Hewan Terbaru</div>
        <div class="card-body">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr><th>Nama</th><th>Jenis</th><th>Pemilik</th></tr>
                </thead>
                <tbody>
                    @forelse ($latestPets as $pet)
                        <tr>
                            <td>{{ $pet->name }}</td>
                            <td>{{ $pet->species }}</td>
                            <td>{{ $pet->owner->name }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection