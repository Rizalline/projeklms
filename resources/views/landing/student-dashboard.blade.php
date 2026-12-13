@extends('landing.layouts.app')
@section('title', 'Dashboard Belajar - EnglishPath')
@section('content')
    <section class="ftco-section bg-light">
        <div class="container">
            <div class="row mb-4">
                <div class="col-12">
                    <h2>Dashboard Belajar</h2>
                    <p class="text-muted">Kelas yang kamu ikuti dan materi pembelajaranmu.</p>
                </div>
            </div>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if ($orders->isNotEmpty())
                <div class="bg-white p-4 mb-4">
                    <h4>Pesanan Kursus</h4>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Pesanan</th>
                                    <th>Kursus</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>{{ $order->order_number }}</td>
                                        <td>{{ $order->course->title }}</td>
                                        <td>Rp{{ number_format($order->amount, 0, ',', '.') }}</td>
                                        <td>
                                            @if ($order->status === \App\Models\Order::STATUS_PAID)
                                                Pembayaran disetujui · kelas tersedia
                                            @elseif ($order->status === \App\Models\Order::STATUS_FAILED)
                                                Pembayaran gagal
                                            @else
                                                Menunggu pembayaran
                                            @endif
                                        </td>
                                        <td><a href="{{ route('orders.show', $order) }}">Lihat pesanan</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            @if ($enrollments->isEmpty())
                <div class="bg-white p-4">
                    <h4>Belum ada kelas yang diikuti</h4>
                    <p>Jelajahi kelas EnglishPath dan mulai belajar sesuai levelmu.</p>
                    <a href="{{ route('courses.index') }}" class="btn btn-primary py-3 px-4">Lihat Kelas</a>
                </div>
            @else
                <div class="row">
                    @foreach ($enrollments as $enrollment)
                        <div class="col-md-6 mb-4">
                            <div class="bg-white p-4 h-100">
                                <span class="text-primary">{{ $enrollment->course->category->name }} · {{ $enrollment->course->level }}</span>
                                <h4 class="mt-2">{{ $enrollment->course->title }}</h4>

                                @if ($enrollment->course->lessons->isNotEmpty())
                                    <ul class="list-unstyled mt-3">
                                        @foreach ($enrollment->course->lessons as $lesson)
                                            <li class="mb-2">
                                                <a href="{{ route('student.lessons.show', [$enrollment->course, $lesson]) }}">
                                                    {{ $lesson->title }}
                                                </a>
                                                @if ($enrollment->progress->contains('lesson_id', $lesson->id))
                                                    <span class="text-success">· Selesai</span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-muted mt-3 mb-0">Materi untuk kelas ini belum tersedia.</p>
                                @endif

                                @if ($enrollment->isCompleted())
                                    <a href="{{ route('student.courses.certificate', $enrollment->course) }}" class="btn btn-primary mt-3">
                                        Download PDF
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
