<?php

namespace App\Http\Requests;

use App\Services\BookingSlotService;
use Carbon\Carbon;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('name')) {
            $this->merge(['name' => trim((string) $this->input('name'))]);
        }

        if ($this->filled('phone')) {
            $this->merge(['phone' => $this->normalizePhone((string) $this->input('phone'))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $slots = app(BookingSlotService::class);

        return [
            'name' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\p{L}\s\-\']+$/u'],
            'phone' => ['required', 'string', 'regex:/^\+7\d{10}$/'],
            'slot' => [
                'required',
                'date',
                function (string $attribute, mixed $value, Closure $fail) use ($slots): void {
                    $slot = Carbon::parse((string) $value, $slots->timezone())->seconds(0);

                    if (! $slots->isValidSlot($slot)) {
                        $fail('Выбранное время недоступно для записи.');

                        return;
                    }

                    if ($slots->isOccupied($slot)) {
                        $fail('Это время уже занято. Выберите другой слот.');
                    }
                },
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Укажите имя.',
            'name.min' => 'Имя слишком короткое.',
            'name.regex' => 'Имя может содержать только буквы, пробел и дефис.',
            'phone.required' => 'Укажите телефон.',
            'phone.regex' => 'Введите телефон в формате +7XXXXXXXXXX.',
            'slot.required' => 'Выберите дату и время.',
            'slot.date' => 'Некорректная дата записи.',
        ];
    }

    /**
     * Приводим российские номера к +7XXXXXXXXXX.
     */
    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (strlen($digits) === 11 && str_starts_with($digits, '8')) {
            $digits = '7'.substr($digits, 1);
        }

        if (strlen($digits) === 10) {
            $digits = '7'.$digits;
        }

        return '+'.$digits;
    }
}
