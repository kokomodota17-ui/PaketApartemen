<?php

namespace App\Http\Controllers;

use App\Http\Requests\SettingRequest;
use App\Models\Setting;

class SettingController extends Controller
{
    private const KEYS = ['nama_apartemen', 'alamat', 'kontak', 'batas_hari'];

    public function edit()
    {
        $setting = [];
        foreach (self::KEYS as $k) {
            $setting[$k] = Setting::get($k, $k === 'batas_hari' ? 3 : '');
        }

        return view('pengaturan.edit', compact('setting'));
    }

    public function update(SettingRequest $request)
    {
        foreach (self::KEYS as $k) {
            Setting::put($k, $request->input($k));
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
