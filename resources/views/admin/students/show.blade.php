@extends('admin.layouts.app')
@section('title', 'Detail Siswa')
@section('breadcrumb-parent', 'Data Siswa')
@section('breadcrumb', 'Detail')
@section('header-title', 'Detail Siswa')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-2">Profil Siswa</h4>
                            <div class="mb-2">
                                <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-primary">
                                    <i class="mdi mdi-pencil mr-1"></i>Edit Siswa
                                </a>
                                <a href="{{ route('admin.datatable') }}" class="btn btn-light">Kembali ke Data Siswa</a>
                            </div>
                        </div>

                        <dl class="row mb-0">
                            <dt class="col-sm-3">Nama</dt>
                            <dd class="col-sm-9">{{ $student->name }}</dd>
                            <dt class="col-sm-3">Email</dt>
                            <dd class="col-sm-9">{{ $student->email }}</dd>
                            <dt class="col-sm-3">Nomor HP/WhatsApp</dt>
                            <dd class="col-sm-9">{{ $student->phone ?: '-' }}</dd>
                            <dt class="col-sm-3">Alamat</dt>
                            <dd class="col-sm-9">{{ $student->address ?: '-' }}</dd>
                            <dt class="col-sm-3">Tanggal Daftar</dt>
                            <dd class="col-sm-9">{{ $student->created_at->format('d/m/Y H:i') }}</dd>
                        </dl>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Kursus yang Diikuti</h4>
                        @if ($student->enrollments->isEmpty())
                            <p class="text-muted mb-0">Siswa belum mengikuti kursus.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Kursus</th>
                                            <th>Tanggal Bergabung</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($student->enrollments as $enrollment)
                                            <tr>
                                                <td>{{ $enrollment->course->title }}</td>
                                                <td>{{ $enrollment->enrolled_at->format('d/m/Y') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Riwayat Pesanan</h4>
                        @if ($student->orders->isEmpty())
                            <p class="text-muted mb-0">Belum ada riwayat pesanan.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Nomor Pesanan</th>
                                            <th>Kursus</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($student->orders as $order)
                                            <tr>
                                                <td>{{ $order->order_number }}</td>
                                                <td>{{ $order->course->title }}</td>
                                                <td>Rp{{ number_format($order->amount, 0, ',', '.') }}</td>
                                                <td>{{ $order->status }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
