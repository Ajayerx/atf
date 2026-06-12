<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit()
    {
        $keys = [
            'company_name','company_address','company_phone','company_email','company_tax_id',
            'currency',
            'vat_rate_percent','max_discount_percent','validity_days',
            'delivery_rate_per_km','delivery_free_km',
        ];
        $values = [];
        foreach ($keys as $k) {
            $values[$k] = Setting::get($k, '');
        }
        return view('admin.settings.edit', compact('values'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'company_name' => ['required','string','max:255'],
            'company_address' => ['nullable','string'],
            'company_phone' => ['nullable','string','max:50'],
            'company_email' => ['nullable','email','max:255'],
            'company_tax_id' => ['nullable','string','max:50'],
            'currency' => ['required','string','max:10'],
            'vat_rate_percent' => ['required','numeric','min:0','max:100'],
            'max_discount_percent' => ['required','numeric','min:0','max:100'],
            'validity_days' => ['required','integer','min:1','max:365'],
            'delivery_rate_per_km' => ['required','numeric','min:0'],
            'delivery_free_km' => ['required','numeric','min:0'],
        ]);

        $groups = [
            'company_name' => 'company','company_address' => 'company','company_phone' => 'company',
            'company_email' => 'company','company_tax_id' => 'company',
            'currency' => 'general',
            'vat_rate_percent' => 'pricing','max_discount_percent' => 'pricing','validity_days' => 'pricing',
            'delivery_rate_per_km' => 'pricing','delivery_free_km' => 'pricing',
        ];
        foreach ($data as $k => $v) {
            Setting::set($k, $v, $groups[$k] ?? 'general');
        }

        return back()->with('success', 'Settings saved.');
    }
}
