@extends('layouts.app')

@section('title', $page->meta_title ?? $page->title)

@section('content')
    @foreach($sections as $section)
        @php
            $typeMap = [
                'hero_carousel' => 'hero-simple',
                'hero_simple' => 'hero-simple',
                'service_cards' => 'service-cards',
                'service_grid' => 'service-cards',
                'feature_cards' => 'feature-cards',
                'por_que_elegirnos' => 'feature-cards',
                'stat_counters' => 'stat-counters',
                'cta' => 'cta',
                'text_blocks' => 'text-blocks',
                'mision_vision_valores' => 'text-blocks',
                'permits' => 'permits',
                'permit_federal' => 'permits',
                'registros_oficiales' => 'permits',
                'iso_certifications' => 'permits',
                'contact_form' => 'contact-form',
                'contact_info' => 'default',
                'map_points' => 'default',
                'zone_cards' => 'default',
                'client_logos' => 'default',
                'logo_carousel' => 'default',
            ];
            $component = $typeMap[$section->type] ?? 'default';
        @endphp
        @include("components.sections.{$component}", ['section' => $section])
    @endforeach
@endsection
