@extends('layouts.app')

@section('title', 'Lumen Agency')

@section('content')
    @include('partials.index.hero')
    @include('partials.index.servicios')
    @include('partials.index.cta')
@endsection
