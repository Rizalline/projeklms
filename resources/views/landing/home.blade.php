@extends('landing.layouts.app')
@section('title', 'EnglishPath - Beranda')
@section('content')
    
    <div class="hero-wrap" style="background-image: url('{{ asset('landing/images/English.png') }}');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-center">
          <div class="col-md-6 ftco-animate d-flex align-items-end">
          	<div class="text w-100">
            <h1 class="mb-4">Master English, Open Your Opportunities</h1>
            <p class="mb-4">Kuasai bahasa Inggris dengan materi terarah dan tutor berpengalaman untuk meraih peluang belajar serta karier.</p>
            <p><a href="{{ route('home') }}#feedback" class="btn btn-primary py-3 px-4">Kirim Kritik dan Saran</a> <a href="{{ route('courses.index') }}" class="btn btn-white py-3 px-4">Lihat Kelas</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-intro">
    	<div class="container">
    		<div class="row no-gutters">
    			<div class="col-md-4 d-flex">
    				<div class="intro aside-stretch d-lg-flex w-100">
    					<div class="icon">
    						<span class="flaticon-checklist"></span>
    					</div>
    					<div class="text">
      						<h2>Materi Terstruktur</h2>
             					<p>Materi disusun bertahap agar kemampuan bahasa Inggris berkembang dengan jelas dan konsisten.</p>
    					</div>
    				</div>
    			</div>
    			<div class="col-md-4 d-flex">
    				<div class="intro color-1 d-lg-flex w-100">
    					<div class="icon">
    						<span class="flaticon-employee"></span>
    					</div>
    					<div class="text">
      						<h2>Tutor Bersertifikat</h2>
   						<p>Tutor bersertifikat mendampingi proses belajar dengan metode praktis dan mudah dipahami.</p>
    					</div>
    				</div>
    			</div>
    			<div class="col-md-4 d-flex">
    				<div class="intro color-2 d-lg-flex w-100">
    					<div class="icon">
    						<span class="flaticon-umbrella"></span>
    					</div>
    					<div class="text">
      						<h2>Belajar Fleksibel</h2>
   						<p>Belajar kapan saja melalui kelas online yang sesuai dengan jadwal dan target pribadi.</p>
    					</div>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>

		<section class="ftco-section">
    	<div class="container">
    		<div class="row justify-content-center pb-5">
          <div class="col-md-7 heading-section text-center ftco-animate">
          	<span class="subheading">Learning Path</span>
            <h2>Cara Belajar</h2>
          </div>
        </div>
    		<div class="row">
    			<div class="col-md-4 d-flex align-items-stretch ftco-animate">
    				<div class="services-2 text-center">
    					<div class="icon-wrap">
    						<div class="number d-flex align-items-center justify-content-center"><span>01</span></div>
	    					<div class="icon d-flex align-items-center justify-content-center">
	    						<span class="flaticon-calendar"></span>
	    					</div>
    					</div>
      					<h2>Tes Level</h2>
   					<p>Kenali kemampuan awal melalui tes level singkat sebelum memulai perjalanan belajar.</p>
    				</div>
    			</div>
    			<div class="col-md-4 d-flex align-items-stretch ftco-animate">
    				<div class="services-2 text-center">
    					<div class="icon-wrap">
    						<div class="number d-flex align-items-center justify-content-center"><span>02</span></div>
	    					<div class="icon d-flex align-items-center justify-content-center">
	    						<span class="flaticon-qa"></span>
	    					</div>
    					</div>
      					<h2>Pilih Kelas</h2>
  						<p>Pilih kelas bahasa Inggris sesuai kebutuhan, tujuan, dan tingkat kemampuan Anda.</p>
    				</div>
    			</div>
    			<div class="col-md-4 d-flex align-items-stretch ftco-animate">
    				<div class="services-2 text-center">
    					<div class="icon-wrap">
    						<div class="number d-flex align-items-center justify-content-center"><span>03</span></div>
	    					<div class="icon d-flex align-items-center justify-content-center">
	    						<span class="flaticon-checklist"></span>
	    					</div>
    					</div>
      					<h2>Raih Sertifikat</h2>
  						<p>Selesaikan latihan dan evaluasi untuk memperoleh sertifikat sebagai bukti kemajuan belajar.</p>
    				</div>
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
	          <div class="heading-section">
          	<span class="subheading">Selamat Datang di EnglishPath</span>
            <h2 class="mb-4">Platform Belajar Bahasa Inggris untuk Masa Depan.</h2>

            <p>EnglishPath membantu Anda belajar bahasa Inggris melalui materi terarah, latihan praktis, dan pendampingan tutor pilihan.</p>
            <p>Mulai dari dasar hingga persiapan TOEFL dan IELTS dengan pengalaman belajar yang ringan, terukur, dan sesuai tujuan Anda.</p>

            	            <a href="https://www.youtube.com/watch?v=juKd26qkNAw" class="play-video popup-vimeo d-flex align-items-center mt-4">
	            	<div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-play"></span></div>
            	            <span class="watch">Tonton Video Pengenalan</span>
	            </a>
	          </div>

					</div>
				</div>
			</div>
		</section>

		<section class="ftco-section">
			<div class="container">
				<div class="row justify-content-center mb-5">
          <div class="col-md-8 text-center heading-section ftco-animate">
           	<span class="subheading">Kelas Kami</span>
            <h2 class="mb-3">Temukan Kelas Bahasa Inggris Pilihan</h2>
          </div>
        </div>
				<div class="row tabulation mt-4 ftco-animate">
  				<div class="col-md-4">
						<ul class="nav nav-pills nav-fill d-md-flex d-block flex-column">
						  <li class="nav-item text-left">
                            <a class="nav-link active py-4" data-toggle="tab" href="#services-1">Basic English</a>
						  </li>
						  <li class="nav-item text-left">
                            <a class="nav-link py-4" data-toggle="tab" href="#services-2">English Conversation</a>
						  </li>
						  <li class="nav-item text-left">
                            <a class="nav-link py-4" data-toggle="tab" href="#services-3">Grammar Mastery</a>
						  </li>
						  <li class="nav-item text-left">
                            <a class="nav-link py-4" data-toggle="tab" href="#services-4">TOEFL Preparation</a>
						  </li>
						  <li class="nav-item text-left">
                            <a class="nav-link py-4" data-toggle="tab" href="#services-5">IELTS Preparation</a>
						  </li>
						  <li class="nav-item text-left">
                            <a class="nav-link py-4" data-toggle="tab" href="#services-6">Business English</a>
						  </li>
						</ul>
					</div>
					<div class="col-md-8">
						<div class="tab-content">
						  <div class="tab-pane container p-0 active" id="services-1">
                            	<div class="img" style="background-image: url('{{ asset('landing/images/kelas-1.jpg') }}');"></div>
                            <h3><a href="#">Basic English</a></h3>
						  	<p>Latihan terarah membantu Anda memahami bahasa Inggris dan meningkatkan kemampuan secara bertahap.</p>
						  </div>
						  <div class="tab-pane container p-0 fade" id="services-2">
                            	<div class="img" style="background-image: url('{{ asset('landing/images/kelas-2.jpg') }}');"></div>
                            <h3><a href="#">English Conversation</a></h3>
						  	<p>Latihan terarah membantu Anda memahami bahasa Inggris dan meningkatkan kemampuan secara bertahap.</p>
						  </div>
						  <div class="tab-pane container p-0 fade" id="services-3">
                            	<div class="img" style="background-image: url('{{ asset('landing/images/kelas-3.jpg') }}');"></div>
                            <h3><a href="#">Grammar Mastery</a></h3>
						  	<p>Latihan terarah membantu Anda memahami bahasa Inggris dan meningkatkan kemampuan secara bertahap.</p>
						  </div>
						  <div class="tab-pane container p-0 fade" id="services-4">
                            	<div class="img" style="background-image: url('{{ asset('landing/images/kelas-4.jpg') }}');"></div>
                            <h3><a href="#">TOEFL Preparation</a></h3>
						  	<p>Latihan terarah membantu Anda memahami bahasa Inggris dan meningkatkan kemampuan secara bertahap.</p>
						  </div>
						  <div class="tab-pane container p-0 fade" id="services-5">
                            	<div class="img" style="background-image: url('{{ asset('landing/images/kelas-5.jpg') }}');"></div>
                            <h3><a href="#">IELTS Preparation</a></h3>
						  	<p>Latihan terarah membantu Anda memahami bahasa Inggris dan meningkatkan kemampuan secara bertahap.</p>
						  </div>
						  <div class="tab-pane container p-0 fade" id="services-6">
                            	<div class="img" style="background-image: url('{{ asset('landing/images/kelas-6.jpg') }}');"></div>
                            <h3><a href="#">Business English</a></h3>
						  	<p>Latihan terarah membantu Anda memahami bahasa Inggris dan meningkatkan kemampuan secara bertahap.</p>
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
                <div class="col-md-4 ftco-animate d-flex">
  	          <div class="block-7 w-100">
  	            <div class="text-center">
	            @if ($course->price)<span class="price"><sup>Rp</sup> <span class="number">{{ number_format($course->price, 0, ',', '.') }}</span> <sub>/kursus</sub></span>@else<span class="price"><span class="number">Harga belum tersedia</span></span>@endif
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
                <div class="col-12"><div class="bg-white p-4 text-center">Belum ada kelas yang tersedia. Silakan hubungi admin.</div></div>
                @endforelse
	      </div>
    	</div>
    </section>
		
					<section id="feedback" class="ftco-appointment ftco-section img" style="background-image: url('{{ asset('landing/images/kelas-1.jpg') }}');">
			<div class="overlay"></div>
    	<div class="container">
    		<div class="row">
    			<div class="col-md-6 half ftco-animate">
      				@if (session('feedback_success'))<div class="alert alert-success">{{ session('feedback_success') }}</div>@endif
      				<h2 class="mb-4">Kritik dan Saran</h2>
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

    <section class="ftco-section">
      <div class="container">
        <div class="row justify-content-center mb-5">
          <div class="col-md-7 heading-section text-center ftco-animate">
          	<span class="subheading">Artikel</span>
            <h2>Recent Artikel</h2>
          </div>
        </div>
        <div class="row d-flex">
          <div class="col-md-4 d-flex ftco-animate">
          	<div class="blog-entry justify-content-end">
              <div class="text text-center">
                	<a href="{{ route('blog.single') }}" class="block-20 img" style="background-image: url({{ asset('landing/images/blog-1.jpg') }});">
	              </a>
	              <div class="meta text-center mb-2 d-flex align-items-center justify-content-center">
                	<div>
                  		<span class="day">12</span>
                  		<span class="mos">Juni</span>
                  		<span class="yr">2026</span>
                	</div>
                </div>
                <h3 class="heading mb-3"><a href="{{ route('blog.single', 'kosakata-harian') }}">Cara Meningkatkan Kosakata Setiap Hari</a></h3>
                <p>Gunakan strategi sederhana untuk menambah kosakata baru dan mengingatnya dalam percakapan sehari-hari.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 d-flex ftco-animate">
          	<div class="blog-entry justify-content-end">
              <div class="text text-center">
                	<a href="{{ route('blog.single') }}" class="block-20 img" style="background-image: url({{ asset('landing/images/blog-2.jpg') }});">
	              </a>
	              <div class="meta text-center mb-2 d-flex align-items-center justify-content-center">
                	<div>
                  		<span class="day">27</span>
                  		<span class="mos">Juni</span>
                  		<span class="yr">2026</span>
                	</div>
                </div>
                <h3 class="heading mb-3"><a href="{{ route('blog.single', 'speaking-pemula') }}">Tips Lancar Berbicara Bahasa Inggris</a></h3>
                <p>Bangun keberanian berbicara melalui latihan singkat, pengucapan yang tepat, dan kebiasaan mendengarkan.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 d-flex ftco-animate">
          	<div class="blog-entry justify-content-end">
              <div class="text text-center">
                	<a href="{{ route('blog.single') }}" class="block-20 img" style="background-image: url({{ asset('landing/images/blog-3.jpg') }});">
	              </a>
	              <div class="meta text-center mb-2 d-flex align-items-center justify-content-center">
                	<div>
                  		<span class="day">5</span>
                  		<span class="mos">Juli</span>
                  		<span class="yr">2026</span>
                	</div>
                </div>
                <h3 class="heading mb-3"><a href="{{ route('blog.single', 'persiapan-tes') }}">Strategi Persiapan Tes Bahasa Inggris</a mb-3></h3>
								<p>Kenali target skor, atur jadwal latihan, dan evaluasi kemampuan agar persiapan ujian lebih terarah.</p>              
							</div>
            </div>
          </div>
        </div>
      </div>
    </section>	

    
@endsection





