@extends('landing.layouts.app')
@section('title', $course->title . ' - EnglishPath')
@section('content')
    <section class="hero-wrap hero-wrap-2" style="background-image: url('{{ asset('landing/images/English.png') }}');" data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text align-items-end justify-content-center">
                <div class="col-md-9 ftco-animate mb-5 text-center">
                    <p class="breadcrumbs mb-0"><span class="mr-2"><a href="{{ route('home') }}">Beranda <i class="fa fa-chevron-right"></i></a></span> <span class="mr-2"><a href="{{ route('courses.index') }}">Kelas <i class="fa fa-chevron-right"></i></a></span> <span>{{ $course->title }}</span></p>
                    <h1 class="mb-0 bread">{{ $course->title }}</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <p class="text-primary">{{ $course->category->name }} · Level {{ $course->level }}</p>
                    <h2>{{ $course->title }}</h2>
                    <p>{{ $course->description }}</p>
                    <h4 class="mt-5">Materi Kursus</h4>
                    <ol>
                        @forelse ($course->lessons as $lesson)
                            <li>{{ $lesson->title }}</li>
                        @empty
                            <li>Materi kursus akan segera tersedia.</li>
                        @endforelse
                    </ol>
                </div>
                <div class="col-lg-4">
                    <div class="bg-light p-4">
                        <h4>Biaya Kursus</h4>
                        @if ($isEnrolled)
                            <a href="{{ route('student.dashboard') }}" class="btn btn-primary py-3 px-4">Akses Kelas</a>
                        @elseif ($course->price)
                            <p class="h3">Rp{{ number_format($course->price, 0, ',', '.') }}</p>
                            @guest
                                <a href="{{ route('register.course', $course) }}" class="btn btn-primary py-3 px-4">Daftar Kelas</a>
                            @else
                                <a href="{{ route('courses.checkout', $course) }}" class="btn btn-primary py-3 px-4">Daftar Kelas</a>
                            @endguest
                        @else
                            <p>Harga belum tersedia. Silakan hubungi admin.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
