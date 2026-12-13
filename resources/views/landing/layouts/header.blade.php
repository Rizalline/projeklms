<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-md-6 d-flex align-items-center">
                <p class="mb-0 phone pl-md-2">
                    <a href="#" class="mr-2"><span class="fa fa-phone mr-1"></span> +62 24 1234 5678</a>
                    <a href="#"><span class="fa fa-paper-plane mr-1"></span> info@englishpath.id</a>
                </p>
            </div>
            <div class="col-md-6 d-flex justify-content-md-end">
                <div class="social-media">
                    <p class="mb-0 d-flex">
                        <a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-facebook"><i class="sr-only">Facebook</i></span></a>
                        <a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-twitter"><i class="sr-only">Twitter</i></span></a>
                        <a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-instagram"><i class="sr-only">Instagram</i></span></a>
                        <a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-dribbble"><i class="sr-only">Dribbble</i></span></a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">EnglishPath</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="oi oi-menu"></span> Menu
        </button>
        <div class="collapse navbar-collapse" id="ftco-nav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item"><a href="{{ route('home') }}" class="nav-link">Beranda</a></li>
                <li class="nav-item"><a href="{{ route('about') }}" class="nav-link">Tentang</a></li>
                <li class="nav-item"><a href="{{ route('counselor') }}" class="nav-link">Tutor</a></li>
                <li class="nav-item"><a href="{{ route('courses.index') }}" class="nav-link">Kelas</a></li>
                <li class="nav-item"><a href="{{ route('pricing') }}" class="nav-link">Paket</a></li>
                <li class="nav-item"><a href="{{ route('blog') }}" class="nav-link">Artikel</a></li>
                <li class="nav-item"><a href="{{ route('contact') }}" class="nav-link">Kontak</a></li>
                @guest
                    <li class="nav-item"><a href="{{ route('home') }}#feedback" class="nav-link">Kritik dan Saran</a></li>
                    <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Masuk</a></li>
                @else
                    <li class="nav-item">
                        <form id="landing-logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
                            @csrf
                        </form>
                        <button type="submit" form="landing-logout-form" class="nav-link bg-transparent border-0">Keluar</button>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
<!-- END nav -->
