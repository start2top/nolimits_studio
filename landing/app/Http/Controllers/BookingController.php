<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Services\BookingService;
use App\Services\BookingSlotService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(
        private BookingSlotService $slots,
        private BookingService $bookings,
    ) {}

    /**
     * Слоты на дату для JS-календаря.
     */
    public function slots(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
        ], [
            'date.required' => 'Укажите дату.',
            'date.date_format' => 'Дата должна быть в формате ГГГГ-ММ-ДД.',
        ]);

        $date = Carbon::parse($validated['date'], $this->slots->timezone())->startOfDay();

        return response()->json([
            'date' => $date->toDateString(),
            'slots' => $this->slots->slotsForDate($date),
        ]);
    }

    /**
     * Доступность дней месяца для виджета календаря.
     */
    public function calendar(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'year' => ['required', 'integer', 'min:2024', 'max:2100'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        return response()->json(
            $this->slots->monthAvailability((int) $validated['year'], (int) $validated['month'])
        );
    }

    /**
     * Создание заявки без перезагрузки страницы.
     */
    public function store(StoreBookingRequest $request): JsonResponse
    {
        $booking = $this->bookings->create($request->validated());
        $tz = $this->slots->timezone();

        return response()->json([
            'message' => 'Запрос принят. Перезвоним в выбранное время.',
            'booking' => [
                'id' => $booking->id,
                'slot' => $booking->slot->timezone($tz)->format('d.m.Y H:i'),
            ],
        ], 201);
    }
}
