@extends('admin.layouts.app')
@section('title', 'Edit Materi')
@section('breadcrumb-parent', 'Materi')
@section('breadcrumb', 'Edit')
@section('header-title', 'Edit Materi')
@section('content')
<div class="main-content"><div class="page-content"><div class="container-fluid"><div class="row"><div class="col-xl-8"><div class="card"><div class="card-body"><h4 class="card-title">Edit Materi</h4><p class="card-subtitle mb-4">Ubah materi kelas.</p><form action="{{ route('admin.lessons.update', $lesson) }}" method="POST">@csrf @method('PUT') @include('admin.lessons._form')</form></div></div></div></div></div></div></div>
@endsection
