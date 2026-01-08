@extends('layout.app')

@section('content')
    <div class="container-fluid">

        <!-- Judul -->
        <h1 class="h3 mb-4 text-gray-800">Laporan Mahasiswa</h1>

        <!-- TOTAL MAHASISWA -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Mahasiswa
                        </div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">
                            {{ $total }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABEL MAHASISWA PER JURUSAN -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    Jumlah Mahasiswa per Jurusan
                </h6>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>No</th>
                                <th>Jurusan</th>
                                <th>Jumlah Mahasiswa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($perJurusan as $index => $row)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $row->jurusan }}</td>
                                    <td>{{ $row->jumlah }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">
                                        Data tidak tersedia
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection
@section('scripts')
    <script>
        // Script khusus halaman laporan mahasiswa bisa ditambahkan di sini
    </script>
@endsection
File: resources/views/dashboard.blade.php
