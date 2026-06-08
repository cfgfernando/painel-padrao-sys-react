<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('portal_settings', function (Blueprint $table) {
            $table->unsignedBigInteger('portal_section_id')->nullable()->after('id');
        });

        // Seed initial sections and migrate data
        $sections = [
            'general' => 'Geral & SEO',
            'hero' => 'Sessão Principal',
            'sections' => 'Títulos de Seções',
            'vault' => 'The Vault',
            'history' => 'Nossa História',
            'cta' => 'Chamada Final',
            'footer' => 'Rodapé'
        ];
        
        $order = 1;
        foreach($sections as $slug => $title) {
            $sectionId = DB::table('portal_sections')->insertGetId([
                'slug' => $slug, 
                'title' => $title, 
                'order' => $order++,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            DB::table('portal_settings')->where('group', $slug)->update(['portal_section_id' => $sectionId]);
        }

        Schema::table('portal_settings', function (Blueprint $table) {
            // Optional: you can drop group or keep it for fallback. We will drop it.
            $table->dropColumn('group');
            // Add foreign key constraint
            $table->foreign('portal_section_id')->references('id')->on('portal_sections')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('portal_settings', function (Blueprint $table) {
            $table->string('group')->default('general')->after('type');
        });

        // Migrate back
        $settings = DB::table('portal_settings')
            ->join('portal_sections', 'portal_settings.portal_section_id', '=', 'portal_sections.id')
            ->select('portal_settings.id', 'portal_sections.slug')
            ->get();
            
        foreach($settings as $setting) {
            DB::table('portal_settings')->where('id', $setting->id)->update(['group' => $setting->slug]);
        }

        Schema::table('portal_settings', function (Blueprint $table) {
            $table->dropForeign(['portal_section_id']);
            $table->dropColumn('portal_section_id');
        });
        
        DB::table('portal_sections')->truncate();
    }
};
