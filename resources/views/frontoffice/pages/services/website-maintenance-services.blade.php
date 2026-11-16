@extends('frontoffice.layouts.app')

@php($ns = 'services/website-maintenance-services-agency')

@section('title', __($ns.'.title'))
@section('meta_description', __($ns.'.meta_description'))
@section('meta_keywords', __($ns.'.meta_keywords'))
@section('og_title', __($ns.'.og_title'))
@section('og_description', __($ns.'.og_description'))
@section('twitter_description', __($ns.'.twitter_description'))
{{-- Brouillon EN : retirer cette ligne à la mise en ligne (voir docs/seo/en/04-english-implementation-report.md). --}}
@section('robots', 'noindex, follow')

@section('content')
    @include('frontoffice.partials.en-landing', ['ns' => $ns])
@endsection
