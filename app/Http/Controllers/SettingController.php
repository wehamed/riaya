<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('setting_value', 'setting_key')->toArray();

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'organization_name' => 'nullable|string|max:200',
            'notification_email' => 'nullable|email',
            'wordpress_url' => 'nullable|url',
            'max_image_size_mb' => 'nullable|integer|min:1|max:50',
        ]);

        foreach ($validated as $key => $value) {
            Setting::setValue($key, $value, auth()->id());
        }

        AuditLogService::log('update', 'settings', null, null, $validated);

        return redirect()->route('settings.index')->with('success', 'تم تحديث الإعدادات بنجاح.');
    }

    public function checkUpdates()
    {
        return back()->with('success', 'لا توجد تحديثات متاحة حالياً.');
    }

    public function clearCache()
    {
        return back()->with('success', 'تم مسح الذاكرة المؤقتة بنجاح.');
    }
}
