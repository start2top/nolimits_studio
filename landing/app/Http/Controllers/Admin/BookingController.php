<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Список заявок с фильтром по статусу.
     */
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $statuses = BookingStatus::cases();

        $bookings = Booking::query()
            ->when(
                $status !== '' && BookingStatus::tryFrom($status),
                fn ($query) => $query->where('status', $status)
            )
            ->orderByDesc('slot')
            ->paginate(20)
            ->withQueryString();

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'statuses' => $statuses,
            'currentStatus' => $status,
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
