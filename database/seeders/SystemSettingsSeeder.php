<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'system_name',
                'value' => 'Painel Administrativo Core',
                'type' => 'string',
                'description' => 'Nome principal do sistema',
            ],
            [
                'key' => 'system_acronym',
                'value' => 'CORE',
                'type' => 'string',
                'description' => 'Sigla do sistema (usada no menu mobile)',
            ],
            [
                'key' => 'landing_page_theme',
                'value' => 'corporate',
                'type' => 'string',
                'description' => 'Tema ativo da Landing Page / Portal (corporate, saas, institutional, minimal)',
            ],
            [
                'key' => 'primary_color',
                'value' => '#1c2434',
                'type' => 'color',
                'description' => 'Cor primária (fundo da barra lateral)',
            ],
            [
                'key' => 'accent_color',
                'value' => '#1351b4',
                'type' => 'color',
                'description' => 'Cor de destaque (botões, azul institucional)',
            ],
            [
                'key' => 'logo_url',
                'value' => '',
                'type' => 'image',
                'description' => 'URL para o logotipo na barra superior/lateral',
            ],
            [
                'key' => 'site_favicon',
                'value' => '',
                'type' => 'image',
                'description' => 'Favicon do Site (Ícone da Aba do Navegador)',
            ]
        ];

        foreach ($settings as $setting) {
            SystemSetting::set($setting['key'], $setting['value'], $setting['type'], $setting['description']);
        }
    }
}
