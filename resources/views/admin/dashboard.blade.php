@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('page-title')

Dashboard

@endsection

@section('page-content')

<div class="dashboard-grid">

    <div class="stat-card">

        <div>

            <small>Total Pengaduan</small>

            <h2>{{ $total }}</h2>

        </div>

        <span>📄</span>

    </div>

    <div class="stat-card blue">

        <div>

            <small>Diproses</small>

            <h2>{{ $proses }}</h2>

        </div>

        <span>⚙️</span>

    </div>

    <div class="stat-card green">

        <div>

            <small>Selesai</small>

            <h2>{{ $selesai }}</h2>

        </div>

        <span>✅</span>

    </div>

    <div class="stat-card red">

        <div>

            <small>Menunggu</small>

            <h2>{{ $pending }}</h2>

        </div>

        <span>⏳</span>

    </div>

</div>

<div class="dashboard-content">

    <div class="dashboard-panel">

        <div class="panel-header">

            <h3>Grafik Pengaduan</h3>

        </div>

        <div class="chart-wrapper">

            <canvas id="pengaduanChart"></canvas>

        </div>

    </div>

    <div class="dashboard-panel">

        <div class="panel-header">

            <h3>Pengaduan Terbaru</h3>

        </div>

        <ul class="activity-list">

            @forelse($latest as $item)

                <li>

                    <div class="activity-title">

                        {{ $item->judul }}

                    </div>

                    <div class="activity-meta">

                        {{ $item->user->name }}

                        •

                        {{ $item->kategori->nama }}

                    </div>

                    <span class="status-badge {{ $item->status }}">

                        {{ ucfirst($item->status) }}

                    </span>

                </li>

            @empty

                <li>

                    Belum ada pengaduan.

                </li>

            @endforelse

        </ul>

    </div>

</div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('pengaduanChart');

new Chart(ctx, {

    type: 'line',

    data: {

        labels: [

            'Jan',
            'Feb',
            'Mar',
            'Apr',
            'Mei',
            'Jun'

        ],

        datasets: [{

            label: 'Jumlah Pengaduan',

            data: [

                12,
                19,
                9,
                15,
                21,
                18

            ],

            borderWidth:3,

            tension:.4,

            fill:true

        }]

    },

    options:{

        responsive:true,

        maintainAspectRatio:false,

        plugins:{

            legend:{

                display:false

            }

        }

    }

});

</script>

@endpush