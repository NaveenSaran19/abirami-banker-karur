<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = \App\Models\Setting::all()->pluck('value', 'key');
        return view('admin.settings.configuration', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($request->all() as $key => $value) {
            if ($key === '_token') continue;

            if ($request->hasFile($key)) {
                $path = $request->file($key)->store('settings', 'public');
                \App\Models\Setting::updateOrCreate(['key' => $key], ['value' => $path]);
            } else {
                \App\Models\Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            }
        }
        return response()->json(['success' => true]);
    }
}
