@extends('layouts.dashboard')

@section('content')
    <div class="card shadow">
        <div class="card-header">
            <h6 class="font-weight-bold text-primary">Tambah Mahasiswa</h6>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('mahasiswa.store') }}">
                @csrf

                <div class="form-group">
                    <label>NIM</label>
                    <input type="text" name="nim" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Jurusan</label>
                    <input type="text" name="jurusan" class="form-control" required>
                </div>

                <button class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
@endsection
