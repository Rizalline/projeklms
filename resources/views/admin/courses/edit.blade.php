@extends('admin.layouts.app')
@section('title', 'Edit Kursus')
@section('breadcrumb-parent', 'Forms')
@section('breadcrumb', 'Elements')
@section('header-title', 'Form Elements')

@section('content')
<div class="main-content"><div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-xl-8">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Edit Kursus</h4>
                                    <p class="card-subtitle mb-4">Ubah data kursus, lalu klik Simpan.</p>

                                    <form action="{{ route('admin.courses.update', $course) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        @include('admin.courses._form')
                                    </form>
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
