@extends('admin.layouts.app')
@section('title', 'Pesanan')
@section('breadcrumb-parent', 'Pesanan')
@section('breadcrumb', 'Pesanan')
@section('header-title', 'Pesanan')
@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Pesanan Kursus</h4>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Nomor Pesanan</th>
                                        <th>Siswa</th>
                                        <th>Kursus</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($orders as $order)
                                        <tr>
                                            <td>{{ $order->order_number }}</td>
                                            <td>{{ $order->user->name }}</td>
                                            <td>{{ $order->course->title }}</td>
                                            <td>Rp{{ number_format($order->amount, 0, ',', '.') }}</td>
                                            <td>
                                                @switch($order->status)
                                                    @case(\App\Models\Order::STATUS_PENDING)
                                                        Menunggu pembayaran
                                                        @break
                                                    @case(\App\Models\Order::STATUS_FAILED)
                                                        Pembayaran gagal
                                                        @break
                                                    @default
                                                        Lunas
                                                @endswitch
                                            </td>
                                            <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary">Periksa</a></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="text-center">Belum ada pesanan.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
