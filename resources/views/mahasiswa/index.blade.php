@extends('layouts.app')

@section('content')
    <h4>Data Mahasiswa</h4>

    <form method="POST" action="{{ route('mahasiswa.store') }}">
        @csrf
        <input type="text" name="nim" placeholder="NIM" required>
        <input type="text" name="nama" placeholder="Nama" required>
        <input type="text" name="jurusan" placeholder="Jurusan" required>
        <button class="btn btn-primary btn-sm">Simpan</button>
    </form>

    <table class="table mt-3">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>

        @foreach ($data as $m)
            <tr>
                <td>{{ $m->nim }}</td>
                <td>{{ $m->nama }}</td>
                <td>{{ $m->jurusan }}</td>
                <td>
                    <form method="POST" action="{{ route('mahasiswa.destroy', $m->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
