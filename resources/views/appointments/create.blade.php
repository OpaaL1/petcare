@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Tambah Jadwal Pertemuan</h3>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('appointments.store') }}" method="POST">
                @include('appointments._form')
            </form>
        </div>
    </div>
</div>
@endsection