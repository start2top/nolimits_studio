<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Jobs\CreateGoogleCalendarEvent;
use App\Jobs\SendTelegramBookingNotification;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-12-29 12:00:00', 'Europe/Moscow'));
    }

    public function test_landing_renders(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('No Limits', false)
            ->assertSee('Оренбург', false)
            ->assertSee('Оставить заявку')
            ->assertSee('Что входит в лендинг')
            ->assertSee('Контур страницы')
            ->assertSee('https://t.me/nolimits_studio', false)
            ->assertSee('Написать в Telegram')
            ->assertSee('Написать в WhatsApp')
            ->assertSee('Официальный партнёр')
            ->assertSee('https://www.jivo.ru/?partner_id=48331', false)
            ->assertSee('https://sprinthost.ru/s45340', false);
    }

    public function test_guest_can_create_booking(): void
    {
        Queue::fake();

        $response = $this->postJson('/booking', [
            'name' => 'Анна Иванова',
            'phone' => '8 900 123-45-67',
            'slot' => '2026-12-30T11:00:00',
        ]);

        $response->assertCreated()
            ->assertJsonPath('booking.slot', '30.12.2026 11:00');

        $this->assertDatabaseHas('bookings', [
            'name' => 'Анна Иванова',
            'phone' => '+79001234567',
            'status' => BookingStatus::New->value,
        ]);

        Queue::assertPushed(CreateGoogleCalendarEvent::class);
        Queue::assertPushed(SendTelegramBookingNotification::class);
    }

    public function test_occupied_slot_is_rejected(): void
    {
        Booking::factory()->create([
            'slot' => '2026-12-30 11:00:00',
            'status' => BookingStatus::New,
        ]);

        $this->postJson('/booking', [
            'name' => 'Пётр',
            'phone' => '+79001112233',
            'slot' => '2026-12-30T11:00:00',
        ])->assertStatus(422)->assertJsonValidationErrors('slot');
    }

    public function test_cancelled_slot_can_be_rebooked(): void
    {
        Queue::fake();

        Booking::factory()->cancelled()->create([
            'slot' => '2026-12-30 11:00:00',
        ]);

        $this->postJson('/booking', [
            'name' => 'Пётр',
            'phone' => '+79001112233',
            'slot' => '2026-12-30T11:00:00',
        ])->assertCreated();
    }

    public function test_sunday_and_past_slots_are_invalid(): void
    {
        $this->postJson('/booking', [
            'name' => 'Анна',
            'phone' => '+79001234567',
            'slot' => '2026-12-29T11:00:00',
        ])->assertStatus(422);

        $this->postJson('/booking', [
            'name' => 'Анна',
            'phone' => '+79001234567',
            'slot' => '2027-01-03T11:00:00',
        ])->assertStatus(422);
    }

    public function test_slots_endpoint_marks_busy_times(): void
    {
        Booking::factory()->create([
            'slot' => '2026-12-30 11:00:00',
        ]);

        $this->getJson('/booking/slots?date=2026-12-30')
            ->assertOk()
            ->assertJsonFragment(['time' => '11:00', 'available' => false])
            ->assertJsonFragment(['time' => '12:00', 'available' => true]);
    }
}
