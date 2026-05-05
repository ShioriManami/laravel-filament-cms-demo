@extends('layouts.app')
@section('title', $page->meta_title ?? 'Servicios - Lumen Agency')
@section('content')
    @if(isset($sections['hero']))
        @include('partials.servicios.hero')
    @endif
    @if(isset($sections['grid']))
        @include('partials.servicios.grid')
    @endif
    @if(isset($sections['por-que']))
        @include('partials.servicios.por-que')
    @endif
    @if(isset($sections['cta']))
        @include('partials.servicios.cta')
    @endif
@endsection
