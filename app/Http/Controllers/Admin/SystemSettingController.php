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
        if (request()->wantsJson()) {
            return response()->json($settings);
        }
        return view('app');
    }

    public function store(Request $request)
    {
        $data = $request->except('_token');

        foreach ($data as $key => $value) {
            $setting = SystemSetting::where('key', $key)->first();
            if ($setting) {
                // Se for arquivo (tipo imagem/logo)
                if ($request->hasFile($key) && $setting->type === 'image') {
                    $file = $request->file($key);
                    if ($file->isValid() && $file->getPathname()) {
                        $filename = $key . '_' . time() . '.' . $file->getClientOriginalExtension();
                        $file->move(public_path('images/settings'), $filename);
                        $value = '/images/settings/' . $filename;
                    } else {
                        // Se o upload falhar ou estiver vazio, ignora e mantém a imagem atual
                        $value = $setting->value;
                    }
                } elseif ($setting->type === 'image') {
                    // Mantém o valor atual se não houver novo arquivo enviado
                    $value = $setting->value;
                }
                
                $setting->value = $value;
                $setting->save();
            }
        }

        return redirect()->route('admin.settings.index')->with('success', 'Configurações atualizadas com sucesso.');
    }
}
