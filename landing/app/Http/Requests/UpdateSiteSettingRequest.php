<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $group = (string) $this->route('group');
        $rules = [
            'values' => ['required', 'array'],
        ];

        foreach (config('site.'.$group.'.sections', []) as $section) {
            foreach ($section['fields'] ?? [] as $key => $field) {
                $type = $field['type'] ?? 'text';
                $rules['values.'.$key] = match ($type) {
                    'email' => ['nullable', 'email', 'max:255'],
                    'boolean' => ['nullable', Rule::in(['0', '1', 0, 1, true, false, 'true', 'false'])],
                    'textarea' => ['nullable', 'string', 'max:5000'],
                    default => ['nullable', 'string', 'max:2000'],
                };
            }
        }

        return $rules;
    }

    /**
     * @return array<string, mixed>
     */
    public function values(): array
    {
        $group = (string) $this->route('group');
        $input = $this->input('values', []);
        $clean = [];

        foreach (config('site.'.$group.'.sections', []) as $section) {
            foreach ($section['fields'] ?? [] as $key => $field) {
                $raw = $input[$key] ?? ($field['default'] ?? '');
                if (($field['type'] ?? 'text') === 'boolean') {
                    $clean[$key] = filter_var($raw, FILTER_VALIDATE_BOOLEAN);
                    continue;
                }

                $clean[$key] = is_string($raw) ? $raw : (string) $raw;
            }
        }

        return $clean;
    }
}
