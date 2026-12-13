@extends('admin.layouts.app')
@section('title', 'Detail Pesanan')
@section('breadcrumb-parent', 'Pesanan')
@section('breadcrumb', 'Periksa')
@section('header-title', 'Detail Pesanan')
@section('styles')
    <link href="{{ asset('admin-assets/plugins/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
    <style>
        .payment-confirmation-modal .swal2-actions {
            gap: 0.75rem;
        }

        .payment-confirmation-modal .swal2-actions .swal2-styled {
            margin: 0;
        }
    </style>
@endsection
@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                @if (session('status'))
                    <div class="d-none" data-payment-success="{{ session('status') }}"></div>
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

                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Pesanan {{ $order->order_number }}</h4>
                        <dl class="row">
                            <dt class="col-sm-3">Status</dt>
                            <dd class="col-sm-9">
                                @if ($order->status === \App\Models\Order::STATUS_PAID)
                                    <span class="badge badge-success px-3 py-2">
                                        <i class="mdi mdi-check-circle mr-1"></i>Lunas dan disetujui
                                    </span>
                                @else
                                    @if ($order->status === \App\Models\Order::STATUS_PENDING)
                                        <span class="badge badge-warning px-3 py-2">Menunggu pembayaran</span>
                                    @elseif ($order->status === \App\Models\Order::STATUS_FAILED)
                                        <span class="badge badge-danger px-3 py-2">Pembayaran gagal</span>
                                    @else
                                        <span class="badge badge-secondary px-3 py-2">{{ $order->status }}</span>
                                    @endif
                                @endif
                            </dd>
                            <dt class="col-sm-3">Siswa</dt><dd class="col-sm-9">{{ $order->user->name }}</dd>
                            <dt class="col-sm-3">Email</dt><dd class="col-sm-9">{{ $order->user->email }}</dd>
                            <dt class="col-sm-3">Nomor HP/WhatsApp</dt><dd class="col-sm-9">{{ $order->user->phone }}</dd>
                            <dt class="col-sm-3">Alamat</dt><dd class="col-sm-9">{{ $order->user->address }}</dd>
                            <dt class="col-sm-3">Kursus</dt><dd class="col-sm-9">{{ $order->course->title }}</dd>
                            <dt class="col-sm-3">Total</dt><dd class="col-sm-9">Rp{{ number_format($order->amount, 0, ',', '.') }}</dd>
                            @if ($order->midtrans_order_id)
                                <dt class="col-sm-3">ID pesanan Midtrans</dt><dd class="col-sm-9">{{ $order->midtrans_order_id }}</dd>
                            @endif
                        </dl>

                        <div class="d-flex flex-wrap align-items-center mt-3">
                            @if (in_array($order->status, [
                                \App\Models\Order::STATUS_PENDING,
                                \App\Models\Order::STATUS_FAILED,
                            ], true) && $order->midtrans_order_id)
                                <form id="mark-paid-form" method="POST" action="{{ route('admin.orders.mark-paid', $order) }}" class="d-inline-block mr-2 mb-2">
                                    @csrf
                                    <button type="button" id="mark-paid-button" class="btn btn-success">
                                        <i class="mdi mdi-check-all mr-1"></i>Tandai Lunas
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('admin.orders.index') }}" class="btn btn-light mb-2">Kembali ke Pesanan</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('plugin-scripts')
    <script src="{{ asset('admin-assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
@endsection
@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var markPaidButton = document.getElementById('mark-paid-button');
            var markPaidForm = document.getElementById('mark-paid-form');

            if (markPaidButton && markPaidForm) {
                markPaidButton.addEventListener('click', function () {
                    Swal.fire({
                        title: 'Tandai pesanan lunas?',
                        html: 'Status pesanan akan diubah menjadi <strong>Lunas</strong><br>dan akses kursus akan dibuka untuk siswa.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, tandai lunas',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#6c757d',
                        reverseButtons: true,
                        customClass: {
                            popup: 'payment-confirmation-modal',
                            actions: 'payment-confirmation-actions',
                            confirmButton: 'btn btn-success px-3',
                            cancelButton: 'btn btn-secondary px-3'
                        },
                        buttonsStyling: false
                    }).then(function (result) {
                        if (result.value) {
                            markPaidForm.submit();
                        }
                    });
                });
            }

            @if (session('status'))
            var paymentSuccess = document.querySelector('[data-payment-success]');
            Swal.fire({
                title: 'Pesanan berhasil ditandai lunas',
                text: paymentSuccess ? paymentSuccess.dataset.paymentSuccess : 'Akses kursus sudah dibuka untuk siswa.',
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#28a745',
                customClass: {
                    confirmButton: 'btn btn-success px-4'
                },
                buttonsStyling: false
            });
            @endif
        });
    </script>
@endsection
