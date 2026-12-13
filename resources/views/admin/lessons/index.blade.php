@extends('admin.layouts.app')
@section('title', 'Kelola Kursus')
@section('breadcrumb-parent', 'Materi')
@section('breadcrumb', 'Kursus')
@section('header-title', 'Kelola Kursus')

@section('content')
<div class="main-content"><div class="page-content"><div class="container-fluid">
    <div class="row"><div class="col-12"><div class="card"><div class="card-body">
        <h4 class="card-title">Kelola Kursus</h4>
        <p class="card-subtitle mb-4">Kelola materi yang ada di setiap kelas.</p>
        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        <a href="{{ route('admin.lessons.create') }}" class="btn btn-primary mb-3"><i class="mdi mdi-plus"></i> Tambah Materi</a>
        <div class="table-responsive"><table class="table mb-0"><thead><tr><th>#</th><th>Kelas</th><th>Materi</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
            @php($lessonNumber = 1)
            @forelse ($courses as $course)
                @foreach ($course->lessons as $lesson)
                <tr><th>{{ $lessonNumber++ }}</th><td>{{ $course->title }}</td><td>{{ $lesson->title }}</td><td>{{ $lesson->position }}</td><td>@if ($lesson->is_published)<span class="badge badge-soft-success">Terbit</span>@else<span class="badge badge-soft-warning">Draft</span>@endif</td><td><a href="{{ route('admin.lessons.edit', $lesson) }}" class="btn btn-sm btn-info"><i class="mdi mdi-pencil"></i> Edit</a> <form action="{{ route('admin.lessons.destroy', $lesson) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus materi ini?');">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="mdi mdi-delete"></i> Hapus</button></form></td></tr>
                @endforeach
            @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada materi.</td></tr>
            @endforelse
        </tbody></table></div>
    </div></div></div></div>
</div></div></div>
@endsection
