<?php

namespace App\Providers;

use App\Models\Feedback;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('access-admin', static fn (User $user): bool => $user->role === 'admin');

        view()->composer('admin.layouts.header', function (View $view): void {
            $notifications = collect()
                ->merge(User::query()->where('role', 'student')->latest()->limit(2)->get()->map(fn (User $user): array => [
                    'title' => $user->name,
                    'message' => 'Siswa baru mendaftar.',
                    'time' => $user->created_at,
                    'avatar' => 'admin-assets/assets/images/users/avatar-2.jpg',
                    'icon' => null,
                    'url' => route('admin.datatable'),
                ]))
                ->merge(Lesson::query()->with('course')->latest()->limit(2)->get()->map(fn (Lesson $lesson): array => [
                    'title' => 'Materi baru: '.$lesson->title,
                    'message' => 'Ditambahkan ke kelas '.$lesson->course->title.'.',
                    'time' => $lesson->created_at,
                    'avatar' => null,
                    'icon' => 'mdi mdi-book-open-page-variant',
                    'url' => route('admin.lessons.index'),
                ]))
                ->merge(Schema::hasTable('feedback') ? Feedback::query()->latest()->limit(2)->get()->map(fn (Feedback $feedback): array => [
                    'title' => 'Kritik dan saran baru',
                    'message' => $feedback->name.' memilih '.$feedback->course.'.',
                    'time' => $feedback->created_at,
                    'avatar' => null,
                    'icon' => 'mdi mdi-message-text-outline',
                    'url' => route('admin.dashboard'),
                ]) : collect())
                ->sortByDesc('time')
                ->take(6)
                ->values();

            $view->with('adminNotifications', $notifications);
        });

        if (str_contains(request()->getHost(), 'ngrok') || request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }
    }
}
