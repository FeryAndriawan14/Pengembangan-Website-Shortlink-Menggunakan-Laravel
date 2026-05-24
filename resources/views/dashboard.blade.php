@extends('layout.main')

@section('content')
    <div class="container mt-4">
        <!-- Header -->
        <p class="m-b-0">Welcome to Pusdatin,</p>
        <header class="mb-4">
            <h1 class="display-4">Dashboard</h1>
        </header>

        <!-- Chart Section -->
        <section class="mb-5">
            <h2 class="h3 mb-4">URL Visit Chart</h2>
            <div class="row">
                <!-- Line Chart -->
                <div class="col-md-6 mb-4">
                    <div class="chart-container" style="position: relative; height: 400px;">
                        <div id="lineChart"></div>
                    </div>
                </div>
                <!-- Doughnut Chart -->
                <div class="col-md-6 mb-4">
                    <div class="chart-container" style="position: relative; height: 400px;">
                        <div id="pieChart"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- URL Stats Section -->
        <section class="mb-5">
            <div class="row">
                <div class="col-md-12 mb-4">
                    <h3>Information</h3>
                    <p class="lead">Draft URLs: <strong>{{ $draftCount }}</strong></p>
                    <p class="lead">Online URLs: <strong>{{ $onlineCount }}</strong></p>
                </div>
            </div>
        </section>

        <!-- URL List Section -->
        <section>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th colspan="3" class="text-center h3 mb-3">URL List</th>
                        </tr>
                        <tr>
                            <th>Short URL</th>
                            <th>Status</th>
                            <th>Visits</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($urls as $url)
                            <tr>
                                <td>
                                    <a href="{{ route('myurl.index', $url->short_url) }}" class="text-primary">
                                        {{ $url->short_url }}
                                    </a>
                                </td>
                                <td>
                                    @if ($url->status == 'draft')
                                        <i class="fas fa-file-alt"></i> Draft
                                    @elseif($url->status == 'online')
                                        <i class="fas fa-globe" style="color: #28a745; font-size: 1.2em;"></i> Online
                                    @else
                                        {{ ucfirst($url->status) }}
                                    @endif
                                </td>
                                <td>{{ $url->visits }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">No URLs available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- JavaScript for Highcharts -->
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/series-label.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/highcharts-3d.js"></script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pieChartData = @json($pieChartData);
            const lineChartData = @json($lineChartData);

            // Doughnut Chart (Draft vs Online)
            Highcharts.chart('pieChart', {
                chart: {
                    type: 'pie'
                },
                title: {
                    text: 'URL Status Distribution'
                },
                series: [{
                    name: 'URLs',
                    colorByPoint: true,
                    data: [{
                        name: pieChartData.labels[0],
                        y: pieChartData.data[0],
                        sliced: true,
                        selected: true
                    }, {
                        name: pieChartData.labels[1],
                        y: pieChartData.data[1]
                    }]
                }]
            });

            // Line Chart (Visits Over Time)
            Highcharts.chart('lineChart', {
                chart: {
                    type: 'line'
                },
                title: {
                    text: 'Visits Over Time'
                },
                xAxis: {
                    categories: lineChartData.map(item => item.created_at),
                    title: {
                        text: 'Date'
                    }
                },
                yAxis: {
                    title: {
                        text: 'Number of Visits'
                    }
                },
                series: [{
                    name: 'Visits',
                    data: lineChartData.map(item => item.visits),
                    lineWidth: 3,
                    marker: {
                        enabled: false
                    },
                    animation: {
                        duration: 1000,
                        easing: 'easeOutBounce'
                    }
                }]
            });
        });
    </script>
@endsection
