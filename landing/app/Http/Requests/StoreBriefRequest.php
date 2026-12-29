<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBriefRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        foreach (['name', 'contact', 'email', 'sites'] as $field) {
            if ($this->filled($field)) {
                $this->merge([$field => trim((string) $this->input($field))]);
            }
        }

        if ($this->email === '') {
            $this->merge(['email' => null]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'contact' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['nullable', 'email', 'max:150'],
        ];

        foreach ($this->questions() as $question) {
            $id = $question['id'];
            $type = $question['type'];

            if ($type === 'contacts') {
                continue;
            }

            if ($type === 'text') {
                $rules[$id] = ['required', 'string', 'min:2', 'max:2000'];

                continue;
            }

            $optionIds = collect($question['options'] ?? [])->pluck('id')->all();
            if (($question['other'] ?? false) === true) {
                $optionIds[] = 'other';
            }

            if ($type === 'multiple') {
                $rules[$id] = ['required', 'array', 'min:1'];
                $rules[$id.'.*'] = [Rule::in($optionIds)];
            } else {
                $rules[$id] = ['required', 'string', Rule::in($optionIds)];
            }

            if (($question['other'] ?? false) === true) {
                $rules[$id.'_other'] = [
                    Rule::requiredIf(function () use ($id, $type): bool {
                        $selected = $this->input($id);

                        return $type === 'multiple'
                            ? in_array('other', (array) $selected, true)
                            : $selected === 'other';
                    }),
                    'nullable',
                    'string',
                    'max:500',
                ];
            }
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Укажите имя.',
            'name.min' => 'Имя слишком короткое.',
            'contact.required' => 'Укажите телефон или Telegram.',
            'contact.min' => 'Контакт слишком короткий.',
            'email.email' => 'Проверьте адрес почты.',
            'sites.required' => 'Укажите сайты или напишите «нет».',
            'sites.min' => 'Укажите сайты или напишите «нет».',
            'goal_other.required' => 'Укажите свой вариант.',
            'action_other.required' => 'Укажите свой вариант.',
            'objection_other.required' => 'Укажите свой вариант.',
            'style_other.required' => 'Укажите свой вариант.',
            'blocks_other.required' => 'Укажите свой вариант.',
            'leads_to_other.required' => 'Укажите свой вариант.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'имя',
            'contact' => 'контакт',
            'email' => 'почта',
            'sites' => 'сайты',
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function questions(): array
    {
        return config('brief.questions', []);
    }
}
