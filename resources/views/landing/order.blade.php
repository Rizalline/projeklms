@extends('landing.layouts.app')
@section('title', 'Pesanan ' . $order->order_number . ' - EnglishPath')
@section('content')
    <section class="ftco-section bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="bg-white p-4">
                        <p><a href="{{ route('student.dashboard') }}">Dashboard Belajar</a></p>
                        <h2>Pesanan {{ $order->order_number }}</h2>
                        <h4>{{ $order->course->title }}</h4>
                        <p>Total pembayaran: <strong>Rp{{ number_format($order->amount, 0, ',', '.') }}</strong></p>

                        @if (session('status'))
                            <div class="alert alert-success">{{ session('status') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if ($order->status === \App\Models\Order::STATUS_PAID)
                            <div class="alert alert-success">Pembayaran sudah diverifikasi. Kursus tersedia di dashboard belajar.</div>
                            <a href="{{ route('student.dashboard') }}" class="btn btn-primary py-3 px-4">Lihat Kelas</a>
                        @elseif ($order->status === \App\Models\Order::STATUS_FAILED)
                            <div class="alert alert-danger">Pembayaran gagal atau kedaluwarsa. Kamu dapat mencoba lagi.</div>
                        @elseif ($order->status === \App\Models\Order::STATUS_PENDING)
                            <div class="alert alert-info">Selesaikan pembayaran di Midtrans. Status pesanan akan diperbarui otomatis setelah pembayaran terkonfirmasi.</div>
                        @endif

                        @if (in_array($order->status, [
                            \App\Models\Order::STATUS_PENDING,
                            \App\Models\Order::STATUS_FAILED,
                        ], true))
                            <form method="POST" action="{{ route('orders.pay', $order) }}">
                                @csrf
                                <button type="submit" class="btn btn-primary py-3 px-4">
                                    {{ $order->status === \App\Models\Order::STATUS_PENDING ? 'Lanjutkan Pembayaran' : 'Coba Bayar Lagi' }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
