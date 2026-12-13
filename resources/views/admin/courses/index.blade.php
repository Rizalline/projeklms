@extends('admin.layouts.app')
@section('title', 'Kelola Kursus')
@section('breadcrumb-parent', 'Tables')
@section('breadcrumb', 'Basic')
@section('header-title', 'Tables')

@section('content')
<div class="main-content"><div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Daftar Kursus</h4>
                                    <p class="card-subtitle mb-4">Kelola kursus yang tampil di LMS: tambah, ubah, atau hapus kursus.</p>

                                    @if (session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                    @endif
                                    @if (session('error'))
                                    <div class="alert alert-danger">{{ session('error') }}</div>
                                    @endif

                                    <a href="{{ route('admin.courses.create') }}" class="btn btn-primary mb-3"><i class="mdi mdi-plus"></i> Tambah Kursus</a>

                                    <div class="table-responsive">
                                        <table class="table mb-0">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Judul</th>
                                                    <th>Kategori</th>
                                                    <th>Level</th>
                                                    <th>Materi</th>
                                                    <th>Status</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($courses ?? [] as $course)
                                                <tr>
                                                    <th scope="row">{{ $course->id }}</th>
                                                    <td>{{ $course->title }}</td>
                                                    <td>{{ $course->category->name }}</td>
                                                    <td>{{ $course->level }}</td>
                                                    <td>{{ $course->lessons_count ?? 0 }}</td>
                                                    <td>
                                                        @if ($course->is_published)
                                                        <span class="badge badge-soft-success">Terbit</span>
                                                        @else
                                                        <span class="badge badge-soft-warning">Draft</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-sm btn-info"><i class="mdi mdi-pencil"></i> Edit</a>
                                                        <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kursus ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger"><i class="mdi mdi-delete"></i> Hapus</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                @endforeach
                                                @if (count($courses ?? []) == 0)
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted">Belum ada kursus.</td>
                                                </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!-- end card-body-->
                            </div>
                            <!-- end card -->
                        </div>
                        <!-- end col -->
                    </div>
                    <!-- end row -->

                </div> <!-- container-fluid -->
            </div>
            <!-- End Page-content --></div>
@endsection
