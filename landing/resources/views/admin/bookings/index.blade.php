@extends('layouts.admin')

@section('title', 'Заявки')

@section('content')
    <div class="admin-head">
        <h1>Заявки</h1>
        <nav class="filters" aria-label="Фильтр по статусу">
            <a class="{{ $currentStatus === '' ? 'is-active' : '' }}" href="{{ route('admin.bookings.index') }}">Все</a>
            @foreach ($statuses as $status)
                <a
                    class="{{ $currentStatus === $status->value ? 'is-active' : '' }}"
                    href="{{ route('admin.bookings.index', ['status' => $status->value]) }}"
                >
                    {{ $status->label() }}
                </a>
            @endforeach
        </nav>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Слот</th>
                    <th>Имя</th>
                    <th>Телефон</th>
                    <th>Статус</th>
                    <th>Создана</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td data-label="Слот">
                            {{ $booking->slot->timezone(config('booking.timezone'))->format('d.m.Y H:i') }}
                        </td>
                        <td data-label="Имя">{{ $booking->name }}</td>
                        <td data-label="Телефон">
                            <a href="tel:{{ $booking->phone }}">{{ $booking->phone }}</a>
                        </td>
                        <td data-label="Статус">
                            <form
                                method="post"
                                action="{{ route('admin.bookings.update', $booking) }}"
                                class="status-form"
                            >
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" aria-label="Статус заявки {{ $booking->id }}">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status->value }}" @selected($booking->status === $status)>
                                            {{ $status->label() }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td data-label="Создана">{{ $booking->created_at->timezone(config('booking.timezone'))->format('d.m.Y H:i') }}</td>
                        <td>
                            <form
                                method="post"
                                action="{{ route('admin.bookings.destroy', $booking) }}"
                                onsubmit="return confirm('Удалить заявку {{ $booking->name }}?')"
                            >
                                @csrf
                                @method('DELETE')
                                <button class="link-btn danger" type="submit">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">Заявок пока нет.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $bookings->links() }}
    </div>
@endsection
