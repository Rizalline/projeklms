@extends('admin.layouts.app')
@section('title', 'EnglishPath - Admin LMS')
@section('header-title', 'Overview')
@section('content')
<div class="main-content"><div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-lg-6 col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="text-uppercase font-size-12 text-muted mb-3">Total Siswa</h6>
                                            <span class="h3 mb-0"> {{ number_format($learnerCount ?? 0, 0, ',', '.') }} </span>
                                        </div>
                                        <div class="col-auto">
                                            <span class="badge badge-soft-success">Aktif</span>
                                        </div>
                                    </div> <!-- end row -->

                                    <div id="sparkline1" class="mt-3"></div>
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col-->
                        
                        <div class="col-lg-6 col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="text-uppercase font-size-12 text-muted mb-3">Pendaftaran</h6>
                                            <span class="h3 mb-0"> {{ number_format($enrollmentCount ?? 0, 0, ',', '.') }} </span>
                                        </div>
                                        <div class="col-auto">
                                            <span class="badge badge-soft-success">Aktif</span>
                                        </div>
                                    </div> <!-- end row -->

                                    <div id="sparkline2" class="mt-3"></div>
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col-->

                        <div class="col-lg-6 col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="text-uppercase font-size-12 text-muted mb-3">Total Kelas</h6>
                                            <span class="h3 mb-0"> {{ number_format($courseCount ?? 0, 0, ',', '.') }} </span>
                                        </div>
                                        <div class="col-auto">
                                            <span class="badge badge-soft-success">Aktif</span>
                                        </div>
                                    </div> <!-- end row -->

                                    <div id="sparkline3" class="mt-3"></div>
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col-->

                        <div class="col-lg-6 col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="text-uppercase font-size-12 text-muted mb-3">Total Materi</h6>
                                            <span class="h3 mb-0"> {{ number_format($lessonCount ?? 0, 0, ',', '.') }} </span>
                                        </div>
                                        <div class="col-auto">
                                            <span class="badge badge-soft-success">Aktif</span>
                                        </div>
                                    </div> <!-- end row -->

                                    <div id="sparkline4" class="mt-3"></div>
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col-->
                    </div>
                    <!-- end row-->

                    <div class="row">
                        <div class="col-xl-4 col-lg-5">
                            <div class="card">
                                <div class="card-body">
                    
                                    <h4 class="card-title">Kelas Terpopuler</h4>
                                    <p class="card-subtitle mb-4">Berdasarkan jumlah siswa terdaftar</p>

                                    <div id="morris-donut-example" class="morris-chart"></div>
                    
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
        
                        </div> <!-- end col-->

                        <div class="col-xl-8 col-lg-7">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Statistik Pendaftaran</h4>
                                    <p class="card-subtitle mb-4">Jumlah pendaftaran kursus per bulan</p>
    
                                    <div id="morris-bar-example" class="morris-chart"></div>

                                </div>
                            </div>
                        </div> <!-- end col-->
                    </div>
                    <!-- end row-->

                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-body">
                    
                                    <h4 class="card-title">Siswa Terbaru</h4>
                                    <p class="card-subtitle mb-4">Siswa yang baru mendaftar</p>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-centered table-striped table-nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Siswa</th>
                                                    <th>ID Siswa</th>
                                                    <th>Email</th>
                                                    <th>Kursus Diikuti</th>
                                                    <th>Tanggal Daftar</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($latestStudents ?? [] as $student)
                                                <tr>
                                                    <td class="table-user">
                                                        <img src="{{ asset('admin-assets/assets/images/users/avatar-4.jpg') }}" alt="table-user" class="mr-2 avatar-xs rounded-circle">
                                                        <a href="javascript:void(0);" class="text-body font-weight-semibold">{{ $student->name }}</a>
                                                    </td>
                                                    <td>
                                                        {{ $student->id }}
                                                    </td>
                                                    <td>
                                                        {{ $student->email }}
                                                    </td>
                                                    <td>
                                                        {{ $student->enrollments_count ?? 0 }}
                                                    </td>
                                                    <td>
                                                        {{ $student->created_at->format('d/m/Y') }}
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
                        
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-body">
                    
                                    <h4 class="card-title">Pendaftaran Kursus Terbaru</h4>
                                    <p class="card-subtitle mb-4">Siswa yang baru mengikuti kursus</p>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-borderless table-hover table-centered table-nowrap mb-0">
                                            <tbody>
                                                @foreach ($latestEnrollments ?? [] as $enrollment)
                                                <tr>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">{{ $enrollment->course->title }}</h5>
                                                        <span class="text-muted font-size-12">{{ $enrollment->enrolled_at->format('d M Y') }}</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">{{ $enrollment->course->level }}</h5>
                                                        <span class="text-muted font-size-12">Level</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-17 mb-1 font-weight-normal"><i class="fas fa-book-open"></i></h5>
                                                        <span class="text-muted font-size-12">Kursus</span>
                                                    </td>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1 font-weight-normal">{{ $enrollment->user->name }}</h5>
                                                        <span class="text-muted font-size-12">Siswa</span>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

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
<script src="{{ asset('admin-assets/plugins/raphael/raphael.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/morris-js/morris.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
@endsection

