<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortalSetting;
use App\Models\PortalSection;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class PortalContentController extends Controller
{
    public function settings(Request $request)
    {
        if ($request->wantsJson()) {
            $sections = PortalSection::with('settings')->orderBy('order')->get();
            return response()->json(compact('sections'));
        }

        return view('app');
    }

    public function updateSettings(Request $request)
    {
        $data = $request->except(['_token', '_method']);

        if ($request->has('landing_page_theme')) {
            SystemSetting::set('landing_page_theme', $request->input('landing_page_theme'), 'string', 'Tema ativo da Landing Page / Portal');
        }

        foreach ($data as $key => $value) {
            $setting = PortalSetting::where('key', $key)->first();
            
            if ($setting) {
                // Tratamento para uploads de arquivos
                if ($request->hasFile($key) && $setting->type === 'image') {
                    $file = $request->file($key);
                    if ($file->isValid()) {
                        $filename = $key . '_' . time() . '.' . $file->getClientOriginalExtension();
                        $file->move(public_path('images/portal'), $filename);
                        $value = '/images/portal/' . $filename;
                    } else {
                        $value = $setting->value;
                    }
                } elseif ($setting->type === 'image') {
                    $value = $setting->value;
                }
                
                $setting->update(['value' => $value]);
            }
        }

        return redirect()->route('admin.portal.settings')->with('success', 'Configurações do Portal atualizadas com sucesso.');
    }
}
