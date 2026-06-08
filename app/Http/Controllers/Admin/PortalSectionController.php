<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortalSection;
use App\Models\PortalSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PortalSectionController extends Controller
{
    public function index()
    {
        $sections = PortalSection::withCount('settings')->orderBy('order')->get();
        return view('admin.portal.sections.index', compact('sections'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $slug = Str::slug($request->title);
        
        // Ensure slug is unique
        $originalSlug = $slug;
        $counter = 1;
        while(PortalSection::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        PortalSection::create([
            'title' => $request->title,
            'slug' => $slug,
            'order' => PortalSection::max('order') + 1,
        ]);

        return redirect()->route('admin.portal.sections.index')->with('success', 'Seção criada com sucesso!');
    }

    public function update(Request $request, PortalSection $section)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $section->update([
            'title' => $request->title,
        ]);

        return redirect()->route('admin.portal.sections.index')->with('success', 'Seção atualizada!');
    }

    public function destroy(PortalSection $section)
    {
        $section->delete();
        return redirect()->route('admin.portal.sections.index')->with('success', 'Seção excluída com sucesso!');
    }

    public function fields(PortalSection $section)
    {
        $section->load('settings');
        return view('admin.portal.sections.fields', compact('section'));
    }

    public function storeField(Request $request, PortalSection $section)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'key' => 'required|string|max:255|unique:portal_settings,key',
            'type' => 'required|in:text,image,url,string',
        ]);

        PortalSetting::create([
            'portal_section_id' => $section->id,
            'label' => $request->label,
            'key' => Str::slug($request->key, '_'),
            'type' => $request->type,
            'value' => null,
        ]);

        return redirect()->route('admin.portal.sections.fields', $section)->with('success', 'Campo adicionado com sucesso!');
    }

    public function destroyField(PortalSetting $setting)
    {
        $sectionId = $setting->portal_section_id;
        $setting->delete();
        return redirect()->route('admin.portal.sections.fields', $sectionId)->with('success', 'Campo excluído!');
    }
}
