@extends('landing.layouts.app')
@section('title', 'Paket')
@section('content')
    
    <section class="hero-wrap hero-wrap-2" style="background-image: url('{{ asset('landing/images/English.png') }}');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
          <div class="col-md-9 ftco-animate mb-5 text-center">
          	<p class="breadcrumbs mb-0"><span class="mr-2"><a href="{{ route('home') }}">Beranda <i class="fa fa-chevron-right"></i></a></span> <span>Paket <i class="fa fa-chevron-right"></i></span></p>
            <h1 class="mb-0 bread">Paket Belajar</h1>
          </div>
        </div>
      </div>
    </section>

		<section class="ftco-section bg-light">
    	<div class="container">
    		<div class="row justify-content-center pb-5 mb-3">
          <div class="col-md-7 heading-section text-center ftco-animate">
          	<span class="subheading">Paket Belajar</span>
            <h2>Paket Kursus</h2>
          </div>
        </div>
    		<div class="row">
                @forelse ($courses as $course)
                    <div class="col-md-4 ftco-animate d-flex mb-4">
                        <div class="block-7 w-100">
                            <div class="text-center">
                                @if ($course->price)
                                    <span class="price"><sup>Rp</sup> <span class="number">{{ number_format($course->price, 0, ',', '.') }}</span> <sub>/kursus</sub></span>
                                @else
                                    <span class="price"><span class="number">Harga belum tersedia</span></span>
                                @endif
                                <span class="excerpt d-block">{{ $course->title }}</span>
                                <ul class="pricing-text mb-5">
                                    <li><span class="fa fa-check mr-2"></span>{{ $course->category->name }}</li>
                                    <li><span class="fa fa-check mr-2"></span>Level {{ $course->level }}</li>
                                    <li><span class="fa fa-check mr-2"></span>{{ $course->description }}</li>
                                </ul>

                                @if ($course->price)
                                    @guest
                                        <a href="{{ route('register.course', $course) }}" class="btn btn-primary d-block px-2 py-3">Beli Kursus</a>
                                    @else
                                        <a href="{{ route('courses.checkout', $course) }}" class="btn btn-primary d-block px-2 py-3">Beli Kursus</a>
                                    @endguest
                                @else
                                    <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary d-block px-2 py-3">Lihat Detail</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="bg-white p-4 text-center">Belum ada kelas yang tersedia. Silakan hubungi admin.</div>
                    </div>
                @endforelse
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('home') }}#feedback" class="btn btn-outline-primary">Kirim Kritik dan Saran</a>
            </div>
    	</div>
    </section>

    
@endsection





