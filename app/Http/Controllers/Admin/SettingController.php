<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'store_name' => StoreSetting::getValue('store_name', 'Azyvoro'),
            'store_tagline' => StoreSetting::getValue('store_tagline', 'Architectural & Industrial Electrical Supply'),
            'store_email' => StoreSetting::getValue('store_email', 'info@azyvoro.store'),
            'store_phone' => StoreSetting::getValue('store_phone', '+92 300 8459210'),
            'store_whatsapp' => StoreSetting::getValue('store_whatsapp', '+92 300 8459210'),
            'store_address' => StoreSetting::getValue('store_address', 'Lahore, Pakistan'),
            'announcement_bar' => StoreSetting::getValue('announcement_bar', ''),
            'shipping_fee' => StoreSetting::getValue('shipping_fee', '350'),
            'free_shipping_threshold' => StoreSetting::getValue('free_shipping_threshold', '25000'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $keys = [
            'store_name',
            'store_tagline',
            'store_email',
            'store_phone',
            'store_whatsapp',
            'store_address',
            'announcement_bar',
            'shipping_fee',
            'free_shipping_threshold',
        ];

        foreach ($keys as $key) {
            StoreSetting::setValue($key, (string) $request->input($key, ''));
        }

        return back()->with('success', 'Store settings saved.');
    }
}
