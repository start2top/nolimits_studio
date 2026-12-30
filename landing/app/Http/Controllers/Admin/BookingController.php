<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Список заявок.
     */
    public function index(): View
    {
        $bookings = Booking::query()
            ->orderByDesc('slot')
            ->paginate(20);

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'statuses' => BookingStatus::cases(),
        ]);
    }

    /**
     * Смена статуса заявки.
     */
    public function update(UpdateBookingRequest $request, Booking $booking): RedirectResponse
    {
        $booking->update([
            'status' => $request->validated('status'),
        ]);

        return back()->with('status', 'Статус заявки обновлён.');
    }

    /**
     * Удаление заявки.
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return back()->with('status', 'Заявка удалена.');
    }
}
