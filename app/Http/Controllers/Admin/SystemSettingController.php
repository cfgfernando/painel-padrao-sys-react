<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    public function index()
    {
        $settings = SystemSetting::all()->keyBy('key');
        return view('admin.settings.index', compact('settings'));
    }

    public function store(Request $request)
    {
        $data = $request->except('_token');

        foreach ($data as $key => $value) {
            $setting = SystemSetting::where('key', $key)->first();
            if ($setting) {
                // Se for arquivo (tipo imagem/logo)
                if ($request->hasFile($key) && $setting->type === 'image') {
                    $path = $request->file($key)->store('settings', 'public');
                    $value = '/storage/' . $path;
                }
                
                $setting->value = $value;
                $setting->save();
            }
        }

        return redirect()->route('admin.settings.index')->with('success', 'Configurações atualizadas com sucesso.');
    }
}
