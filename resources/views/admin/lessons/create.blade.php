@extends('admin.layouts.app')
@section('title', 'Tambah Materi')
@section('breadcrumb-parent', 'Materi')
@section('breadcrumb', 'Tambah')
@section('header-title', 'Tambah Materi')
@section('content')
<div class="main-content"><div class="page-content"><div class="container-fluid"><div class="row"><div class="col-xl-8"><div class="card"><div class="card-body"><h4 class="card-title">Tambah Materi</h4><p class="card-subtitle mb-4">Tambahkan materi ke kelas.</p><form action="{{ route('admin.lessons.store') }}" method="POST">@csrf @include('admin.lessons._form')</form></div></div></div></div></div></div></div>
@endsection
