@extends('landing.layouts.app')
@section('title', 'Checkout - EnglishPath')
@section('content')
    <section class="ftco-section bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="bg-white p-4">
                        <h2>Pesanan Kursus</h2>
                        <h4>{{ $course->title }}</h4>
                        <p>Total pembayaran: <strong>Rp{{ number_format($course->price, 0, ',', '.') }}</strong></p>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if ($midtransConfigured)
                            <div class="border p-3 mb-4">
                                <h5>Pembayaran dengan Midtrans</h5>
                                <p class="mb-0">Setelah membuat pesanan, kamu akan diarahkan ke halaman pembayaran aman Midtrans.</p>
                            </div>
                            <form method="POST" action="{{ route('courses.orders.store', $course) }}">
                                @csrf
                                <div class="form-group">
                                    <label for="phone">Nomor HP/WhatsApp</label>
                                    <input type="tel" id="phone" name="phone" class="form-control" value="{{ old('phone', auth()->user()->phone) }}" maxlength="30" required>
                                    @error('phone')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="address">Alamat</label>
                                    <textarea id="address" name="address" class="form-control" rows="3" maxlength="1000" required>{{ old('address', auth()->user()->address) }}</textarea>
                                    @error('address')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary py-3 px-4">Buat Pesanan</button>
                            </form>
                        @else
                            <div class="alert alert-warning mb-0">
                                Pembayaran Midtrans belum dikonfigurasi. Silakan hubungi admin.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
