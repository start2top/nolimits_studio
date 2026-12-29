<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Jobs\CreateGoogleCalendarEvent;
use App\Jobs\SendTelegramBookingNotification;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Создание заявки: транзакция, блокировка слота, постановка Job-ов в очередь.
 */
class BookingService
{
    public function __construct(
        private BookingSlotService $slots,
    ) {}

    /**
     * @param  array{name: string, phone: string, slot: string}  $data
     */
    public function create(array $data): Booking
    {
        $tz = $this->slots->timezone();
        $slot = Carbon::parse($data['slot'], $tz)->seconds(0);

        $booking = DB::transaction(function () use ($data, $slot) {
            $taken = Booking::query()
                ->active()
                ->where('slot', $slot->format('Y-m-d H:i:s'))
                ->lockForUpdate()
                ->exists();

            if ($taken) {
                throw ValidationException::withMessages([
                    'slot' => 'Это время уже занято. Выберите другой слот.',
                ]);
            }

            return Booking::query()->create([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'slot' => $slot->format('Y-m-d H:i:s'),
                'status' => BookingStatus::New,
            ]);
        });

        // Внешние API не должны тормозить ответ клиенту
        CreateGoogleCalendarEvent::dispatch($booking);
        SendTelegramBookingNotification::dispatch($booking);

        return $booking;
    }
}
