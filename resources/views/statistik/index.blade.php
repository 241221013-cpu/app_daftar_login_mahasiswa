@extends('layouts.app')

@section('content')
    <h4>Statistik Mahasiswa</h4>

    <canvas id="chart" width="400" height="200"></canvas>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        new Chart(document.getElementById('chart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($data->pluck('jurusan')) !!},
                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: {!! json_encode($data->pluck('total')) !!},
                }]
            }
        });
    </script>
@endsection
