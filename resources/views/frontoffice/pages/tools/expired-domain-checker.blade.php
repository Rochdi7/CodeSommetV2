@php($slug = 'expired-domain-checker')
@php($t = fn (string $key) => __("tools/{$slug}.{$key}"))
@extends('frontoffice.layouts.tool')

@section('tool_head')
    <script src="{{ asset_v('js/tools/run-api.js') }}" defer></script>
@endsection

@section('tool_form')
    @include('frontoffice.partials.run-tool-fields', ['slug' => $slug])
@endsection

@section('tool_results')
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        @foreach (['total' => [$t('x_domaines'), 'text-gray-900'], 'available' => [$t('x_disponibles'), 'text-green-700'], 'registered' => [$t('x_enregistres'), 'text-gray-900'], 'unknown' => [$t('x_verifier'), 'text-orange-600'], 'expiring' => [$t('x_expirent_sous_30_j'), 'text-red-600']] as $key => [$label, $color])
            <div class="bg-white rounded-xl border border-gray-200 p-4 text-center"><div id="ed-stat-{{ $key }}" class="text-2xl font-bold {{ $color }}">0</div><div class="text-xs text-gray-500">{{ $label }}</div></div>
        @endforeach
    </div>
    <p id="ed-invalid" class="hidden mb-4 p-3 rounded-lg bg-orange-50 border border-orange-200 text-sm text-orange-800"></p>
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="p-4 border-b border-gray-200"><h2 class="text-lg font-semibold text-gray-900">{{ $t('x_resultats') }}</h2></div>
        <div id="ed-table"></div>
    </div>
    <p class="text-xs text-gray-500 mt-3">{{ $t('x_source_registres_officiels_rdap_via') }}</p>
@endsection
