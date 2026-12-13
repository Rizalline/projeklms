@extends('landing.layouts.app')
@section('title', 'Artikel')
@section('content')
    
    <section class="hero-wrap hero-wrap-2" style="background-image: url('{{ asset('landing/images/English.png') }}');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
          <div class="col-md-9 ftco-animate mb-5 text-center">
          	<p class="breadcrumbs mb-0"><span class="mr-2"><a href="{{ route('home') }}">Beranda <i class="fa fa-chevron-right"></i></a></span> <span>Artikel <i class="fa fa-chevron-right"></i></span></p>
            <h1 class="mb-0 bread">Artikel Bahasa Inggris</h1>
          </div>
        </div>
      </div>
    </section>

		<section class="ftco-section">
      <div class="container">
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
                <p>Strategi sederhana untuk menambah kosakata baru dan menggunakannya dalam percakapan sehari-hari.</p>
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
                <h3 class="heading mb-3"><a href="{{ route('blog.single', 'speaking-pemula') }}">Latihan Speaking untuk Pemula</a></h3>
                <p>Bangun keberanian berbicara melalui latihan kalimat pendek dan kebiasaan mendengarkan setiap hari.</p>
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
								<p>Kenali target skor, susun jadwal latihan, dan evaluasi kemampuan agar persiapan ujian lebih terarah.</p>              
							</div>
            </div>
          </div>

          <div class="col-md-4 d-flex ftco-animate">
          	<div class="blog-entry justify-content-end">
              <div class="text text-center">
                  	<a href="{{ route('blog.single') }}" class="block-20 img" style="background-image: url({{ asset('landing/images/services-1.jpg') }});">
	              </a>
	              <div class="meta text-center mb-2 d-flex align-items-center justify-content-center">
                	<div>
                  		<span class="day">14</span>
                  		<span class="mos">Juli</span>
                  		<span class="yr">2026</span>
                	</div>
                </div>
                <h3 class="heading mb-3"><a href="{{ route('blog.single', 'grammar-harian') }}">Grammar yang Sering Dipakai Sehari-hari</a></h3>
                <p>Pelajari pola grammar yang sering muncul saat berbicara, menulis pesan, dan menyampaikan pendapat.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 d-flex ftco-animate">
          	<div class="blog-entry justify-content-end">
              <div class="text text-center">
                  	<a href="{{ route('blog.single') }}" class="block-20 img" style="background-image: url({{ asset('landing/images/services-2.jpg') }});">
	              </a>
	              <div class="meta text-center mb-2 d-flex align-items-center justify-content-center">
                	<div>
                  		<span class="day">22</span>
                  		<span class="mos">Juli</span>
                  		<span class="yr">2026</span>
                	</div>
                </div>
                <h3 class="heading mb-3"><a href="{{ route('blog.single', 'listening-film') }}">Meningkatkan Listening dengan Film</a></h3>
                <p>Gunakan film dan video pendek sebagai latihan memahami aksen, intonasi, serta ungkapan bahasa Inggris.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 d-flex ftco-animate">
          	<div class="blog-entry justify-content-end">
              <div class="text text-center">
                  	<a href="{{ route('blog.single') }}" class="block-20 img" style="background-image: url({{ asset('landing/images/services-3.jpg') }});">
	              </a>
	              <div class="meta text-center mb-2 d-flex align-items-center justify-content-center">
                	<div>
                  		<span class="day">2</span>
                  		<span class="mos">Agustus</span>
                  		<span class="yr">2026</span>
                	</div>
                </div>
                <h3 class="heading mb-3"><a href="{{ route('blog.single', 'email-profesional') }}">Panduan Menulis Email Profesional</a mb-3></h3>
								<p>Pelajari cara membuka, menyusun, dan menutup email kerja dengan bahasa yang sopan dan jelas.</p>              
							</div>
            </div>
          </div>

          <div class="col-md-4 d-flex ftco-animate">
          	<div class="blog-entry justify-content-end">
              <div class="text text-center">
                  	<a href="{{ route('blog.single') }}" class="block-20 img" style="background-image: url({{ asset('landing/images/services-4.jpg') }});">
	              </a>
	              <div class="meta text-center mb-2 d-flex align-items-center justify-content-center">
                	<div>
                  		<span class="day">16</span>
                  		<span class="mos">Agustus</span>
                  		<span class="yr">2026</span>
                	</div>
                </div>
                <h3 class="heading mb-3"><a href="{{ route('blog.single', 'kosakata-perjalanan') }}">Kosakata Penting untuk Perjalanan</a></h3>
                <p>Siapkan ungkapan praktis untuk memesan makanan, bertanya arah, dan berkomunikasi saat bepergian.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 d-flex ftco-animate">
          	<div class="blog-entry justify-content-end">
              <div class="text text-center">
                  	<a href="{{ route('blog.single') }}" class="block-20 img" style="background-image: url({{ asset('landing/images/services-5.jpg') }});">
	              </a>
	              <div class="meta text-center mb-2 d-flex align-items-center justify-content-center">
                	<div>
                  		<span class="day">29</span>
                  		<span class="mos">Agustus</span>
                  		<span class="yr">2026</span>
                	</div>
                </div>
                <h3 class="heading mb-3"><a href="{{ route('blog.single', 'percaya-diri') }}">Membangun Kepercayaan Diri Berbahasa Inggris</a></h3>
                <p>Kenali cara mengatasi rasa takut salah dan mulai menggunakan bahasa Inggris dalam situasi sehari-hari.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 d-flex ftco-animate">
          	<div class="blog-entry justify-content-end">
              <div class="text text-center">
                  	<a href="{{ route('blog.single') }}" class="block-20 img" style="background-image: url({{ asset('landing/images/services-6.jpg') }});">
	              </a>
	              <div class="meta text-center mb-2 d-flex align-items-center justify-content-center">
                	<div>
                  		<span class="day">8</span>
                  		<span class="mos">September</span>
                  		<span class="yr">2026</span>
                	</div>
                </div>
                <h3 class="heading mb-3"><a href="{{ route('blog.single', 'kebiasaan-belajar') }}">Membangun Kebiasaan Belajar Konsisten</a mb-3></h3>
								<p>Atur target kecil dan jadwal rutin agar proses belajar bahasa Inggris tetap ringan serta berkelanjutan.</p>              
							</div>
            </div>
          </div>
        </div>
        <div class="row mt-5">
          <div class="col text-center">
            <div class="block-27">
              <ul>
                <li><a href="#">&lt;</a></li>
                <li class="active"><span>1</span></li>
                <li><a href="#">2</a></li>
                <li><a href="#">3</a></li>
                <li><a href="#">4</a></li>
                <li><a href="#">5</a></li>
                <li><a href="#">&gt;</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>	

    
@endsection




