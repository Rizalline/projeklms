@extends('landing.layouts.app')
@section('title', 'Daftar Kelas - EnglishPath')
@section('content')
    <section class="hero-wrap hero-wrap-2" style="background-image: url('{{ asset('landing/images/English.png') }}');" data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text align-items-end justify-content-center">
                <div class="col-md-9 ftco-animate mb-5 text-center">
                    <p class="breadcrumbs mb-0"><span class="mr-2"><a href="{{ route('home') }}">Beranda <i class="fa fa-chevron-right"></i></a></span> <span>Kelas <i class="fa fa-chevron-right"></i></span></p>
                    <h1 class="mb-0 bread">Daftar Kelas</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section bg-light">
        <div class="container">
            <div class="row">
                @forelse ($courses as $course)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="bg-white h-100 p-4">
                            <span class="text-primary">{{ $course->category->name }} · {{ $course->level }}</span>
                            <h3 class="mt-2">{{ $course->title }}</h3>
                            <p>{{ $course->description }}</p>
                            <p class="font-weight-bold">
                                @if ($course->price)
                                    Rp{{ number_format($course->price, 0, ',', '.') }}
                                @else
                                    Harga belum tersedia
                                @endif
                            </p>
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-primary py-2 px-3">Lihat Kelas</a>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="bg-white p-4">Belum ada kelas yang tersedia.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
