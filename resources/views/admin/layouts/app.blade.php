<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'EnglishPath - Admin LMS')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta content="EnglishPath Learning Management System" name="description" />
    <meta content="EnglishPath" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link rel="shortcut icon" href="{{ asset('admin-assets/assets/images/favicon.ico') }}">
    <link href="{{ asset('admin-assets/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/assets/css/theme.min.css') }}" rel="stylesheet" type="text/css" />
    @yield('styles')
</head>
<body>
    <div id="layout-wrapper">
        @include('admin.layouts.header')
        @include('admin.layouts.sidebar')
        @yield('content')
        @include('admin.layouts.tools')
    </div>
    <div class="menu-overlay"></div>
    <script src="{{ asset('admin-assets/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('admin-assets/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin-assets/assets/js/metismenu.min.js') }}"></script>
    <script src="{{ asset('admin-assets/assets/js/waves.js') }}"></script>
    <script src="{{ asset('admin-assets/assets/js/simplebar.min.js') }}"></script>
    @yield('plugin-scripts')
    <script src="{{ asset('admin-assets/assets/js/theme.js') }}"></script>
    @yield('scripts')
</body>
</html>



