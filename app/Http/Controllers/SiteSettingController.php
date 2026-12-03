<?php

namespace App\Http\Controllers;

use App\Models\Organ;
use App\Models\User;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    public function index()
    {
        $organSetting = SiteSetting::firstOrCreate(
            ['section' => 'organs'],
            ['selection_type' => 'latest']
        );

        $operatorSetting = SiteSetting::firstOrCreate(
            ['section' => 'operators'],
            ['selection_type' => 'latest']
        );

        $organs = Organ::where('status', 1)
            ->orderBy('name')
            ->get();

        $operators = User::whereHasRole('operator')
            ->orderBy('name')
            ->get();

        return view('dashboard.site-setting.index', compact(
            'organSetting',
            'operatorSetting',
            'organs',
            'operators'
        ));
    }

    public function update(Request $request, $section)
    {
        abort_unless(in_array($section, ['organs', 'operators']), 404);

        $validated = $request->validate([
            'selection_type' => 'required|in:manual,latest,most_booked,random',
            'selected_ids' => 'nullable|array',
            'selected_ids.*' => 'required|integer|distinct',
        ]);

        $selectedIds = $validated['selected_ids'] ?? [];

        if ($section === 'organs' && $validated['selection_type'] === 'manual') {
            $validIds = Organ::where('status', 1)
                ->whereIn('id', $selectedIds)
                ->pluck('id')
                ->toArray();

            if (count($validIds) !== count($selectedIds)) {
                return back()->withErrors([
                    'selected_ids' => 'یکی از سالن‌های انتخاب‌شده معتبر نیست.'
                ])->withInput();
            }
        }

        if ($section === 'operators' && $validated['selection_type'] === 'manual') {
            $validIds = User::whereHasRole('operator')
                ->whereIn('id', $selectedIds)
                ->pluck('id')
                ->toArray();

            if (count($validIds) !== count($selectedIds)) {
                return back()->withErrors([
                    'selected_ids' => 'یکی از آرایشگرهای انتخاب‌شده معتبر نیست.'
                ])->withInput();
            }
        }

        $setting = SiteSetting::firstOrCreate([
            'section' => $section,
        ]);

        $setting->update([
            'selection_type' => $validated['selection_type'],
            'selected_ids' => $validated['selection_type'] === 'manual'
                ? array_values($selectedIds)
                : null,
        ]);

        return back()->with('success', 'تنظیمات با موفقیت ذخیره شد.');
    }
}