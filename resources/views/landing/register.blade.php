@extends('landing.layouts.app')
@section('title', 'Daftar - EnglishPath')
@section('content')
    <section class="ftco-section bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="wrapper px-md-4 py-5 bg-white">
                        <h3 class="mb-4 text-center">Daftar di EnglishPath</h3>
                        <div class="border p-3 mb-4">
                            <h5>Kelas yang dipilih</h5>
                            <p class="mb-1">{{ $course->title }}</p>
                            <p class="mb-0">Biaya: <strong>Rp{{ number_format($course->price, 0, ',', '.') }}</strong></p>
                        </div>
                        <p class="text-muted">Setelah daftar, kamu akan diarahkan ke halaman pembayaran aman Midtrans.</p>
                        @error('payment')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <form method="POST" action="{{ route('register.course.store', $course) }}">
                            @csrf
                            <div class="form-group">
                                <label for="name">Nama Lengkap</label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" autocomplete="name" required autofocus>
                                @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" autocomplete="email" required>
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="phone">Nomor HP/WhatsApp</label>
                                <input type="tel" name="phone" id="phone" class="form-control" value="{{ old('phone') }}" autocomplete="tel" required>
                                @error('phone')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="address">Alamat</label>
                                <textarea name="address" id="address" class="form-control" rows="3" autocomplete="street-address" required>{{ old('address') }}</textarea>
                                @error('address')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="password">Kata Sandi</label>
                                <input type="password" name="password" id="password" class="form-control" minlength="8" autocomplete="new-password" required>
                                @error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" minlength="8" autocomplete="new-password" required>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary py-3 px-4">Daftar</button>
                            </div>
                        </form>
                        <p class="mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk sekarang</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
