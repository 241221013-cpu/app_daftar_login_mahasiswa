@extends('layouts.app')

@section('content')
    <h4>Laporan Mahasiswa</h4>
    <div class="card p-3">
        <h5>Total Mahasiswa</h5>
        <h1>{{ $total }}</h1>
    </div>
@endsection
