<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\PortalSetting;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\View as ViewFacade;

class PortalController extends Controller
{
    public function __construct()
    {
        try {
            $portalSettings = PortalSetting::all()->pluck('value', 'key');
            $systemSettings = SystemSetting::all()->pluck('value', 'key');
            
            ViewFacade::share('portalSettings', $portalSettings);
            ViewFacade::share('systemSettings', $systemSettings);
            ViewFacade::share('portalMenus', \App\Models\PortalMenu::active()->ordered()->get()->groupBy('position'));
        } catch (\Exception $e) {
            ViewFacade::share('portalSettings', collect());
            ViewFacade::share('systemSettings', collect());
            ViewFacade::share('portalMenus', collect());
        }
    }

    /**
     * Renderiza a Landing Page principal com base no tema ativo.
     */
    public function index(): View
    {
        $theme = SystemSetting::get('landing_page_theme', PortalSetting::get('landing_page_theme', 'corporate'));
        
        $validThemes = ['corporate', 'saas', 'institutional', 'minimal'];
        if (!in_array($theme, $validThemes)) {
            $theme = 'corporate';
        }

        $viewName = "portal.themes.{$theme}.index";

        if (!view()->exists($viewName)) {
            $viewName = 'portal.themes.corporate.index';
        }

        return view($viewName, [
            'activeTheme' => $theme,
        ]);
    }

    /**
     * Processa a captura de formulário de contato / lead.
     */
    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:191',
            'email'   => 'required|email|max:191',
            'phone'   => 'nullable|string|max:30',
            'subject' => 'nullable|string|max:191',
            'message' => 'required|string|max:2000',
        ]);

        Lead::create([
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'] ?? null,
            'subject'    => $validated['subject'] ?? 'Mensagem do Portal',
            'message'    => $validated['message'],
            'status'     => 'new',
            'ip_address' => $request->ip(),
        ]);

        if ($request->expectsJson() || $request->header('HX-Request')) {
            return response()->json([
                'success' => true,
                'message' => 'Obrigado! Sua mensagem foi enviada com sucesso.',
            ]);
        }

        return redirect()->back()->with('success', 'Obrigado! Sua mensagem foi enviada com sucesso. Entraremos em contato em breve.');
    }
}
