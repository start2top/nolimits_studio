<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSiteSettingRequest;
use App\Services\SiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteContentController extends Controller
{
    public function edit(string $group, SiteSettings $settings): View
    {
        abort_unless(in_array($group, $settings->groups(), true), 404);

        $schema = $settings->schema($group);

        return view('admin.content.edit', [
            'group' => $group,
            'schema' => $schema,
            'values' => $settings->get($group),
        ]);
    }

    public function update(UpdateSiteSettingRequest $request, string $group, SiteSettings $settings): RedirectResponse
    {
        abort_unless(in_array($group, $settings->groups(), true), 404);

        $settings->put($group, $request->values());

        return back()->with('status', 'Сохранено.');
    }
}
