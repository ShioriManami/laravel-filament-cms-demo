<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\Section;
use App\Models\SectionItem;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

/**
 * CmsSeeder — datos demo para el CMS.
 *
 * Carga un sitio ficticio ("Lumen Agency") con páginas, secciones,
 * navegación y settings para que el panel admin tenga contenido real
 * sobre el cual demostrar el flujo end-to-end.
 */
class CmsSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSiteSettings();
        $this->seedNavigation();
        $this->seedHomePage();
        $this->seedAboutPage();
        $this->seedServicesPage();
        $this->seedContactPage();
    }

    private function seedSiteSettings(): void
    {
        $settings = [
            ['general', 'site_name',    'text',     'Lumen Agency'],
            ['general', 'tagline',      'text',     'Soluciones digitales con propósito'],
            ['general', 'description',  'textarea', 'Agencia ficticia de servicios profesionales — proyecto demo de CMS Laravel + Filament.'],
            ['contact', 'email',        'text',     'hola@example.com'],
            ['contact', 'phone',        'text',     '+52 555 000 0000'],
            ['contact', 'address',      'textarea', 'Av. Demo 123, Ciudad de México'],
            ['social',  'twitter',      'text',     'https://twitter.com/example'],
            ['social',  'linkedin',     'text',     'https://linkedin.com/company/example'],
            ['footer',  'copyright',    'text',     '© ' . date('Y') . ' Lumen Agency. Todos los derechos reservados.'],
        ];

        foreach ($settings as [$group, $key, $type, $value]) {
            SiteSetting::updateOrCreate(
                ['group' => $group, 'key' => $key],
                ['value' => $value, 'type' => $type]
            );
        }
    }

    private function seedNavigation(): void
    {
        $items = [
            ['label' => 'Inicio',    'url' => '/',          'sort_order' => 1],
            ['label' => 'Nosotros',  'url' => '/nosotros',  'sort_order' => 2],
            ['label' => 'Servicios', 'url' => '/servicios', 'sort_order' => 3],
            ['label' => 'Contacto',  'url' => '/contacto',  'sort_order' => 4],
        ];

        foreach ($items as $item) {
            NavigationItem::updateOrCreate(
                ['url' => $item['url']],
                $item + ['is_active' => true, 'target' => '_self']
            );
        }
    }

    private function seedHomePage(): void
    {
        $page = Page::updateOrCreate(
            ['slug' => 'home'],
            [
                'title'            => 'Inicio',
                'meta_title'       => 'Lumen Agency — Soluciones digitales',
                'meta_description' => 'Agencia demo construida con Laravel y Filament.',
                'status'           => 'published',
            ]
        );

        $hero = Section::updateOrCreate(
            ['page_id' => $page->id, 'slug' => 'hero'],
            [
                'type'       => 'hero',
                'heading'    => 'Construimos productos digitales que importan',
                'subheading' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
                'sort_order' => 1,
                'status'     => 'published',
            ]
        );

        SectionItem::updateOrCreate(
            ['section_id' => $hero->id, 'sort_order' => 1],
            [
                'content' => [
                    'title'    => 'Soluciones a la medida',
                    'subtitle' => 'Diseño, desarrollo y consultoría bajo un mismo equipo.',
                    'image'    => 'https://placehold.co/1920x800/0284c7/ffffff?text=Hero',
                    'cta_text' => 'Conocenos',
                    'cta_url'  => '/nosotros',
                ],
                'status' => 'published',
            ]
        );

        $services = Section::updateOrCreate(
            ['page_id' => $page->id, 'slug' => 'servicios'],
            [
                'type'       => 'service-cards',
                'heading'    => 'Lo que hacemos',
                'sort_order' => 2,
                'status'     => 'published',
            ]
        );

        $cards = [
            ['Diseño Web',    'Sitios y aplicaciones modernas, responsivas y accesibles.', 'https://placehold.co/600x400?text=Web'],
            ['Desarrollo',    'APIs robustas, integraciones y arquitectura cloud.',         'https://placehold.co/600x400?text=Dev'],
            ['Consultoría',   'Acompañamiento técnico y estrategia digital.',               'https://placehold.co/600x400?text=Consulting'],
            ['Mantenimiento', 'Soporte continuo y monitoreo proactivo.',                    'https://placehold.co/600x400?text=Support'],
        ];

        foreach ($cards as $i => [$title, $desc, $image]) {
            SectionItem::updateOrCreate(
                ['section_id' => $services->id, 'sort_order' => $i + 1],
                [
                    'content' => ['title' => $title, 'subtitle' => $desc, 'image' => $image],
                    'status'  => 'published',
                ]
            );
        }
    }

    private function seedAboutPage(): void
    {
        $page = Page::updateOrCreate(
            ['slug' => 'nosotros'],
            [
                'title'      => 'Nosotros',
                'meta_title' => 'Sobre Lumen Agency',
                'status'     => 'published',
            ]
        );

        Section::updateOrCreate(
            ['page_id' => $page->id, 'slug' => 'mision'],
            [
                'type'       => 'text-block',
                'heading'    => 'Nuestra misión',
                'subheading' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
                'sort_order' => 1,
                'status'     => 'published',
            ]
        );

        Section::updateOrCreate(
            ['page_id' => $page->id, 'slug' => 'vision'],
            [
                'type'       => 'text-block',
                'heading'    => 'Nuestra visión',
                'subheading' => 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
                'sort_order' => 2,
                'status'     => 'published',
            ]
        );
    }

    private function seedServicesPage(): void
    {
        Page::updateOrCreate(
            ['slug' => 'servicios'],
            [
                'title'      => 'Servicios',
                'meta_title' => 'Servicios de Lumen Agency',
                'status'     => 'published',
            ]
        );
    }

    private function seedContactPage(): void
    {
        Page::updateOrCreate(
            ['slug' => 'contacto'],
            [
                'title'      => 'Contacto',
                'meta_title' => 'Contactanos — Lumen Agency',
                'status'     => 'published',
            ]
        );
    }
}
