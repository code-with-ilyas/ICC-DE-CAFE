<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CafeSetting;
use Illuminate\Http\Request;

class CafeSettingController extends Controller
{
    public function index()
    {
        $settings = CafeSetting::allCached();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'cafe_name' => 'required|string|max:120',
            'cafe_tagline' => 'nullable|string|max:255',
            'cafe_phone' => 'required|string|max:50',
            'cafe_address' => 'required|string|max:500',
            'currency_symbol' => 'required|string|max:12',
            'currency_code' => 'required|string|max:10',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'service_charge_rate' => 'required|numeric|min:0|max:100',
            'business_day_cutoff_hour' => 'required|integer|min:0|max:23',
            'low_stock_threshold' => 'required|numeric|min:0|max:100000',
            'receipt_header_note' => 'nullable|string|max:100',
            'receipt_footer_message' => 'nullable|string|max:255',
            'receipt_powered_by' => 'nullable|string|max:120',
            'receipt_powered_contact' => 'nullable|string|max:120',
            'receipt_paper_width' => 'required|in:58mm,80mm',
        ]);

        $validated['online_ordering_enabled'] = $request->has('online_ordering_enabled') ? '1' : '0';

        $old = CafeSetting::allCached();
        CafeSetting::setMany($validated);
        $new = CafeSetting::allCached();

        $changedOld = [];
        $changedNew = [];
        foreach ($validated as $k => $v) {
            if (($old[$k] ?? null) !== ($new[$k] ?? null)) {
                $changedOld[$k] = $old[$k] ?? null;
                $changedNew[$k] = $new[$k] ?? null;
            }
        }

        ActivityLog::record(
            'settings',
            'updated',
            'Updated centralized Cafe, POS & Receipt settings (' . count($changedNew) . ' fields changed)',
            null,
            $changedOld ?: null,
            $changedNew ?: null
        );

        return redirect()->route('admin.settings.index')->with('success', 'Cafe & POS settings saved successfully.');
    }
}