@section('scripts')
<script>
    $(function () {
        // data kelas terpopuler (untuk donut)
        var popular = [
            @foreach ($popularCourses ?? [] as $course)
            { label: '{{ $course->title }}', value: {{ $course->enrollments_count }} },
            @endforeach
        ];

        // data pendaftaran per bulan (untuk bar dan sparkline)
        var stats = [
            @foreach ($enrollmentStats ?? [] as $row)
            { y: '{{ $row['month'] }}', a: {{ $row['total'] }} },
            @endforeach
        ];

        if (popular.length > 0) {
            Morris.Donut({
                element: 'morris-donut-example',
                resize: true,
                colors: ['#2e7ce4', '#00c2b2', '#df3554', '#38b3d6', '#f1bf43'],
                data: popular
            });
        } else {
            $('#morris-donut-example').html('<p class="text-muted text-center my-5">Belum ada data.</p>');
        }

        if (stats.length > 0) {
            Morris.Bar({
                element: 'morris-bar-example',
                barColors: ['#2e7ce4'],
                data: stats,
                xkey: 'y',
                ykeys: ['a'],
                hideHover: 'auto',
                gridLineColor: '#eef0f2',
                resize: true,
                barSizeRatio: 0.4,
                labels: ['Pendaftar']
            });
        } else {
            $('#morris-bar-example').html('<p class="text-muted text-center my-5">Belum ada data.</p>');
        }

        var series = [];
        for (var i = 0; i < stats.length; i++) {
            series.push(stats[i].a);
        }
        if (series.length == 0) {
            series = [0, 0];
        }

        var DrawSparkline = function () {
            $('#sparkline1').sparkline(series, {
                type: 'line',
                width: "100%",
                height: '50',
                lineColor: '#2e7ce4',
                fillColor: 'rgba(46, 124, 228, 0.3)',
                highlightLineColor: 'rgba(0,0,0,.1)',
                highlightSpotColor: 'rgba(0,0,0,.2)',
                maxSpotColor: false,
                minSpotColor: false,
                spotColor: false,
                lineWidth: 1
            });
            $('#sparkline2').sparkline(series, {
                type: 'line',
                width: "100%",
                height: '50',
                lineColor: '#627898',
                fillColor: 'rgba(98, 120, 152, 0.3)',
                highlightLineColor: 'rgba(0,0,0,.1)',
                highlightSpotColor: 'rgba(0,0,0,.2)',
                maxSpotColor: false,
                minSpotColor: false,
                spotColor: false,
                lineWidth: 1
            });
            $('#sparkline3').sparkline(series, {
                type: 'line',
                width: "100%",
                height: '50',
                lineColor: '#f1bf43',
                fillColor: 'rgba(241, 191, 67, 0.3)',
                highlightLineColor: 'rgba(0,0,0,.1)',
                highlightSpotColor: 'rgba(0,0,0,.2)',
                maxSpotColor: false,
                minSpotColor: false,
                spotColor: false,
                lineWidth: 1
            });
            $('#sparkline4').sparkline(series, {
                type: 'line',
                width: "100%",
                height: '50',
                lineColor: '#df3554',
                fillColor: 'rgba(223, 53, 84, 0.3)',
                highlightLineColor: 'rgba(0,0,0,.1)',
                highlightSpotColor: 'rgba(0,0,0,.2)',
                maxSpotColor: false,
                minSpotColor: false,
                spotColor: false,
                lineWidth: 1
            });
        };
        DrawSparkline();

        var resizeChart;
        $(window).resize(function (e) {
            clearTimeout(resizeChart);
            resizeChart = setTimeout(function () {
                DrawSparkline();
            }, 300);
        });
    });
</script>
@endsection
