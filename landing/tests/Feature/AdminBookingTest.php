<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_can_view_and_filter_bookings(): void
    {
        $admin = User::factory()->create();
        Booking::factory()->create(['name' => 'Новая заявка']);
        Booking::factory()->confirmed()->create(['name' => 'Подтверждённая']);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Новая заявка')
            ->assertSee('Подтверждённая')
            ->assertDontSee('Google Calendar');

        $this->actingAs($admin)
            ->get('/admin?status=confirmed')
            ->assertOk()
            ->assertSee('Подтверждённая')
            ->assertDontSee('Новая заявка');
    }

    public function test_admin_can_update_status_and_delete_booking(): void
    {
        $admin = User::factory()->create();
        $booking = Booking::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.bookings.update', $booking), [
                'status' => BookingStatus::Confirmed->value,
            ])
            ->assertRedirect();

        $this->assertSame(BookingStatus::Confirmed, $booking->fresh()->status);

        $this->actingAs($admin)
            ->delete(route('admin.bookings.destroy', $booking))
            ->assertRedirect();

        $this->assertDatabaseMissing('bookings', ['id' => $booking->id]);
    }

    public function test_admin_can_login_with_session(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@nolimits.local',
            'password' => 'password',
        ]);

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
    }
}
