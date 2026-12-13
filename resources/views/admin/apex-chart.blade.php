@extends('admin.layouts.app')
@section('title', 'Grafik Pembelajaran')
@section('breadcrumb-parent', 'Charts')
@section('breadcrumb', 'Chartjs')
@section('header-title', 'Chartjs')
@section('content')
<div class="main-content"><div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-body">
                    
                                    <h4 class="card-title">Pendaftar per Bulan</h4>
                                    <p class="card-subtitle mb-4">Jumlah pendaftaran kursus setiap bulan.</p>

                                    <canvas id="lineChart"></canvas>
                    
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
                    
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-body">
                    
                                    <h4 class="card-title">Siswa per Kelas</h4>
                                    <p class="card-subtitle mb-4">Jumlah siswa yang terdaftar di tiap kelas.</p>

                                    <canvas id="barChart"></canvas>
                    
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
                    </div>
                    <!-- end row-->

                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-body">
                    
                                    <h4 class="card-title">Materi Selesai per Bulan</h4>
                                    <p class="card-subtitle mb-4">Jumlah materi yang diselesaikan siswa setiap bulan.</p>

                                    <canvas id="areaChart"></canvas>
                    
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
                    
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-body">
                    
                                    <h4 class="card-title">Kelas per Level</h4>
                                    <p class="card-subtitle mb-4">Perbandingan jumlah kelas berdasarkan level.</p>

                                    <canvas id="pieChart"></canvas>
                    
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
                    </div>
                    <!-- end row-->

                </div> <!-- container-fluid -->
            </div>
            <!-- End Page-content --></div>
@endsection

@section('plugin-scripts')
<script src="{{ asset('admin-assets/plugins/chart-js/chart.min.js') }}"></script>
@endsection

@section('scripts')
<script>
    $(function () {
        // pendaftar per bulan
        var enrollLabels = [@foreach ($enrollmentStats ?? [] as $row) '{{ $row['month'] }}', @endforeach];
        var enrollTotals = [@foreach ($enrollmentStats ?? [] as $row) {{ $row['total'] }}, @endforeach];

        // siswa per kelas
        var courseLabels = [@foreach ($popularCourses ?? [] as $course) '{{ $course->title }}', @endforeach];
        var courseTotals = [@foreach ($popularCourses ?? [] as $course) {{ $course->enrollments_count }}, @endforeach];

        // materi selesai per bulan
        var doneLabels = [@foreach ($completionStats ?? [] as $row) '{{ $row['month'] }}', @endforeach];
        var doneTotals = [@foreach ($completionStats ?? [] as $row) {{ $row['total'] }}, @endforeach];

        // kelas per level
        var levelLabels = [@foreach ($levelStats ?? [] as $level => $total) '{{ $level }}', @endforeach];
        var levelTotals = [@foreach ($levelStats ?? [] as $level => $total) {{ $total }}, @endforeach];

        var pieColors = ['#2e7ce4', '#00c2b2', '#38b3d6', '#df3554', '#f1bf43', '#627898'];

        if ($("#pieChart").length) {
            var pieChartCanvas = $("#pieChart").get(0).getContext("2d");
            var pieChart = new Chart(pieChartCanvas, {
                type: 'pie',
                data: {
                    datasets: [{
                        data: levelTotals,
                        backgroundColor: pieColors,
                        borderColor: pieColors,
                    }],
                    labels: levelLabels
                },
                options: {
                    responsive: true,
                    animation: {
                        animateScale: true,
                        animateRotate: true
                    }
                }
            });
        }

        if ($('#lineChart').length) {
            var lineChartCanvas = $("#lineChart").get(0).getContext("2d");
            var data = {
                labels: enrollLabels,
                datasets: [
                    {
                        label: 'Pendaftar',
                        data: enrollTotals,
                        borderColor: [
                            '#2e7ce4'
                        ],
                        borderWidth: 3,
                        fill: false,
                        pointBackgroundColor: "#ffffff",
                        pointBorderColor: "#2e7ce4"
                    }
                ]
            };
            var options = {
                scales: {
                    yAxes: [{
                        gridLines: {
                            drawBorder: false,
                            borderDash: [3, 3]
                        },
                        ticks: {
                            min: 0
                        },
                    }],
                    xAxes: [{
                        gridLines: {
                            display: false,
                            drawBorder: false,
                            color: "#ffffff"
                        }
                    }]
                },
                elements: {
                    line: {
                        tension: 0.2
                    },
                    point: {
                        radius: 4
                    }
                },
                stepsize: 1
            };
            var lineChart = new Chart(lineChartCanvas, {
                type: 'line',
                data: data,
                options: options
            });
        }

        if ($("#areaChart").length) {
            var areaData = {
                labels: doneLabels,
                datasets: [{
                    data: doneTotals,
                    backgroundColor: [
                        '#38b3d6'
                    ],
                    borderColor: [
                        '#38b3d6'
                    ],
                    borderWidth: 1,
                    fill: 'origin',
                    label: "Materi selesai"
                }]
            };
            var areaOptions = {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    filler: {
                        propagate: false
                    }
                },
                scales: {
                    xAxes: [{
                        gridLines: {
                            display: false,
                            drawBorder: false,
                            color: 'transparent',
                            zeroLineColor: '#eeeeee'
                        }
                    }],
                    yAxes: [{
                        gridLines: {
                            drawBorder: false,
                            borderDash: [3, 3]
                        },
                    }]
                },
                legend: {
                    display: false
                },
                tooltips: {
                    enabled: true
                },
                elements: {
                    line: {
                        tension: 0
                    },
                    point: {
                        radius: 0
                    }
                }
            };
            var salesChartCanvas = $("#areaChart").get(0).getContext("2d");
            var salesChart = new Chart(salesChartCanvas, {
                type: 'line',
                data: areaData,
                options: areaOptions
            });
        }

        if ($("#barChart").length) {
            var currentChartCanvas = $("#barChart").get(0).getContext("2d");
            var currentChart = new Chart(currentChartCanvas, {
                type: 'bar',
                data: {
                    labels: courseLabels,
                    datasets: [{
                        label: 'Siswa',
                        data: courseTotals,
                        backgroundColor: '#132843'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    scales: {
                        yAxes: [{
                            display: false,
                            gridLines: {
                                drawBorder: false,
                            },
                            ticks: {
                                fontColor: "#686868"
                            }
                        }],
                        xAxes: [{
                            ticks: {
                                fontColor: "#686868"
                            },
                            gridLines: {
                                display: false,
                                drawBorder: false
                            }
                        }]
                    },
                    elements: {
                        point: {
                            radius: 0
                        }
                    }
                }
            });
        }
    });
</script>
@endsection
