<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PortalSetting;
use App\Models\Professional;

class PortalSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General / Header
            ['key' => 'portal_logo', 'value' => '/images/portal/logo.jpg', 'type' => 'image', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'general')->first()?->id, 'label' => 'Logo do Portal'],
            ['key' => 'portal_title', 'value' => 'Peregrinos', 'type' => 'string', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'general')->first()?->id, 'label' => 'Título do Portal'],
            
            // Hero
            ['key' => 'hero_badge', 'value' => 'EST. 2020 — SÃO PAULO', 'type' => 'string', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'hero')->first()?->id, 'label' => 'Tagline/Badge do Hero'],
            ['key' => 'hero_title_line1', 'value' => 'Heritage &', 'type' => 'string', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'hero')->first()?->id, 'label' => 'Título Hero (Linha 1)'],
            ['key' => 'hero_title_line2', 'value' => 'Precise', 'type' => 'string', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'hero')->first()?->id, 'label' => 'Título Hero (Linha 2)'],
            ['key' => 'hero_title_italic', 'value' => 'Care', 'type' => 'string', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'hero')->first()?->id, 'label' => 'Título Hero (Palavra em Itálico)'],
            ['key' => 'hero_subtitle', 'value' => 'Onde a arte do ofício encontra a excelência dos detalhes. O refúgio definitivo do homem moderno.', 'type' => 'text', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'hero')->first()?->id, 'label' => 'Subtítulo Hero'],
            ['key' => 'hero_image', 'value' => '/images/portal/hero.jpg', 'type' => 'image', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'hero')->first()?->id, 'label' => 'Imagem de Fundo Hero'],
            
            // Sections Titles
            ['key' => 'section_services_title', 'value' => 'SIGNATURE SERVICES', 'type' => 'string', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'sections')->first()?->id, 'label' => 'Título da Seção de Serviços'],
            ['key' => 'section_professionals_title', 'value' => 'OS ARTÍFICES', 'type' => 'string', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'sections')->first()?->id, 'label' => 'Título da Seção de Artífices'],
            ['key' => 'section_products_title', 'value' => 'GROOMING & CARE', 'type' => 'string', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'sections')->first()?->id, 'label' => 'Título da Seção de Produtos'],
            
            // Vault / Transparência
            ['key' => 'vault_title', 'value' => 'The Vault', 'type' => 'string', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'vault')->first()?->id, 'label' => 'Título do Vault'],
            ['key' => 'vault_subtitle', 'value' => 'VIRTUE & VERITY', 'type' => 'string', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'vault')->first()?->id, 'label' => 'Subtítulo do Vault'],
            ['key' => 'vault_text', 'value' => 'Sua jornada gravada em registros imutáveis. Transparência absoluta em nossos protocolos de atendimento e sorteios exclusivos para membros.', 'type' => 'text', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'vault')->first()?->id, 'label' => 'Texto do Vault'],
            
            // History / Legacy
            ['key' => 'history_title', 'value' => 'Um Legado de Estilo', 'type' => 'string', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'history')->first()?->id, 'label' => 'Título da História'],
            ['key' => 'history_badge', 'value' => 'NOSSA PEREGRINAÇÃO', 'type' => 'string', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'history')->first()?->id, 'label' => 'Badge da História'],
            ['key' => 'history_text1', 'value' => 'Fundada sobre os pilares da tradição europeia, a Barbearia Peregrinos nasceu de uma busca incessante pela excelência no ofício da barbearia clássica.', 'type' => 'text', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'history')->first()?->id, 'label' => 'História (Parágrafo 1)'],
            ['key' => 'history_text2', 'value' => 'Cada cadeira em nosso espaço conta uma história de precisão. Não apenas cortamos cabelos; preservamos uma herança de cuidado masculino que atravessa gerações, oferecendo um refúgio de calma e sofisticação no coração da cidade.', 'type' => 'text', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'history')->first()?->id, 'label' => 'História (Parágrafo 2)'],
            ['key' => 'history_quote', 'value' => 'A elegância é a única beleza que nunca desaparece.', 'type' => 'string', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'history')->first()?->id, 'label' => 'Citação do Legado'],
            ['key' => 'history_image', 'value' => '/images/portal/winner3.jpg', 'type' => 'image', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'history')->first()?->id, 'label' => 'Imagem de História'],
            
            // CTA
            ['key' => 'cta_title', 'value' => 'Sua próxima jornada começa aqui.', 'type' => 'string', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'cta')->first()?->id, 'label' => 'Título do CTA Final'],
            ['key' => 'cta_subtitle', 'value' => 'Reserve seu horário e descubra por que somos o destino preferido dos cavalheiros que não aceitam nada menos que a perfeição.', 'type' => 'text', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'cta')->first()?->id, 'label' => 'Texto do CTA Final'],
            ['key' => 'cta_button', 'value' => 'RESERVAR AGORA', 'type' => 'string', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'cta')->first()?->id, 'label' => 'Botão do CTA'],
            
            // Footer
            ['key' => 'footer_about', 'value' => 'Elevando o padrão do cuidado masculino com maestria, tradição e um olhar atento ao futuro do estilo.', 'type' => 'text', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'footer')->first()?->id, 'label' => 'Texto Sobre no Rodapé'],
            ['key' => 'footer_address', 'value' => "Av. da Liberdade, 1024<br>São Paulo, SP<br>CEP: 01311-000", 'type' => 'text', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'footer')->first()?->id, 'label' => 'Endereço Completo'],
            ['key' => 'footer_phone', 'value' => '+55 (11) 9999-0000', 'type' => 'string', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'footer')->first()?->id, 'label' => 'Telefone Principal'],
            ['key' => 'url_privacy_policy', 'value' => '#', 'type' => 'url', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'footer')->first()?->id, 'label' => 'URL Política de Privacidade'],
            ['key' => 'url_terms_service', 'value' => '#', 'type' => 'url', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'footer')->first()?->id, 'label' => 'URL Termos de Serviço'],
            ['key' => 'url_instagram', 'value' => '#', 'type' => 'url', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'footer')->first()?->id, 'label' => 'URL Instagram'],
            ['key' => 'url_facebook', 'value' => '#', 'type' => 'url', 'portal_section_id' => \App\Models\PortalSection::where('slug', 'footer')->first()?->id, 'label' => 'URL Facebook'],
        ];

        foreach ($settings as $setting) {
            PortalSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        // Professionals
        $professionals = [
            ['name' => 'Carlos Drummond', 'role' => 'MESTRE BARBEIRO', 'image_path' => '/images/portal/barber1.jpg', 'order' => 1],
            ['name' => 'Henrique Meireles', 'role' => 'BARBEIRO SÊNIOR', 'image_path' => '/images/portal/barber2.jpg', 'order' => 2],
            ['name' => 'Ricardo Pessoa', 'role' => 'BARBEIRO CLÁSSICO', 'image_path' => '/images/portal/barber3.jpg', 'order' => 3],
            ['name' => 'André Vasconcelos', 'role' => 'GROOMING SPECIALIST', 'image_path' => '/images/portal/barber4.jpg', 'order' => 4],
        ];

        foreach ($professionals as $prof) {
            Professional::updateOrCreate(
                ['name' => $prof['name']],
                $prof
            );
        }
    }
}
