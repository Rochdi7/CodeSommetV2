@php($slug = 'llms-txt-generator')
@php($t = fn (string $key) => __("tools/{$slug}.{$key}"))
@extends('frontoffice.layouts.tool')

@section('tool_head')
    <script src="{{ asset_v('js/tools/run-api.js') }}" defer></script>
@endsection

@section('tool_form')
    @include('frontoffice.partials.run-tool-fields', ['slug' => $slug])
@endsection

@section('tool_results')
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @foreach (['listed' => __('tools/llms-txt-generator.x_stat_listed'), 'crawled' => __('tools/llms-txt-generator.x_stat_crawled'), 'excluded' => __('tools/llms-txt-generator.x_stat_excluded'), 'sections' => __('tools/llms-txt-generator.x_stat_sections')] as $key => $label)
            <div class="bg-white rounded-xl border border-gray-200 p-4 text-center"><div id="lt-stat-{{ $key }}" class="text-2xl font-bold text-gray-900">0</div><div class="text-xs text-gray-500">{{ $label }}</div></div>
        @endforeach
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <h2 class="text-lg font-semibold text-gray-900">{{ __('tools/llms-txt-generator.x_your_file') }}</h2>
            <button type="button" id="lt-download"
                class="h-10 px-4 rounded-lg border border-gray-200 bg-white text-sm font-medium text-gray-800 hover:border-[#00AEEF] hover:text-[#00AEEF] transition-colors">{{ __('tools/llms-txt-generator.x_download') }}</button>
        </div>
        <p id="lt-note" class="text-sm text-gray-600 mb-3"></p>
        <label for="lt-output" class="sr-only">{{ __('tools/llms-txt-generator.x_output_label') }}</label>
        <textarea id="lt-output" readonly rows="18" class="tv-textarea tv-textarea--tall tv-mono w-full"></textarea>
        <p class="text-xs text-gray-500 mt-2">{{ __('tools/llms-txt-generator.x_publish_note') }} <span class="tv-mono">/llms.txt</span></p>
    </div>
@endsection
