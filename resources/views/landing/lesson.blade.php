@extends('landing.layouts.app')
@section('title', $lesson->title . ' - EnglishPath')
@section('content')
    <section class="ftco-section bg-light">
        <div class="container">
            <p><a href="{{ route('student.dashboard') }}">Dashboard Belajar</a></p>
            <div class="bg-white p-4">
                <p class="text-primary mb-2">{{ $course->title }} · {{ $course->level }}</p>
                <h2 class="mb-4">{{ $lesson->title }}</h2>

                @if ($lesson->youtube_embed_url)
                    <div class="embed-responsive embed-responsive-16by9 mb-4">
                        <iframe class="embed-responsive-item"
                                src="{{ $lesson->youtube_embed_url }}"
                                title="{{ $lesson->title }}"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                loading="lazy"></iframe>
                    </div>
                @endif

                @if ($lesson->content)
                    <div class="mb-4">{{ $lesson->content }}</div>
                @endif

                @if ($progress)
                    <p class="text-success mb-0">Materi ini sudah selesai.</p>
                @else
                    <form method="POST" action="{{ route('student.lessons.complete', [$course, $lesson]) }}">
                        @csrf
                        <button type="submit" class="btn btn-primary py-3 px-4">Tandai selesai</button>
                    </form>
                @endif
            </div>
        </div>
    </section>
@endsection
