@php($slug = 'timestamp-converter')
@php($t = fn (string $key) => __("tools/{$slug}.{$key}"))
@php($field = 'w-full px-4 rounded-lg bg-white border border-gray-200 text-black placeholder:text-gray-400 focus:border-[#00AEEF] focus:ring-2 focus:ring-[#00AEEF]/20 focus:outline-none')
@extends('frontoffice.layouts.tool')

@section('tool_form')
    <div class="flex flex-wrap items-center justify-between gap-3 p-4 rounded-lg bg-[#00AEEF]/10">
        <div><div class="text-xs text-gray-600">{{ $t('x_now') }}</div><div id="ts-now" class="text-2xl font-bold text-black tv-mono">0</div></div>
        <button id="ts-insert-now" type="button" class="h-10 px-4 rounded-lg border border-gray-200 bg-white text-sm font-medium text-gray-800 hover:border-[#00AEEF] hover:text-[#00AEEF] transition-colors">{{ $t('btn_insert_now') }}</button>
    </div>
    <div class="space-y-2"><label for="ts-input" class="block text-sm font-medium text-black">{{ $t('label_input') }}<span class="text-[#00AEEF] ml-1">*</span></label>
        <textarea id="ts-input" rows="6" required spellcheck="false" placeholder="1764671400&#10;1764671400000&#10;2026-12-02T10:30:00Z&#10;2026-12-02 10:30"
            class="{{ $field }} py-3 resize-y tv-mono text-sm"></textarea>
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div class="space-y-2"><label for="ts-unit" class="block text-sm font-medium text-black">{{ $t('label_unit') }}</label>
            <select id="ts-unit" class="h-12 {{ $field }}">
                <option value="auto" selected>{{ $t('unit_auto') }}</option>
                <option value="s">{{ $t('unit_s') }}</option>
                <option value="ms">{{ $t('unit_ms') }}</option>
                <option value="us">{{ $t('unit_us') }}</option>
                <option value="ns">{{ $t('unit_ns') }}</option>
            </select></div>
        <div class="space-y-2"><label for="ts-zone" class="block text-sm font-medium text-black">{{ $t('label_zone') }}</label>
            <select id="ts-zone" class="h-12 {{ $field }}">
                <option value="local" selected>{{ $t('zone_local') }}</option>
                <option value="UTC">UTC</option>
                <option value="Africa/Casablanca">{{ $t('zone_casablanca') }}</option>
                <option value="Europe/Paris">{{ $t('zone_paris') }}</option>
                <option value="Europe/London">{{ $t('zone_london') }}</option>
                <option value="America/New_York">{{ $t('zone_new_york') }}</option>
                <option value="America/Toronto">{{ $t('zone_toronto') }}</option>
                <option value="America/Los_Angeles">{{ $t('zone_los_angeles') }}</option>
                <option value="Asia/Dubai">{{ $t('zone_dubai') }}</option>
            </select></div>
    </div>
    <button id="tool-action-btn" type="submit"
        class="inline-flex items-center justify-center font-medium transition-all duration-200 cursor-pointer disabled:pointer-events-none disabled:opacity-50 relative overflow-hidden transform-gpu focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus-ring)] focus-visible:ring-offset-2 focus-visible:ring-offset-[var(--bg-primary)] bg-gradient-to-r from-[var(--color-primary-orange)] to-[var(--color-orange-hover)] text-white shadow-[0_8px_20px_rgba(0,174,239,0.3),0_4px_10px_rgba(0,174,239,0.2)] hover:-translate-y-0.5 hover:shadow-[0_12px_30px_rgba(0,174,239,0.4),0_6px_15px_rgba(0,174,239,0.3)] active:translate-y-0 active:shadow-[0_4px_15px_rgba(0,174,239,0.3)] h-11 px-6 text-base rounded-full w-full">{{ $t('btn_submit') }}</button>
@endsection

@section('tool_results')
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="p-4 border-b border-gray-200"><h2 class="text-lg font-semibold text-gray-900">{{ $t('x_table_title') }}</h2>
            <p class="text-xs text-gray-500 mt-1">{{ $t('x_table_note') }}</p></div>
        <div id="ts-table"></div>
    </div>
@endsection
