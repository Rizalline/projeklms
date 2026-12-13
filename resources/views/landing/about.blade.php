@extends('landing.layouts.app')
@section('title', 'Tentang')
@section('content')
    
    <section class="hero-wrap hero-wrap-2" style="background-image: url('{{ asset('landing/images/English.png') }}');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
          <div class="col-md-9 ftco-animate mb-5 text-center">
          	<p class="breadcrumbs mb-0"><span class="mr-2"><a href="{{ route('home') }}">Beranda <i class="fa fa-chevron-right"></i></a></span> <span>Tentang EnglishPath <i class="fa fa-chevron-right"></i></span></p>
            <h1 class="mb-0 bread">Tentang EnglishPath</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section ftco-no-pb ftco-no-pt">
			<div class="container">
				<div class="row">
                    <div class="col-md-6 img img-3 d-flex justify-content-center align-items-center" style="background-image: url('{{ asset('landing/images/Learn English.png') }}');">
					</div>
					<div class="col-md-6 wrap-about px-md-5 ftco-animate py-5 bg-light">
	          <div class="heading-section py-md-5">
	          	<span class="subheading">Selamat Datang di EnglishPath</span>
            	            <h2 class="mb-4">Platform Kursus Bahasa Inggris untuk Masa Depan.</h2>

            	            <p>Materi bahasa Inggris praktis untuk mendukung kemajuan belajar setiap peserta secara konsisten.</p>
	            <p>EnglishPath menyediakan pembelajaran terarah dengan latihan yang relevan untuk kebutuhan akademik dan karier.</p>

	            <a href="https://vimeo.com/45830194" class="play-video popup-vimeo d-flex align-items-center mt-4">
	            	<div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-play"></span></div>
            	            	<span class="watch">Tonton Video Pengenalan</span>
	            </a>
	          </div>

					</div>
				</div>
			</div>
		</section>

		<section class="ftco-counter ftco-section ftco-no-pt ftco-no-pb img bg-light" id="section-counter">
    	<div class="container">
    		<div class="row">
          <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
            <div class="block-18 py-4 mb-4">
              <div class="text align-items-center">
                <strong class="number" data-number="3000">0</strong>
                <span>Siswa Aktif</span>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
            <div class="block-18 py-4 mb-4">
              <div class="text align-items-center">
                <strong class="number" data-number="30">0</strong>
                <span>Kelas Bahasa Inggris</span>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
            <div class="block-18 py-4 mb-4">
              <div class="text align-items-center">
                <strong class="number" data-number="200">0</strong>
                <span>Tutor Bersertifikat</span>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
            <div class="block-18 py-4 mb-4">
              <div class="text align-items-center">
                <strong class="number" data-number="40">0</strong>
                <span>Sertifikat Diterbitkan</span>
              </div>
            </div>
          </div>
        </div>
    	</div>
    </section>

  
    <section class="ftco-section testimony-section">
     	<div class="img img-bg border" style="background-image: url({{ asset('landing/images/image.png') }});"></div>
    	<div class="overlay"></div>
      <div class="container">
        <div class="row justify-content-center mb-5">
          <div class="col-md-7 text-center heading-section heading-section-white ftco-animate">
          	<span class="subheading">Testimoni</span>
            <h2 class="mb-3">Siswa Kami</h2>
          </div>
        </div>
        <div class="row ftco-animate">
          <div class="col-md-12">
            <div class="carousel-testimony owl-carousel ftco-owl">
              <div class="item">
                <div class="testimony-wrap py-4">
                	<div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-quote-left"></div>
                  <div class="text">
                    <p class="mb-4">Latihan percakapan membuat saya lebih percaya diri berbicara dengan klien asing.</p>
                    <div class="d-flex align-items-center">
                      	<div class="user-img" style="background-image: url({{ asset('landing/images/image.png') }})"></div>
                    	<div class="pl-3">
		                    <p class="name">Dina Pratama</p>
		                    <span class="position">Peserta English Conversation</span>
		                  </div>
	                  </div>
                  </div>
                </div>
              </div>
              <div class="item">
                <div class="testimony-wrap py-4">
                	<div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-quote-left"></div>
                  <div class="text">
                    <p class="mb-4">Penjelasan grammar yang ringkas membantu saya menulis kalimat dengan lebih rapi.</p>
                    <div class="d-flex align-items-center">
                      	<div class="user-img" style="background-image: url({{ asset('landing/images/image.png') }})"></div>
                    	<div class="pl-3">
		                    <p class="name">Raka Wijaya</p>
		                    <span class="position">Peserta Grammar Mastery</span>
		                  </div>
	                  </div>
                  </div>
                </div>
              </div>
              <div class="item">
                <div class="testimony-wrap py-4">
                	<div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-quote-left"></div>
                  <div class="text">
                    <p class="mb-4">Try out dan pembahasan soal membuat persiapan TOEFL saya menjadi lebih terukur.</p>
                    <div class="d-flex align-items-center">
                      	<div class="user-img" style="background-image: url({{ asset('landing/images/image.png') }})"></div>
                    	<div class="pl-3">
		                    <p class="name">Salsa Maharani</p>
		                    <span class="position">Peserta TOEFL Preparation</span>
		                  </div>
	                  </div>
                  </div>
                </div>
              </div>
              <div class="item">
                <div class="testimony-wrap py-4">
                	<div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-quote-left"></div>
                  <div class="text">
                    <p class="mb-4">Saya belajar memilih kata yang tepat untuk email dan presentasi di tempat kerja.</p>
                    <div class="d-flex align-items-center">
                      	<div class="user-img" style="background-image: url({{ asset('landing/images/image.png') }})"></div>
                    	<div class="pl-3">
		                    <p class="name">Fajar Nugroho</p>
		                    <span class="position">Peserta Business English</span>
		                  </div>
	                  </div>
                  </div>
                </div>
              </div>
              <div class="item">
                <div class="testimony-wrap py-4">
                	<div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-quote-left"></div>
                  <div class="text">
                    <p class="mb-4">Koreksi writing dari tutor membantu saya memahami kesalahan dan meningkatkan skor latihan.</p>
                    <div class="d-flex align-items-center">
                      	<div class="user-img" style="background-image: url({{ asset('landing/images/image.png') }})"></div>
                    	<div class="pl-3">
		                    <p class="name">Nadia Putri</p>
		                    <span class="position">Peserta IELTS Preparation</span>
		                  </div>
	                  </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
		
		<section class="ftco-appointment ftco-section img" style="background-image: url('{{ asset('landing/images/kelas-1.jpg') }}');">
			<div class="overlay"></div>
    	<div class="container">
    		<div class="row">
    			<div class="col-md-6 half ftco-animate">
     				<h2 class="mb-4">Kirim Kritik dan Saran</h2>
     				<form action="{{ route('feedback.store') }}" method="POST" class="appointment">
                        @csrf
    					<div class="row">
								<div class="col-md-6">
									<div class="form-group">
              <input type="text" name="name" class="form-control" placeholder="Nama" required>
			            </div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
              <input type="email" name="email" class="form-control" placeholder="Email" required>
			            </div>
								</div>
								<div class="col-md-12">
									<div class="form-group">
			    					<div class="form-field">
	          					<div class="select-wrap">
	                      <div class="icon"><span class="fa fa-chevron-down"></span></div>
                      <select name="course" id="course" class="form-control" required>
                       	<option value="">Kelas</option>
                        @foreach ($courses as $course)
                        <option value="{{ $course->title }}">{{ $course->title }}</option>
                        @endforeach
	                      </select>
	                    </div>
			              </div>
			    				</div>
								</div>
								<div class="col-md-12">
									<div class="form-group">
              <textarea name="message" id="message" cols="30" rows="7" class="form-control" placeholder="Kritik dan saran" required></textarea>
			            </div>
								</div>
								<div class="col-md-12">
									<div class="form-group">
                              <input type="submit" value="Kirim Kritik dan Saran" class="btn btn-primary py-3 px-4">
			            </div>
								</div>
    					</div>
	          </form>
    			</div>
    		</div>
    	</div>
    </section>

    
@endsection





