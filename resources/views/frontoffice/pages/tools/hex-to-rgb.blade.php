@php($slug = 'hex-to-rgb')
@php($t = fn (string $key) => __("tools/{$slug}.{$key}"))
@php($field = 'w-full px-4 rounded-lg bg-white border border-gray-200 text-black placeholder:text-gray-400 focus:border-[#00AEEF] focus:ring-2 focus:ring-[#00AEEF]/20 focus:outline-none')
@extends('frontoffice.layouts.tool')

@section('tool_form')
    <div class="space-y-2">
        <div class="flex items-center justify-between gap-3"><label for="hr-input" class="block text-sm font-medium text-black">{{ $t('label_input') }}<span class="text-[#00AEEF] ml-1">*</span></label>
            <label class="flex items-center gap-2 text-xs text-gray-600 cursor-pointer">{{ $t('label_picker') }}<input id="hr-picker" type="color" value="#00aeef" class="h-9 w-12 px-1 rounded-lg bg-white border border-gray-200 cursor-pointer" /></label></div>
        <textarea id="hr-input" rows="6" required spellcheck="false" placeholder="#00AEEF&#10;rgb(15, 15, 15)&#10;hsl(197, 100%, 47%)&#10;#FF000080"
            class="{{ $field }} py-3 resize-y tv-mono text-sm"></textarea>
        <p class="text-xs text-gray-500">{{ $t('x_formats') }}</p>
    </div>
    <button id="tool-action-btn" type="submit"
        class="inline-flex items-center justify-center font-medium transition-all duration-200 cursor-pointer disabled:pointer-events-none disabled:opacity-50 relative overflow-hidden transform-gpu focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus-ring)] focus-visible:ring-offset-2 focus-visible:ring-offset-[var(--bg-primary)] bg-gradient-to-r from-[var(--color-primary-orange)] to-[var(--color-orange-hover)] text-white shadow-[0_8px_20px_rgba(0,174,239,0.3),0_4px_10px_rgba(0,174,239,0.2)] hover:-translate-y-0.5 hover:shadow-[0_12px_30px_rgba(0,174,239,0.4),0_6px_15px_rgba(0,174,239,0.3)] active:translate-y-0 active:shadow-[0_4px_15px_rgba(0,174,239,0.3)] h-11 px-6 text-base rounded-full w-full">{{ $t('btn_submit') }}</button>
@endsection

@section('tool_results')
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="p-4 border-b border-gray-200"><h2 class="text-lg font-semibold text-gray-900">{{ $t('x_table_title') }}</h2>
            <p class="text-xs text-gray-500 mt-1">{{ $t('x_table_note') }}</p></div>
        <div id="hr-table"></div>
    </div>
@endsection
