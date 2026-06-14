<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\PortalSection;
use App\Models\PortalSetting;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $section = DB::table('portal_sections')->where('slug', 'history_page')->first();
        if ($section) {
            $sectionId = $section->id;
        } else {
            $sectionId = DB::table('portal_sections')->insertGetId([
                'title' => 'Página de Histórico',
                'slug' => 'history_page',
                'order' => 8,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $settings = [
            ['key' => 'history_page_badge', 'value' => 'NOSSA PEREGRINAÇÃO', 'type' => 'string', 'label' => 'Tagline/Badge do Topo', 'group' => 'history_page'],
            ['key' => 'history_page_title', 'value' => 'Galeria de Legados', 'type' => 'string', 'label' => 'Título da Página', 'group' => 'history_page'],
            ['key' => 'history_page_subtitle', 'value' => 'Cada ganhador, uma história. Cada prêmio, um legado. Registros auditados e verificáveis por todos.', 'type' => 'text', 'label' => 'Subtítulo da Página', 'group' => 'history_page'],
            ['key' => 'history_page_legacy_badge', 'value' => 'NOSSA PEREGRINAÇÃO', 'type' => 'string', 'label' => 'Tagline/Badge do Legado', 'group' => 'history_page'],
            ['key' => 'history_page_legacy_title', 'value' => 'Um Legado de Estilo', 'type' => 'string', 'label' => 'Título do Legado', 'group' => 'history_page'],
            ['key' => 'history_page_legacy_text1', 'value' => 'Fundada sobre os pilares da tradição europeia, a Barbearia Peregrinos nasceu de uma busca incessante pela excelência no ofício da barbearia clássica.', 'type' => 'text', 'label' => 'Legado (Parágrafo 1)', 'group' => 'history_page'],
            ['key' => 'history_page_legacy_text2', 'value' => 'Cada cadeira em nosso espaço conta uma história de precisão. Não apenas cortamos cabelos; preservamos uma herança de cuidado masculino que atravessa gerações.', 'type' => 'text', 'label' => 'Legado (Parágrafo 2)', 'group' => 'history_page'],
            ['key' => 'history_page_legacy_quote', 'value' => 'A elegância é a única beleza que nunca desaparece.', 'type' => 'string', 'label' => 'Citação do Legado', 'group' => 'history_page'],
            ['key' => 'history_page_legacy_image', 'value' => '/images/portal/winner3.jpg', 'type' => 'image', 'label' => 'Imagem de História', 'group' => 'history_page']
        ];

        foreach ($settings as $setting) {
            $setting['portal_section_id'] = $sectionId;
            $setting['created_at'] = now();
            $setting['updated_at'] = now();
            
            // Verifica se a key ja existe para nao dar duplicate entry
            $exists = DB::table('portal_settings')->where('key', $setting['key'])->exists();
            if (!$exists) {
                DB::table('portal_settings')->insert($setting);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $section = DB::table('portal_sections')->where('slug', 'history_page')->first();
        if ($section) {
            DB::table('portal_settings')->where('portal_section_id', $section->id)->delete();
            DB::table('portal_sections')->where('id', $section->id)->delete();
        }
    }
};
