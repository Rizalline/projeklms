@extends('admin.layouts.app')
@section('title', 'Harga Kursus')
@section('breadcrumb-parent', 'Kursus')
@section('breadcrumb', 'Harga')
@section('header-title', 'Harga Kursus')
@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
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

                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Harga Kursus</h4>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Kursus</th>
                                        <th>Kategori</th>
                                        <th>Harga (Rupiah)</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($courses as $course)
                                        <tr>
                                            <td>{{ $course->title }}</td>
                                            <td>{{ $course->category->name }}</td>
                                            <td>
                                                <form method="POST" action="{{ route('admin.course-prices.update', $course) }}" class="d-flex">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="number" name="price" class="form-control mr-2" min="1" step="1" value="{{ old('price', $course->price) }}" required>
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center">
                                                    Belum ada kursus di database. Jalankan <code>php artisan db:seed</code> untuk menambahkan kursus contoh, lalu atur harganya di sini.
                                                </td>
                                            </tr>
                                        @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{ $courses->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
