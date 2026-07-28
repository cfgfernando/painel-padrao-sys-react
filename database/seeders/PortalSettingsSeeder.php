<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PortalSetting;
use App\Models\PortalSection;

class PortalSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Garantir que as seções básicas existam com 'title'
        $sections = [
            ['title' => 'Geral & Identidade', 'slug' => 'general', 'order' => 1],
            ['title' => 'Cabeçalho & Hero', 'slug' => 'hero', 'order' => 2],
            ['title' => 'Recursos & Vantagens', 'slug' => 'features', 'order' => 3],
            ['title' => 'Sobre Nós / História', 'slug' => 'about', 'order' => 4],
            ['title' => 'Formulário de Contato / CTA', 'slug' => 'cta', 'order' => 5],
            ['title' => 'Rodapé & Links', 'slug' => 'footer', 'order' => 6],
        ];

        foreach ($sections as $sec) {
            PortalSection::updateOrCreate(
                ['slug' => $sec['slug']],
                ['title' => $sec['title'], 'order' => $sec['order']]
            );
        }

        $generalSec = PortalSection::where('slug', 'general')->first()?->id;
        $heroSec    = PortalSection::where('slug', 'hero')->first()?->id;
        $featSec    = PortalSection::where('slug', 'features')->first()?->id;
        $aboutSec   = PortalSection::where('slug', 'about')->first()?->id;
        $ctaSec     = PortalSection::where('slug', 'cta')->first()?->id;
        $footerSec  = PortalSection::where('slug', 'footer')->first()?->id;

        $settings = [
            // General / Multi-Theme Configuration
            ['key' => 'landing_page_theme', 'value' => 'corporate', 'type' => 'string', 'portal_section_id' => $generalSec, 'label' => 'Tema Ativo da Landing Page'],
            ['key' => 'portal_logo', 'value' => '/images/portal/logo.png', 'type' => 'image', 'portal_section_id' => $generalSec, 'label' => 'Logo do Portal'],
            ['key' => 'portal_title', 'value' => 'Empresa Core', 'type' => 'string', 'portal_section_id' => $generalSec, 'label' => 'Nome/Título do Projeto'],
            ['key' => 'portal_primary_color', 'value' => '#f59e0b', 'type' => 'color', 'portal_section_id' => $generalSec, 'label' => 'Cor de Destaque do Portal'],

            // Hero Section
            ['key' => 'hero_badge', 'value' => 'PLATAFORMA COMPLETA E INTELIGENTE', 'type' => 'string', 'portal_section_id' => $heroSec, 'label' => 'Badge do Hero'],
            ['key' => 'hero_title', 'value' => 'Transforme a gestão do seu negócio com eficiência', 'type' => 'string', 'portal_section_id' => $heroSec, 'label' => 'Título do Hero'],
            ['key' => 'hero_subtitle', 'value' => 'Uma solução moderna, escalável e segura projetada para alavancar seus resultados e simplificar seus processos diários.', 'type' => 'text', 'portal_section_id' => $heroSec, 'label' => 'Subtítulo do Hero'],
            ['key' => 'hero_cta_text', 'value' => 'Fale Conosco', 'type' => 'string', 'portal_section_id' => $heroSec, 'label' => 'Texto do Botão Hero'],
            ['key' => 'hero_cta_link', 'value' => '#contato', 'type' => 'string', 'portal_section_id' => $heroSec, 'label' => 'Link do Botão Hero'],

            // Features / Recursos
            ['key' => 'feature1_title', 'value' => 'Gestão Inteligente', 'type' => 'string', 'portal_section_id' => $featSec, 'label' => 'Recurso 1 - Título'],
            ['key' => 'feature1_desc', 'value' => 'Controle total de operações, relatórios e permissões em uma única plataforma.', 'type' => 'text', 'portal_section_id' => $featSec, 'label' => 'Recurso 1 - Descrição'],
            ['key' => 'feature2_title', 'value' => 'Interface Moderna & Responsiva', 'type' => 'string', 'portal_section_id' => $featSec, 'label' => 'Recurso 2 - Título'],
            ['key' => 'feature2_desc', 'value' => 'Experiência fluida otimizada para desktops, tablets e dispositivos móveis.', 'type' => 'text', 'portal_section_id' => $featSec, 'label' => 'Recurso 2 - Descrição'],
            ['key' => 'feature3_title', 'value' => 'Segurança & Auditoria', 'type' => 'string', 'portal_section_id' => $featSec, 'label' => 'Recurso 3 - Título'],
            ['key' => 'feature3_desc', 'value' => 'Trilha de auditoria completa e controle rigoroso de acessos por perfil.', 'type' => 'text', 'portal_section_id' => $featSec, 'label' => 'Recurso 3 - Descrição'],

            // About / História
            ['key' => 'about_title', 'value' => 'Inovação e Excelência em cada detalhe', 'type' => 'string', 'portal_section_id' => $aboutSec, 'label' => 'Título da Seção Sobre'],
            ['key' => 'about_text', 'value' => 'Nossa missão é fornecer ferramentas robustas e intuitivas que impulsionem a produtividade e garantam resultados excepcionais para nossos parceiros e clientes.', 'type' => 'text', 'portal_section_id' => $aboutSec, 'label' => 'Texto da Seção Sobre'],

            // Contact / CTA
            ['key' => 'contact_title', 'value' => 'Entre em Contato Conosco', 'type' => 'string', 'portal_section_id' => $ctaSec, 'label' => 'Título do Formulário de Contato'],
            ['key' => 'contact_subtitle', 'value' => 'Preencha o formulário abaixo e nossa equipe retornará o seu contato o mais rápido possível.', 'type' => 'text', 'portal_section_id' => $ctaSec, 'label' => 'Subtítulo do Formulário de Contato'],

            // Footer
            ['key' => 'footer_about', 'value' => 'Solução administrativa genérica e robusta desenvolvida para escalabilidade e alta performance.', 'type' => 'text', 'portal_section_id' => $footerSec, 'label' => 'Texto do Rodapé'],
            ['key' => 'footer_address', 'value' => 'Av. Paulista, 1000 — São Paulo, SP', 'type' => 'string', 'portal_section_id' => $footerSec, 'label' => 'Endereço Comercial'],
            ['key' => 'footer_email', 'value' => 'contato@suaempresa.com.br', 'type' => 'string', 'portal_section_id' => $footerSec, 'label' => 'E-mail de Contato'],
            ['key' => 'footer_phone', 'value' => '(11) 99999-8888', 'type' => 'string', 'portal_section_id' => $footerSec, 'label' => 'Telefone / WhatsApp'],
            ['key' => 'url_instagram', 'value' => '#', 'type' => 'url', 'portal_section_id' => $footerSec, 'label' => 'Link Instagram'],
            ['key' => 'url_facebook', 'value' => '#', 'type' => 'url', 'portal_section_id' => $footerSec, 'label' => 'Link Facebook'],
            ['key' => 'url_linkedin', 'value' => '#', 'type' => 'url', 'portal_section_id' => $footerSec, 'label' => 'Link LinkedIn'],
        ];

        foreach ($settings as $setting) {
            PortalSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
