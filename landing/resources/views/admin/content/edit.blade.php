@extends('layouts.admin')

@section('title', $schema['title'] ?? 'Настройки')

@section('content')
    <div class="admin-head">
        <h1>{{ $schema['title'] ?? 'Настройки' }}</h1>
    </div>

    <form method="post" action="{{ route('admin.content.update', $group) }}" class="admin-form">
        @csrf
        @method('PUT')

        @foreach ($schema['sections'] ?? [] as $section)
            <fieldset class="admin-fieldset">
                <legend>{{ $section['label'] }}</legend>
                <div class="admin-fields">
                    @foreach ($section['fields'] ?? [] as $key => $field)
                        @php
                            $type = $field['type'] ?? 'text';
                            $current = old('values.'.$key, $values[$key] ?? ($field['default'] ?? ''));
                        @endphp
                        <div class="field {{ $type === 'textarea' ? 'field-wide' : '' }}">
                            @if ($type === 'boolean')
                                <input type="hidden" name="values[{{ $key }}]" value="0">
                                <label class="remember">
                                    <input
                                        type="checkbox"
                                        name="values[{{ $key }}]"
                                        value="1"
                                        @checked(filter_var($current, FILTER_VALIDATE_BOOLEAN))
                                    >
                                    {{ $field['label'] }}
                                </label>
                            @else
                                <label for="field-{{ $group }}-{{ Str::slug($key, '-') }}">{{ $field['label'] }}</label>
                                @if ($type === 'textarea')
                                    <textarea
                                        id="field-{{ $group }}-{{ Str::slug($key, '-') }}"
                                        name="values[{{ $key }}]"
                                        rows="3"
                                    >{{ $current }}</textarea>
                                @else
                                    <input
                                        id="field-{{ $group }}-{{ Str::slug($key, '-') }}"
                                        name="values[{{ $key }}]"
                                        type="{{ $type === 'email' ? 'email' : 'text' }}"
                                        value="{{ $current }}"
                                    >
                                @endif
                            @endif
                            @if (! empty($field['hint']))
                                <p class="admin-hint">{{ $field['hint'] }}</p>
                            @endif
                            @error('values.'.$key)
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </fieldset>
        @endforeach

        <button class="btn btn-accent" type="submit">{{ $schema['save'] ?? 'Сохранить' }}</button>
    </form>
@endsection
