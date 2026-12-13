@extends('landing.layouts.app')
@section('title', 'Artikel Detail')
@section('content')
    
    <section class="hero-wrap hero-wrap-2" style="background-image: url('{{ asset('landing/images/English.png') }}');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
          <div class="col-md-9 ftco-animate mb-5 text-center">
          	<p class="breadcrumbs mb-0"><span class="mr-2"><a href="{{ route('home') }}">Beranda <i class="fa fa-chevron-right"></i></a></span> <span class="mr-2"><a href="{{ route('home') }}">Artikel <i class="fa fa-chevron-right"></i></a></span> <span>Artikel Detail <i class="fa fa-chevron-right"></i></span></p>
            <h1 class="mb-0 bread">Artikel Detail</h1>
          </div>
        </div>
      </div>
    </section>

		<section class="ftco-section ftco-degree-bg">
      <div class="container">
        <div class="row">
          <div class="col-lg-8 ftco-animate">
          	<p>
              <img src="{{ asset('landing/images/' . $article['image']) }}" alt="{{ $article['title'] }}" class="img-fluid">
            </p>
            <h2 class="mb-3">{{ $article['title'] }}</h2>
            <p>{{ $article['intro'] }}</p>
            <p>{{ $article['detail'] }}</p>
            <h2 class="mb-3 mt-5">{{ $article['section'] }}</h2>
            <p>
              <img src="{{ asset('landing/images/blog-2.jpg') }}" alt="" class="img-fluid">
            </p>
            @foreach ($article['paragraphs'] as $paragraph)
            <p>{{ $paragraph }}</p>
            @endforeach
            <div class="tag-widget post-tag-container mb-5 mt-5">
              <div class="tagcloud">
                <a href="#" class="tag-cloud-link">Life</a>
                <a href="#" class="tag-cloud-link">Sport</a>
                <a href="#" class="tag-cloud-link">Tech</a>
                <a href="#" class="tag-cloud-link">Travel</a>
              </div>
            </div>
            
            <div class="about-author d-flex p-4 bg-light">
              <div class="bio mr-5">
                 <img src="{{ asset('landing/images/image.png') }}" alt="Foto Admin EnglishPath" class="img-fluid mb-4">
              </div>
              <div class="desc">
                <h3>Admin EnglishPath</h3>
                <p>Materi bahasa Inggris disusun untuk membantu peserta belajar secara konsisten. Ducimus itaque, autem necessitatibus voluptate quod mollitia delectus aut, sunt placeat nam vero culpa sapiente consectetur similique, inventore eos fugit cupiditate numquam!</p>
              </div>
            </div>


            <div class="pt-5 mt-5">
              <h3 class="mb-5">6 Comments</h3>
              <ul class="comment-list">
                <li class="comment">
                  <div class="vcard bio">
                    <img src="{{ asset('landing/images/image.png') }}" alt="Foto Siswa EnglishPath">
                  </div>
                  <div class="comment-body">
                    <h3>Rina Anggraini</h3>
                    <div class="meta">Juni 12, 2026 at 09:15am</div>
                    <p>Latihan singkat setiap hari membuat saya lebih mudah mengingat kosakata baru.</p>
                    <p><a href="#" class="reply">Reply</a></p>
                  </div>
                </li>

                <li class="comment">
                  <div class="vcard bio">
                    <img src="{{ asset('landing/images/image.png') }}" alt="Foto Siswa EnglishPath">
                  </div>
                  <div class="comment-body">
                    <h3>Bagas Prakoso</h3>
                    <div class="meta">Juni 18, 2026 at 02:40pm</div>
                    <p>Contoh kalimat dalam artikel membantu saya menggunakan kata baru dalam percakapan.</p>
                    <p><a href="#" class="reply">Reply</a></p>
                  </div>

                  <ul class="children">
                    <li class="comment">
                      <div class="vcard bio">
                        <img src="{{ asset('landing/images/image.png') }}" alt="Foto Siswa EnglishPath">
                      </div>
                      <div class="comment-body">
                        <h3>Melati Sari</h3>
                        <div class="meta">Juni 24, 2026 at 10:05am</div>
                        <p>Saya mencoba mencatat kosakata berdasarkan tema agar lebih cepat mengingatnya.</p>
                        <p><a href="#" class="reply">Reply</a></p>
                      </div>


                      <ul class="children">
                        <li class="comment">
                          <div class="vcard bio">
                            <img src="{{ asset('landing/images/image.png') }}" alt="Foto Siswa EnglishPath">
                          </div>
                          <div class="comment-body">
                            <h3>Yoga Ramadhan</h3>
                            <div class="meta">Juli 3, 2026 at 04:20pm</div>
                            <p>Bagian latihan membuat proses belajar terasa praktis dan tidak membosankan.</p>
                            <p><a href="#" class="reply">Reply</a></p>
                          </div>

                            <ul class="children">
                              <li class="comment">
                                <div class="vcard bio">
                                  <img src="{{ asset('landing/images/image.png') }}" alt="Foto Siswa EnglishPath">
                                </div>
                                <div class="comment-body">
                                  <h3>Putri Lestari</h3>
                                  <div class="meta">Juli 11, 2026 at 08:35am</div>
                                  <p>Saya menjadi lebih percaya diri memakai kosakata baru saat menulis pesan berbahasa Inggris.</p>
                                  <p><a href="#" class="reply">Reply</a></p>
                                </div>
                              </li>
                            </ul>
                        </li>
                      </ul>
                    </li>
                  </ul>
                </li>

                <li class="comment">
                  <div class="vcard bio">
                    <img src="{{ asset('landing/images/image.png') }}" alt="Foto Siswa EnglishPath">
                  </div>
                  <div class="comment-body">
                    <h3>Arif Setiawan</h3>
                    <div class="meta">Juli 19, 2026 at 01:50pm</div>
                    <p>Penjelasan yang bertahap membantu saya belajar tanpa merasa kewalahan.</p>
                    <p><a href="#" class="reply">Reply</a></p>
                  </div>
                </li>
              </ul>
              <!-- END comment-list -->
              
              <div class="comment-form-wrap pt-5">
                <h3 class="mb-5">Leave a comment</h3>
                <form action="#" class="p-5 bg-light">
                  <div class="form-group">
                    <label for="name">Name *</label>
                    <input type="text" class="form-control" id="name">
                  </div>
                  <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" class="form-control" id="email">
                  </div>
                  <div class="form-group">
                    <label for="website">Website</label>
                    <input type="url" class="form-control" id="website">
                  </div>

                  <div class="form-group">
                    <label for="message">Pesan</label>
                    <textarea name="" id="message" cols="30" rows="10" class="form-control"></textarea>
                  </div>
                  <div class="form-group">
                    <input type="submit" value="Post Comment" class="btn py-3 px-4 btn-primary">
                  </div>

                </form>
              </div>
            </div>

          </div> <!-- .col-md-8 -->
          <div class="col-lg-4 sidebar pl-lg-5 ftco-animate">
            <div class="sidebar-box">
              <form action="#" class="search-form">
                <div class="form-group">
                  <span class="fa fa-search"></span>
                  <input type="text" class="form-control" placeholder="Type a keyword and hit enter">
                </div>
              </form>
            </div>
            <div class="sidebar-box ftco-animate">
              <div class="categories">
                <h3>Kelas</h3>
                <li><a href="#">Basic English <span class="fa fa-chevron-right"></span></a></li>
                <li><a href="#">English Conversation <span class="fa fa-chevron-right"></span></a></li>
                <li><a href="#">Grammar Mastery <span class="fa fa-chevron-right"></span></a></li>
                <li><a href="#">TOEFL Preparation <span class="fa fa-chevron-right"></span></a></li>
                <li><a href="#">IELTS Preparation <span class="fa fa-chevron-right"></span></a></li>
                <li><a href="#">Business English <span class="fa fa-chevron-right"></span></a></li>
              </div>
            </div>

            <div class="sidebar-box ftco-animate">
              <h3>Recent Artikel</h3>
              <div class="block-21 mb-4 d-flex">
                 <a class="blog-img mr-4" style="background-image: url({{ asset('landing/images/blog-1.jpg') }});"></a>
                <div class="text">
                  <h3 class="heading"><a href="{{ route('blog.single', 'kosakata-harian') }}">Cara Meningkatkan Kosakata Setiap Hari</a></h3>
                  <div class="meta">
                    <div><a href="#"><span class="fa fa-calendar"></span> Jun. 12, 2026</a></div>
                    <div><a href="#"><span class="fa fa-user"></span> Admin EnglishPath</a></div>
                    <div><a href="#"><span class="fa fa-comment"></span> 19</a></div>
                  </div>
                </div>
              </div>
              <div class="block-21 mb-4 d-flex">
                 <a class="blog-img mr-4" style="background-image: url({{ asset('landing/images/blog-2.jpg') }});"></a>
                <div class="text">
                  <h3 class="heading"><a href="{{ route('blog.single', 'speaking-pemula') }}">Latihan Speaking untuk Pemula</a></h3>
                  <div class="meta">
                    <div><a href="#"><span class="fa fa-calendar"></span> Jun. 27, 2026</a></div>
                    <div><a href="#"><span class="fa fa-user"></span> Admin EnglishPath</a></div>
                    <div><a href="#"><span class="fa fa-comment"></span> 19</a></div>
                  </div>
                </div>
              </div>
              <div class="block-21 mb-4 d-flex">
                 <a class="blog-img mr-4" style="background-image: url({{ asset('landing/images/blog-3.jpg') }});"></a>
                <div class="text">
                  <h3 class="heading"><a href="{{ route('blog.single', 'persiapan-tes') }}">Strategi Persiapan Tes Bahasa Inggris</a></h3>
                  <div class="meta">
                    <div><a href="#"><span class="fa fa-calendar"></span> Jul. 5, 2026</a></div>
                    <div><a href="#"><span class="fa fa-user"></span> Admin EnglishPath</a></div>
                    <div><a href="#"><span class="fa fa-comment"></span> 19</a></div>
                  </div>
                </div>
              </div>
            </div>

            <div class="sidebar-box ftco-animate">
              <h3>Tag Cloud</h3>
              <div class="tagcloud">
                <a href="#" class="tag-cloud-link">Grammar</a>
                <a href="#" class="tag-cloud-link">Speaking</a>
                <a href="#" class="tag-cloud-link">TOEFL</a>
                <a href="#" class="tag-cloud-link">IELTS</a>
                <a href="#" class="tag-cloud-link">Vocabulary</a>
                <a href="#" class="tag-cloud-link">Grammar</a>
                <a href="#" class="tag-cloud-link">Speaking</a>
                <a href="#" class="tag-cloud-link">Vocabulary</a>
              </div>
            </div>

            <div class="sidebar-box ftco-animate">
              <h3>Paragraph</h3>
              <p>Materi bahasa Inggris disusun untuk membantu peserta belajar secara konsisten. Ducimus itaque, autem necessitatibus voluptate quod mollitia delectus aut, sunt placeat nam vero culpa sapiente consectetur similique, inventore eos fugit cupiditate numquam!</p>
            </div>
          </div>

        </div>
      </div>
    </section> <!-- .section -->

    
@endsection




