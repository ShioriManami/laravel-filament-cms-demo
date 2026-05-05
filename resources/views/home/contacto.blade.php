@extends('layouts.app')
@section('title', $page->meta_title ?? 'Contacto - Lumen Agency')
@section('content')
    @if(isset($sections['formulario']))
        @include('partials.contacto.formulario')
    @endif
    @if(isset($sections['cta']))
        @include('partials.contacto.cta')
    @endif
@endsection
