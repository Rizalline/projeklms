@extends('admin.layouts.app')
@section('title', 'Edit Siswa')
@section('breadcrumb-parent', 'Data Siswa')
@section('breadcrumb', 'Edit')
@section('header-title', 'Edit Siswa')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Ubah Data Siswa</h4>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('admin.students.update', $student) }}">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="name">Nama</label>
                                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $student->name) }}" maxlength="255" required>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $student->email) }}" maxlength="255" required>
                            </div>

                            <div class="form-group">
                                <label for="phone">Nomor HP/WhatsApp</label>
                                <input type="tel" id="phone" name="phone" class="form-control" value="{{ old('phone', $student->phone) }}" maxlength="30">
                            </div>

                            <div class="form-group">
                                <label for="address">Alamat</label>
                                <textarea id="address" name="address" class="form-control" rows="4" maxlength="1000">{{ old('address', $student->address) }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="{{ route('admin.students.show', $student) }}" class="btn btn-light">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
