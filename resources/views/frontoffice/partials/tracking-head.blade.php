{{-- Vérifications de propriété (Search Console, Bing) — gérées depuis l'admin « Intégrations & tags ». --}}
@php $tracking = \App\Support\TrackingIntegrations::config(); @endphp
@if($tracking['gsc'])
    <meta name="google-site-verification" content="{{ $tracking['gsc'] }}" />
@endif
@if($tracking['bing'])
    <meta name="msvalidate.01" content="{{ $tracking['bing'] }}" />
@endif
{{-- Vérification de propriété Linkavista (place de marché de liens). --}}
<meta name="linkavista" content="238ae40ab67e3d4ec03b9c1d3f856ccbd0991591" />
{{-- Vérification de propriété Linkuma (place de marché de liens). --}}
<meta name="linkuma-site-verification" content="linkuma-verif-2219bcbaf7f8f617fcc9bbc8" />
