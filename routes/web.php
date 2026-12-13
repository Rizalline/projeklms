<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\ApexChartController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\CoursePriceController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DatatableController;
use App\Http\Controllers\Admin\LessonController as AdminLessonController;
use App\Http\Controllers\Admin\OrderReviewController;
use App\Http\Controllers\Admin\ProductsGridController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CounselorController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseOrderController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransNotificationController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\CertificateController;
use App\Http\Controllers\Student\LessonController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/services', [ServicesController::class, 'index'])->name('services');
Route::get('/counselor', [CounselorController::class, 'index'])->name('counselor');
Route::get('/pricing', [PricingController::class, 'index'])->name('pricing');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog-single/{slug?}', [BlogController::class, 'show'])->name('blog.single');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::middleware('auth')->group(function () {
    Route::get('/courses/{course}/checkout', [CourseOrderController::class, 'checkout'])->name('courses.checkout');
    Route::post('/courses/{course}/orders', [CourseOrderController::class, 'store'])->name('courses.orders.store');
    Route::get('/orders/{order}', [CourseOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/pay', [CourseOrderController::class, 'pay'])->name('orders.pay');
});

Route::post('/payments/midtrans/notifications', MidtransNotificationController::class)
    ->name('payments.midtrans.notifications');

Route::middleware(['auth', 'can:access-admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/datatable', [DatatableController::class, 'index'])->name('datatable');
    Route::get('/products-grid', [ProductsGridController::class, 'index'])->name('products-grid');
    Route::get('/apex-chart', [ApexChartController::class, 'index'])->name('apex-chart');
    Route::get('/course-prices', [CoursePriceController::class, 'index'])->name('course-prices.index');
    Route::put('/courses/{course}/price', [CoursePriceController::class, 'update'])->name('course-prices.update');
    Route::get('/orders', [OrderReviewController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderReviewController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/mark-paid', [OrderReviewController::class, 'markPaid'])->name('orders.mark-paid');
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
    Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
    Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
    Route::resource('courses', AdminCourseController::class)->except(['show']);
    Route::resource('lessons', AdminLessonController::class)->except(['show']);
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::get('/register/{course}', [RegisteredUserController::class, 'form'])->name('register.course');
    Route::post('/register/{course}', [RegisteredUserController::class, 'store'])->name('register.course.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/student', [StudentDashboardController::class, 'index'])->name('student.dashboard');
    Route::get('/student/courses/{course}/certificate', [CertificateController::class, 'show'])->name('student.courses.certificate');
    Route::get('/student/courses/{course}/lessons/{lesson}', [LessonController::class, 'show'])->name('student.lessons.show');
    Route::post('/student/courses/{course}/lessons/{lesson}/complete', [LessonController::class, 'complete'])->name('student.lessons.complete');
});
