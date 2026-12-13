<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CoursePurchaseWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_catalog_shows_published_course_price(): void
    {
        $course = Course::factory()
            ->for(Category::factory())
            ->create(['price' => 350000]);

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee($course->title)
            ->assertSee('Rp350.000');
    }

    public function test_pricing_page_uses_saved_course_prices_and_links_to_registration(): void
    {
        $course = Course::factory()
            ->for(Category::factory())
            ->create([
                'title' => 'English for Work',
                'price' => 275000,
            ]);

        $this->get(route('pricing'))
            ->assertOk()
            ->assertSee($course->title)
            ->assertSee('Rp')
            ->assertSee('275.000')
            ->assertSee(route('register.course', $course), false)
            ->assertSee('Beli Kursus')
            ->assertSee(route('home').'#feedback', false);
    }

    public function test_home_course_card_separates_purchase_and_feedback_actions(): void
    {
        $course = Course::factory()
            ->for(Category::factory())
            ->create([
                'title' => 'English for Work',
                'price' => 275000,
            ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('register.course', $course), false)
            ->assertSee('Beli Kursus')
            ->assertSee(route('home').'#feedback', false)
            ->assertSee('Kirim Kritik dan Saran');
    }

    public function test_guest_is_redirected_to_login_before_checkout(): void
    {
        $course = Course::factory()
            ->for(Category::factory())
            ->create(['price' => 350000]);

        $this->get(route('courses.checkout', $course))
            ->assertRedirect(route('login'));
    }

    public function test_checkout_explains_midtrans_payment(): void
    {
        $this->configureMidtrans();
        $student = User::factory()->create();
        $course = Course::factory()
            ->for(Category::factory())
            ->create(['price' => 350000]);

        $this->actingAs($student)
            ->get(route('courses.checkout', $course))
            ->assertOk()
            ->assertSee('Rp350.000')
            ->assertSee('pembayaran aman Midtrans')
            ->assertSee('Buat Pesanan');
    }

    public function test_enrolled_student_cannot_open_checkout_for_the_same_course(): void
    {
        $student = User::factory()->create();
        $course = Course::factory()
            ->for(Category::factory())
            ->create(['price' => 350000]);
        Enrollment::factory()->for($student)->for($course)->create();

        $this->actingAs($student)
            ->get(route('courses.checkout', $course))
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('status', 'Kamu sudah terdaftar di kelas ini.');
    }

    public function test_guest_selects_a_course_then_registration_creates_a_pending_order(): void
    {
        $this->configureMidtrans();
        Http::preventStrayRequests();
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/test-token',
            ], 201),
        ]);
        $course = Course::factory()
            ->for(Category::factory())
            ->create(['price' => 350000]);

        $this->get(route('register'))
            ->assertRedirect(route('pricing'));

        $this->get(route('register.course', $course))
            ->assertOk()
            ->assertSee($course->title)
            ->assertSee('Rp350.000')
            ->assertSee('name="phone"', false);

        $response = $this->post(route('register.course.store', $course), [
            'name' => 'English Learner',
            'email' => 'checkout-learner@example.com',
            'phone' => '08123456789',
            'address' => 'Jalan Belajar 10, Semarang',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $student = User::query()->where('email', 'checkout-learner@example.com')->firstOrFail();
        $order = Order::query()->whereBelongsTo($student)->firstOrFail();

        $response->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/test-token');
        $this->assertAuthenticatedAs($student);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'course_id' => $course->id,
            'amount' => 350000,
            'status' => Order::STATUS_PENDING,
            'payment_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/test-token',
        ]);
        $this->assertNotNull($order->midtrans_order_id);
        $this->assertDatabaseMissing('enrollments', [
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);

        $this->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Lanjutkan Pembayaran')
            ->assertDontSee('name="payment_proof"', false);
    }

    public function test_course_without_a_price_cannot_be_ordered(): void
    {
        $student = User::factory()->create();
        $course = Course::factory()->for(Category::factory())->create(['price' => null]);

        $this->actingAs($student)
            ->get(route('courses.checkout', $course))
            ->assertNotFound();

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_student_can_create_a_pending_order_without_course_access(): void
    {
        $this->configureMidtrans();
        Http::preventStrayRequests();
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/test-token',
            ], 201),
        ]);
        $student = User::factory()->create();
        $course = Course::factory()
            ->for(Category::factory())
            ->create(['price' => 420000]);

        $response = $this->actingAs($student)
            ->post(route('courses.orders.store', $course), [
                'phone' => '08123456789',
                'address' => 'Jalan Belajar 10, Semarang',
            ]);

        $order = Order::query()->where('user_id', $student->id)->firstOrFail();
        $course->update(['price' => 990000]);

        $response->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/test-token');
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'course_id' => $course->id,
            'amount' => 420000,
            'currency' => 'IDR',
            'status' => Order::STATUS_PENDING,
            'payment_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/test-token',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'phone' => '08123456789',
            'address' => 'Jalan Belajar 10, Semarang',
        ]);
        $this->assertDatabaseMissing('enrollments', [
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);

        $this->actingAs($student)
            ->post(route('courses.orders.store', $course), [
                'phone' => '08123456789',
                'address' => 'Jalan Belajar 10, Semarang',
            ])
            ->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/test-token');

        $this->assertDatabaseCount('orders', 1);
        Http::assertSentCount(1);
        Http::assertSent(fn (ClientRequest $request): bool => $request->hasHeader('Authorization', 'Basic '.base64_encode('test-server-key:'))
                && $request->url() === 'https://app.sandbox.midtrans.com/snap/v1/transactions'
                && $request['transaction_details']['gross_amount'] === 420000
        );
    }

    public function test_order_is_not_created_when_midtrans_is_not_configured(): void
    {
        config(['services.midtrans.server_key' => null]);
        $student = User::factory()->create();
        $course = Course::factory()
            ->for(Category::factory())
            ->create(['price' => 420000]);

        $this->actingAs($student)
            ->post(route('courses.orders.store', $course), [
                'phone' => $student->phone,
                'address' => $student->address,
            ])
            ->assertSessionHasErrors('payment');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_registration_does_not_create_an_account_when_midtrans_is_not_configured(): void
    {
        config(['services.midtrans.server_key' => null]);
        $course = Course::factory()
            ->for(Category::factory())
            ->create(['price' => 350000]);

        $this->post(route('register.course.store', $course), [
            'name' => 'English Learner',
            'email' => 'checkout-learner@example.com',
            'phone' => '08123456789',
            'address' => 'Jalan Belajar 10, Semarang',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('payment');

        $this->assertDatabaseMissing('users', ['email' => 'checkout-learner@example.com']);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_admin_price_page_explains_when_there_are_no_courses(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.course-prices.index'))
            ->assertOk()
            ->assertSee('Belum ada kursus di database')
            ->assertSee('php artisan db:seed');
    }

    public function test_student_order_page_shows_midtrans_payment_action_without_upload_form(): void
    {
        $this->configureMidtrans();
        $student = User::factory()->create();
        $order = Order::factory()->for($student)->create();

        $this->actingAs($student)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Selesaikan pembayaran di Midtrans')
            ->assertSee('Lanjutkan Pembayaran')
            ->assertDontSee('Lihat Kelas')
            ->assertDontSee('name="payment_proof"', false);
    }

    public function test_valid_midtrans_settlement_marks_order_paid_and_enrolls_student(): void
    {
        config(['services.midtrans.server_key' => 'test-server-key']);
        $student = User::factory()->create();
        $course = Course::factory()->for(Category::factory())->create();
        $order = Order::factory()
            ->for($student)
            ->for($course)
            ->create([
                'amount' => 420000,
                'midtrans_order_id' => 'midtrans-settlement-123',
            ]);
        $notification = $this->signedNotification($order, [
            'transaction_status' => 'settlement',
        ]);

        $this->postJson(route('payments.midtrans.notifications'), $notification)
            ->assertOk();

        $order->refresh();
        $this->assertSame(Order::STATUS_PAID, $order->status);
        $this->assertNotNull($order->paid_at);
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_accepted_midtrans_capture_marks_order_paid_and_enrolls_student(): void
    {
        config(['services.midtrans.server_key' => 'test-server-key']);
        $student = User::factory()->create();
        $course = Course::factory()->for(Category::factory())->create();
        $order = Order::factory()
            ->for($student)
            ->for($course)
            ->create(['midtrans_order_id' => 'midtrans-capture-approved']);
        $notification = $this->signedNotification($order, [
            'transaction_status' => 'capture',
            'fraud_status' => 'accept',
        ]);

        $this->postJson(route('payments.midtrans.notifications'), $notification)
            ->assertOk();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => Order::STATUS_PAID,
        ]);
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_student_order_page_shows_paid_midtrans_order(): void
    {
        $student = User::factory()->create();
        $order = Order::factory()
            ->for($student)
            ->create([
                'status' => Order::STATUS_PAID,
                'midtrans_order_id' => 'midtrans-awaiting-approval',
                'paid_at' => now(),
            ]);

        $this->actingAs($student)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Pembayaran sudah diverifikasi')
            ->assertSee('Lihat Kelas')
            ->assertSee('href="' . route('student.dashboard') . '"', false)
            ->assertDontSee('Lanjutkan Pembayaran')
            ->assertDontSee('name="payment_proof"', false);
    }

    public function test_student_revisiting_checkout_after_payment_returns_to_the_order(): void
    {
        config(['services.midtrans.server_key' => 'test-server-key']);
        $student = User::factory()->create();
        $course = Course::factory()
            ->for(Category::factory())
            ->create([
                'is_published' => true,
                'price' => 350000,
            ]);
        $order = Order::factory()
            ->for($student)
            ->for($course)
            ->create([
                'status' => Order::STATUS_PAID,
                'midtrans_order_id' => 'midtrans-checkout-review',
            ]);

        $this->actingAs($student)
            ->post(route('courses.orders.store', $course), [
                'phone' => $student->phone,
                'address' => $student->address,
            ])
            ->assertRedirect(route('orders.show', $order));

        $this->assertDatabaseCount('orders', 1);
    }

    public function test_midtrans_notification_with_invalid_signature_cannot_enroll_student(): void
    {
        config(['services.midtrans.server_key' => 'test-server-key']);
        $student = User::factory()->create();
        $course = Course::factory()->for(Category::factory())->create();
        $order = Order::factory()
            ->for($student)
            ->for($course)
            ->create(['midtrans_order_id' => 'midtrans-invalid-signature']);
        $notification = $this->signedNotification($order, [
            'transaction_status' => 'settlement',
        ]);
        $notification['signature_key'] = str_repeat('0', 128);

        $this->postJson(route('payments.midtrans.notifications'), $notification)
            ->assertForbidden();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => Order::STATUS_PENDING,
        ]);
        $this->assertDatabaseMissing('enrollments', [
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_midtrans_notification_with_wrong_amount_cannot_enroll_student(): void
    {
        config(['services.midtrans.server_key' => 'test-server-key']);
        $student = User::factory()->create();
        $course = Course::factory()->for(Category::factory())->create();
        $order = Order::factory()
            ->for($student)
            ->for($course)
            ->create([
                'amount' => 420000,
                'midtrans_order_id' => 'midtrans-wrong-amount',
            ]);
        $notification = $this->signedNotification($order, [
            'gross_amount' => '420001.00',
            'transaction_status' => 'settlement',
        ]);

        $this->postJson(route('payments.midtrans.notifications'), $notification)
            ->assertUnprocessable();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => Order::STATUS_PENDING,
        ]);
        $this->assertDatabaseMissing('enrollments', [
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_midtrans_capture_without_accepted_fraud_status_does_not_enroll_student(): void
    {
        config(['services.midtrans.server_key' => 'test-server-key']);
        $student = User::factory()->create();
        $course = Course::factory()->for(Category::factory())->create();
        $order = Order::factory()
            ->for($student)
            ->for($course)
            ->create(['midtrans_order_id' => 'midtrans-capture-review']);
        $notification = $this->signedNotification($order, [
            'transaction_status' => 'capture',
            'fraud_status' => 'challenge',
        ]);

        $this->postJson(route('payments.midtrans.notifications'), $notification)
            ->assertOk();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => Order::STATUS_PENDING,
        ]);
        $this->assertDatabaseMissing('enrollments', [
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_student_cannot_start_payment_for_another_students_order(): void
    {
        Http::preventStrayRequests();
        $owner = User::factory()->create();
        $otherStudent = User::factory()->create();
        $order = Order::factory()->for($owner)->create();

        $this->actingAs($otherStudent)
            ->post(route('orders.pay', $order))
            ->assertNotFound();

        Http::assertNothingSent();
    }

    public function test_midtrans_api_error_returns_a_payment_error_without_marking_order_paid(): void
    {
        $this->configureMidtrans();
        Http::preventStrayRequests();
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'message' => 'Unauthorized',
            ], 401),
        ]);
        $student = User::factory()->create();
        $course = Course::factory()->for(Category::factory())->create([
            'price' => 420000,
        ]);

        $response = $this->actingAs($student)
            ->post(route('courses.orders.store', $course), [
                'phone' => '08123456789',
                'address' => 'Jalan Belajar 10, Semarang',
            ]);

        $order = Order::query()->whereBelongsTo($student)->firstOrFail();
        $response->assertRedirect(route('orders.show', $order))
            ->assertSessionHasErrors('payment');
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => Order::STATUS_PENDING,
            'payment_url' => null,
        ]);
        $this->assertDatabaseMissing('enrollments', [
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_student_dashboard_lists_orders_waiting_for_payment(): void
    {
        $student = User::factory()->create();
        $course = Course::factory()->for(Category::factory())->create();
        $order = Order::factory()->for($student)->for($course)->create();

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee($course->title)
            ->assertSee('Menunggu pembayaran');
    }

    public function test_student_dashboard_shows_when_admin_approves_payment(): void
    {
        $student = User::factory()->create();
        $course = Course::factory()->for(Category::factory())->create();
        $order = Order::factory()
            ->for($student)
            ->for($course)
            ->create([
                'status' => Order::STATUS_PAID,
                'paid_at' => now(),
            ]);

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee($course->title)
            ->assertSee('Pembayaran disetujui · kelas tersedia');
    }

    public function test_admin_can_manually_mark_a_midtrans_order_paid(): void
    {
        $admin = $this->createAdmin();
        $student = User::factory()->create();
        $course = Course::factory()->for(Category::factory())->create();
        $order = Order::factory()
            ->for($student)
            ->for($course)
            ->create(['midtrans_order_id' => 'midtrans-manual-paid']);

        $this->actingAs($admin)
            ->post(route('admin.orders.mark-paid', $order))
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => Order::STATUS_PAID,
            'payment_url' => null,
        ]);
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_admin_cannot_manually_mark_an_order_without_midtrans_id_paid(): void
    {
        $admin = $this->createAdmin();
        $order = Order::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.orders.mark-paid', $order))
            ->assertConflict();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => Order::STATUS_PENDING,
        ]);
    }

    public function test_legacy_direct_enrollment_route_is_not_available(): void
    {
        $student = User::factory()->create();
        $course = Course::factory()
            ->for(Category::factory())
            ->create(['price' => 420000]);

        $this->actingAs($student)
            ->post('/courses/'.$course->slug.'/enroll')
            ->assertNotFound();

        $this->assertDatabaseCount('enrollments', 0);
    }

    public function test_student_cannot_view_another_students_order(): void
    {
        $owner = User::factory()->create();
        $otherStudent = User::factory()->create();
        $order = Order::factory()->for($owner)->create();

        $this->actingAs($otherStudent)
            ->get(route('orders.show', $order))
            ->assertNotFound();
    }

    public function test_admin_can_set_course_price_and_students_cannot(): void
    {
        $admin = $this->createAdmin();
        $student = User::factory()->create();
        $course = Course::factory()->for(Category::factory())->create(['price' => null]);

        $this->actingAs($student)
            ->put(route('admin.course-prices.update', $course), ['price' => 275000])
            ->assertForbidden();

        $this->actingAs($admin)
            ->put(route('admin.course-prices.update', $course), ['price' => 275000])
            ->assertRedirect(route('admin.course-prices.index'));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'price' => 275000,
        ]);
    }

    public function test_admin_pages_list_course_prices_and_orders(): void
    {
        $admin = $this->createAdmin();
        $course = Course::factory()
            ->for(Category::factory())
            ->create([
                'title' => 'English for Work',
                'price' => 275000,
            ]);
        $order = Order::factory()
            ->for(User::factory())
            ->for($course)
            ->create();

        $this->actingAs($admin)
            ->get(route('admin.course-prices.index'))
            ->assertOk()
            ->assertSee('Atur Harga Kursus')
            ->assertSee('English for Work')
            ->assertSee('value="275000"', false);

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('English for Work');
    }

    public function test_registration_requires_phone_and_address(): void
    {
        $course = Course::factory()
            ->for(Category::factory())
            ->create(['price' => 350000]);

        $this->post(route('register.course.store', $course), [
            'name' => 'Learner',
            'email' => 'learner@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
            ->assertSessionHasErrors(['phone', 'address']);

        $this->assertDatabaseMissing('users', ['email' => 'learner@example.com']);
    }

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function signedNotification(Order $order, array $overrides = []): array
    {
        $notification = array_merge([
            'order_id' => $order->midtrans_order_id,
            'status_code' => '200',
            'gross_amount' => number_format($order->amount, 2, '.', ''),
            'transaction_status' => 'pending',
            'fraud_status' => 'accept',
            'currency' => 'IDR',
        ], $overrides);
        $notification['signature_key'] = hash('sha512', implode('', [
            $notification['order_id'],
            $notification['status_code'],
            $notification['gross_amount'],
            config('services.midtrans.server_key'),
        ]));

        return $notification;
    }

    private function configureMidtrans(): void
    {
        config([
            'services.midtrans' => [
                'server_key' => 'test-server-key',
                'is_production' => false,
            ],
        ]);
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }
}
