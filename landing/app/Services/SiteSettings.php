<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Schema;

class SiteSettings
{
    /**
     * @var array<string, array<string, mixed>>
     */
    private array $cache = [];

    /**
     * @return list<string>
     */
    public function groups(): array
    {
        return ['texts', 'contacts', 'seo'];
    }

    /**
     * @return array<string, mixed>
     */
    public function schema(string $group): array
    {
        return config('site.'.$group, []);
    }

    /**
     * Плоские значения группы: ключ поля → значение.
     *
     * @return array<string, mixed>
     */
    public function get(string $group): array
    {
        if (array_key_exists($group, $this->cache)) {
            return $this->cache[$group];
        }

        $defaults = $this->defaults($group);
        $overrides = $this->storedPayload($group);

        return $this->cache[$group] = array_merge($defaults, $overrides);
    }

    public function value(string $key, mixed $default = null): mixed
    {
        $parts = explode('.', $key, 2);
        if (count($parts) !== 2) {
            return $default;
        }

        [$group, $field] = $parts;

        return $this->get($group)[$field] ?? $default;
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public function put(string $group, array $values): void
    {
        $allowed = array_keys($this->defaults($group));
        $payload = Arr::only($values, $allowed);

        SiteSetting::query()->updateOrCreate(
            ['group' => $group],
            ['payload' => $payload],
        );

        unset($this->cache[$group]);
        $this->overlay();
    }

    /**
     * Подмешивает сохранённые контакты и SEO в config().
     */
    public function overlay(): void
    {
        $contacts = $this->storedPayload('contacts');
        foreach (['phone', 'phone_href', 'email', 'telegram', 'telegram_url', 'whatsapp_url', 'max_url', 'hours', 'address'] as $key) {
            if (array_key_exists($key, $contacts)) {
                config(['studio.'.$key => $contacts[$key]]);
            }
        }

        if (array_key_exists('offer_contractor', $contacts) && filled($contacts['offer_contractor'])) {
            config(['offer.contractor' => $contacts['offer_contractor']]);
        }
        if (array_key_exists('offer_inn', $contacts) && filled($contacts['offer_inn'])) {
            config(['offer.inn' => $contacts['offer_inn']]);
        }

        $partners = config('studio.partners', []);
        foreach ($partners as $i => $partner) {
            $urlKey = 'partner_'.($partner['id'] ?? '').'_url';
            if (array_key_exists($urlKey, $contacts)) {
                $partners[$i]['url'] = $contacts[$urlKey];
            }
        }
        config(['studio.partners' => $partners]);

        foreach ($this->storedPayload('seo') as $key => $value) {
            if ($key === 'index') {
                config(['seo.index' => filter_var($value, FILTER_VALIDATE_BOOLEAN)]);
                continue;
            }

            config(['seo.'.$key => $value]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function storedPayload(string $group): array
    {
        if (! Schema::hasTable('site_settings')) {
            return [];
        }

        $payload = SiteSetting::query()->where('group', $group)->value('payload');

        return is_array($payload) ? $payload : [];
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public function metrics(): array
    {
        $texts = $this->get('texts');
        $items = [];

        for ($i = 0; $i < 3; $i++) {
            $items[] = [
                'value' => (string) ($texts["metrics.$i.value"] ?? ''),
                'label' => (string) ($texts["metrics.$i.label"] ?? ''),
            ];
        }

        return $items;
    }

    /**
     * @return list<array{number: string, title: string, description: string}>
     */
    public function services(): array
    {
        $texts = $this->get('texts');
        $items = [];

        for ($i = 0; $i < 6; $i++) {
            $items[] = [
                'number' => sprintf('%02d', $i + 1),
                'title' => (string) ($texts["services.$i.title"] ?? ''),
                'description' => (string) ($texts["services.$i.description"] ?? ''),
            ];
        }

        return $items;
    }

    /**
     * @return list<array{number: string, title: string, text: string}>
     */
    public function steps(): array
    {
        $texts = $this->get('texts');
        $items = [];

        for ($i = 0; $i < 3; $i++) {
            $items[] = [
                'number' => sprintf('%02d', $i + 1),
                'title' => (string) ($texts["process.$i.title"] ?? ''),
                'text' => (string) ($texts["process.$i.text"] ?? ''),
            ];
        }

        return $items;
    }

    /**
     * @return list<array{id: string, label: string, text: string}>
     */
    public function funnel(): array
    {
        $texts = $this->get('texts');
        $ids = ['traffic', 'screen', 'proof', 'form', 'call'];
        $items = [];

        foreach ($ids as $i => $id) {
            $items[] = [
                'id' => $id,
                'label' => (string) ($texts["funnel.$i.label"] ?? ''),
                'text' => (string) ($texts["funnel.$i.text"] ?? ''),
            ];
        }

        return $items;
    }

    /**
     * @return array<string, mixed>
     */
    public function defaults(string $group): array
    {
        $schema = $this->schema($group);
        $defaults = [];

        foreach ($schema['sections'] ?? [] as $section) {
            foreach ($section['fields'] ?? [] as $key => $field) {
                $defaults[$key] = $field['default'] ?? '';
            }
        }

        return $defaults;
    }
}
