@extends('landing.layouts.app')
@section('title', 'Kontak')
@section('content')
    
    <section class="hero-wrap hero-wrap-2" style="background-image: url('{{ asset('landing/images/English.png') }}');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
          <div class="col-md-9 ftco-animate mb-5 text-center">
          	<p class="breadcrumbs mb-0"><span class="mr-2"><a href="{{ route('home') }}">Beranda <i class="fa fa-chevron-right"></i></a></span> <span>Kontak <i class="fa fa-chevron-right"></i></span></p>
            <h1 class="mb-0 bread">Kontak</h1>
          </div>
        </div>
      </div>
    </section>

		<section class="ftco-section bg-light">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-md-12">
						<div class="wrapper px-md-4">
							<div class="row mb-5">
								<div class="col-md-3">
									<div class="dbox w-100 text-center">
				        		<div class="icon d-flex align-items-center justify-content-center">
				        			<span class="fa fa-map-marker"></span>
				        		</div>
				        		<div class="text">
                              <p><span>Address:</span> Universitas PGRI Semarang, Jl. Lontar No.24, Karangtempel, Kec. Semarang Tim., Kota Semarang, Jawa Tengah 50232</p>
					          </div>
				          </div>
								</div>
								<div class="col-md-3">
									<div class="dbox w-100 text-center">
				        		<div class="icon d-flex align-items-center justify-content-center">
				        			<span class="fa fa-phone"></span>
				        		</div>
				        		<div class="text">
                              <p><span>Phone:</span> <a href="tel:088802689233">088802689233</a></p>
					          </div>
				          </div>
								</div>
								<div class="col-md-3">
									<div class="dbox w-100 text-center">
				        		<div class="icon d-flex align-items-center justify-content-center">
				        			<span class="fa fa-paper-plane"></span>
				        		</div>
				        		<div class="text">
                              <p><span>Email:</span> <a href="mailto:emieayam11@gmail.com">emieayam11@gmail.com</a></p>
					          </div>
				          </div>
								</div>
								<div class="col-md-3">
									<div class="dbox w-100 text-center">
				        		<div class="icon d-flex align-items-center justify-content-center">
				        			<span class="fa fa-globe"></span>
				        		</div>
				        		<div class="text">
                              <p><span>Website</span> Universitas PGRI Semarang</p>
					          </div>
				          </div>
								</div>
							</div>
							<div class="row no-gutters">
								<div class="col-md-7">
									<div class="contact-wrap w-100 p-md-5 p-4">
										<h3 class="mb-4">Kontak</h3>
										<div id="contact-success" class="alert alert-success d-none" role="status" aria-live="polite">
											Pesan berhasil dikirim. Terima kasih telah menghubungi kami!
										</div>
										<form method="POST" id="contactForm" name="contactForm" class="contactForm">
											<div class="row">
												<div class="col-md-6">
													<div class="form-group">
                                                      <label class="label" for="name">Nama Lengkap</label>
                                                      <input type="text" class="form-control" name="name" id="name" placeholder="Nama Lengkap">
													</div>
												</div>
												<div class="col-md-6"> 
													<div class="form-group">
                                                      <label class="label" for="email">Email</label>
                                                      <input type="email" class="form-control" name="email" id="email" placeholder="Email">
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
                                                      <label class="label" for="subject">Subjek</label>
                                                      <input type="text" class="form-control" name="subject" id="subject" placeholder="Subjek">
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="#">Pesan</label>
														<textarea name="message" class="form-control" id="message" cols="30" rows="4" placeholder="Pesan"></textarea>
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
                                                      <input type="submit" value="Kirim Pesan" class="btn btn-primary">
														<div class="submitting"></div>
													</div>
												</div>
											</div>
										</form>
									</div>
								</div>
								<div class="col-md-5 order-md-first d-flex align-items-stretch">
									<iframe id="map" class="map" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15840.678156938937!2d110.4353683!3d-6.9893019!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708ca45a9c52c3%3A0x67e7482251eedfbc!2sUniversitas%20PGRI%20Semarang!5e0!3m2!1sid!2sid!4v1697075026763!5m2!1sid!2sid" width="100%" height="450" style="border: 0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Universitas PGRI Semarang"></iframe>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

    @push('scripts')
        <script>
            const contactForm = document.getElementById('contactForm');
            const contactSuccess = document.getElementById('contact-success');

            if (contactForm && contactSuccess) {
                contactForm.addEventListener('submit', function (event) {
                    event.preventDefault();
                    contactForm.reset();
                    contactSuccess.classList.remove('d-none');
                });
            }
        </script>
    @endpush
@endsection




