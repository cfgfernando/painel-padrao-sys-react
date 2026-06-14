<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortalSetting;
use App\Models\PortalSection;
use Illuminate\Http\Request;

class PortalContentController extends Controller
{
    public function settings()
    {
        $sections = PortalSection::with('settings')->orderBy('order')->get();
        return view('admin.portal.settings', compact('sections'));
    }

    public function updateSettings(Request $request)
    {
        $data = $request->except(['_token', '_method']);

        foreach ($data as $key => $value) {
            $setting = PortalSetting::where('key', $key)->first();
            
            if ($setting) {
                // Tratamento para uploads de arquivos
                if ($request->hasFile($key) && $setting->type === 'image') {
                    $file = $request->file($key);
                    if ($file->isValid()) {
                        $filename = $key . '_' . time() . '.' . $file->getClientOriginalExtension();
                        
                        // Move diretamente para public/images/portal para simplificar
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
