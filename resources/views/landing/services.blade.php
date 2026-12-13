@extends('landing.layouts.app')
@section('title', 'Kelas')
@section('content')
    
    <section class="hero-wrap hero-wrap-2" style="background-image: url('{{ asset('landing/images/English.png') }}');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
          <div class="col-md-9 ftco-animate mb-5 text-center">
          	<p class="breadcrumbs mb-0"><span class="mr-2"><a href="{{ route('home') }}">Beranda <i class="fa fa-chevron-right"></i></a></span> <span>Kelas <i class="fa fa-chevron-right"></i></span></p>
            <h1 class="mb-0 bread">Kelas</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section">
    	<div class="container">
    		<div class="row justify-content-center pb-5">
          <div class="col-md-7 heading-section text-center ftco-animate">
          	<span class="subheading">Kelas</span>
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
    					<p>Materi bahasa Inggris praktis untuk mendukung kemajuan belajar setiap peserta.</p>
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
  						<p>Materi bahasa Inggris praktis untuk mendukung kemajuan belajar setiap peserta.</p>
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
  						<p>Materi bahasa Inggris praktis untuk mendukung kemajuan belajar setiap peserta.</p>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>

    <section class="ftco-section bg-light">
    	<div class="container">
    		<div class="row justify-content-center pb-5">
          <div class="col-md-10 heading-section text-center ftco-animate">
          	<span class="subheading">Kelas</span>
            <h2>We Can Help You With This Situation</h2>
          </div>
        </div>
    	</div>
    	<div class="container-fluid px-0">
    		<div class="row no-gutters">
    			<div class="col-md-6">
    				<div class="services-wrap d-flex">
     					<div class="img" style="background-image: url({{ asset('landing/images/kelas-1.jpg') }});"></div>
    					<div class="text">
    						<h2>Basic English</h2>
    						<p>Latihan terarah membantu Anda memahami bahasa Inggris dan meningkatkan kemampuan secara bertahap.</p>
    					</div>
    				</div>
    			</div>
    			<div class="col-md-6">
    				<div class="services-wrap d-flex">
     					<div class="img" style="background-image: url({{ asset('landing/images/kelas-2.jpg') }});"></div>
    					<div class="text">
    						<h2>English Conversation</h2>
    						<p>Latihan terarah membantu Anda memahami bahasa Inggris dan meningkatkan kemampuan secara bertahap.</p>
    					</div>
    				</div>
    			</div>

    			<div class="col-md-6">
    				<div class="services-wrap d-flex">
     					<div class="img order-md-last" style="background-image: url({{ asset('landing/images/kelas-3.jpg') }});"></div>
    					<div class="text">
    						<h2>Grammar Mastery</h2>
    						<p>Latihan terarah membantu Anda memahami bahasa Inggris dan meningkatkan kemampuan secara bertahap.</p>
    					</div>
    				</div>
    			</div>
    			<div class="col-md-6">
    				<div class="services-wrap d-flex">
     					<div class="img order-md-last" style="background-image: url({{ asset('landing/images/kelas-4.jpg') }});"></div>
    					<div class="text">
    						<h2>TOEFL Preparation</h2>
    						<p>Latihan terarah membantu Anda memahami bahasa Inggris dan meningkatkan kemampuan secara bertahap.</p>
    					</div>
    				</div>
    			</div>

    			<div class="col-md-6">
    				<div class="services-wrap d-flex">
     					<div class="img" style="background-image: url({{ asset('landing/images/kelas-5.jpg') }});"></div>
    					<div class="text">
    						<h2>IELTS Preparation</h2>
    						<p>Latihan terarah membantu Anda memahami bahasa Inggris dan meningkatkan kemampuan secara bertahap.</p>
    					</div>
    				</div>
    			</div>
    			<div class="col-md-6">
    				<div class="services-wrap d-flex">
     					<div class="img" style="background-image: url({{ asset('landing/images/kelas-6.jpg') }});"></div>
    					<div class="text">
    						<h2>Business English</h2>
    						<p>Latihan terarah membantu Anda memahami bahasa Inggris dan meningkatkan kemampuan secara bertahap.</p>
    					</div>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>


    
@endsection




