@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Edit Jadwal Pertemuan</h3>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('appointments.update', $appointment) }}" method="POST">
                @method('PUT')
                @include('appointments._form')
            </form>
        </div>
    </div>
</div>
@endsection 