@extends('admin.layouts.app')
@section('title', 'Daftar Kelas')
@section('breadcrumb-parent', 'Elements')
@section('breadcrumb', 'Cards')
@section('header-title', 'Cards')
@section('content')
<div class="main-content"><div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        @foreach ($courses ?? [] as $course)
                        <div class="col-md-6 col-xl-3">

                            <div class="card">
                                <img class="card-img-top img-fluid" src="{{ asset('admin-assets/assets/images/media/sm-1.jpg') }}" alt="{{ $course->title }}">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $course->title }}</h5>
                                    <p class="card-text">{{ substr($course->description, 0, 90) }}</p>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">Level: {{ $course->level }}</li>
                                    <li class="list-group-item">Kategori: {{ $course->category->name }}</li>
                                    <li class="list-group-item">Materi: {{ $course->lessons_count ?? 0 }}</li>
                                    <li class="list-group-item">Status: @if ($course->is_published) Terbit @else Draft @endif</li>
                                </ul>
                                <div class="card-body">
                                    <a href="{{ route('courses.show', $course) }}" class="card-link">Lihat Kelas</a>
                                </div>
                            </div>

                        </div><!-- end col -->
                        @endforeach
                    </div>
                    <!-- end row -->

                </div> <!-- container-fluid -->
            </div>
            <!-- End Page-content --></div>
@endsection
