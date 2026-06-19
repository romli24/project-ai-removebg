@extends('landingpage.layouts.app')

@section('content')

<style>
    .stats-section{
        padding:50px 20px;
    }

    .stats-container{
        max-width:1200px;
        margin:auto;
    }

    .stats-title{
        text-align:center;
        margin-top:50px;
        margin-bottom:30px;
        font-size: 30px;
    }

    .stats-cards{
        display:grid;
        grid-template-columns:
            repeat(
                auto-fit,
                minmax(220px,1fr)
            );

        gap:20px;

        margin-bottom:40px;
    }

    .stat-card{
        background:white;

        border-radius:16px;

        padding:25px;

        text-align:center;

        box-shadow:
        0 8px 20px rgba(
            0,
            0,
            0,
            .08
        );
    }

    .stat-card h3{
        margin-bottom:10px;
    }

    .stat-card span{
        font-size:34px;
        font-weight:700;
    }
</style>
<section class="stats-section">

    <div class="stats-container">

        <h2 class="stats-title">
            Statistik Penggunaan
        </h2>

        <div class="stats-cards">

            <div class="stat-card">
                <h3>Total Proses</h3>
                <span>{{ $total }}</span>
            </div>

            <div class="stat-card">
                <h3>AI</h3>
                <span>{{ $ai }}</span>
            </div>

            <div class="stat-card">
                <h3>GrabCut</h3>
                <span>{{ $grabcut }}</span>
            </div>

            <div class="stat-card">
                <h3>Basic</h3>
                <span>{{ $basic }}</span>
            </div>

        </div>

        <div class="chart-wrapper">

            <canvas id="usageChart"></canvas>

        </div>

    </div>

</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx =
document.getElementById(
'usageChart'
);

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [
            'AI',
            'GrabCut',
            'Basic'
        ],

        datasets: [{

            label:
            'Jumlah Penggunaan',

            data: [
                {{ $ai }},
                {{ $grabcut }},
                {{ $basic }}
            ]

        }]

    },

    options: {

        responsive:true,

        plugins: {

            legend: {

                display:false

            }

        }

    }

});

</script>

@endsection
