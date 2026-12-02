@php($slug = 'svg-to-png')
@php($t = fn (string $key) => __("tools/{$slug}.{$key}"))
@php($field = 'h-12 w-full px-4 rounded-lg bg-white border border-gray-200 text-black placeholder:text-gray-400 focus:border-[#00AEEF] focus:ring-2 focus:ring-[#00AEEF]/20 focus:outline-none')
@php($check = 'flex items-start gap-3 text-sm text-gray-700 cursor-pointer tv-select-none')
@php($box = 'h-4 w-4 mt-0.5 rounded border-gray-300 accent-[#00AEEF]')
@extends('frontoffice.layouts.tool')

@section('tool_form')
    <div class="space-y-2"><label for="sp-files" class="block text-sm font-medium text-black">{{ $t('label_files') }}</label>
        <input id="sp-files" type="file" multiple accept=".svg,image/svg+xml"
            class="block w-full text-sm text-gray-700 file:mr-4 file:h-11 file:px-5 file:rounded-full file:border-0 file:bg-[#00AEEF] file:text-white file:font-semibold file:cursor-pointer rounded-lg border border-gray-200 p-2" />
    </div>
    <div class="space-y-2"><label for="sp-code" class="block text-sm font-medium text-black">{{ $t('label_code') }}</label>
        <textarea id="sp-code" rows="5" spellcheck="false" placeholder="&lt;svg xmlns=&quot;http://www.w3.org/2000/svg&quot; viewBox=&quot;0 0 24 24&quot;&gt;…&lt;/svg&gt;"
            class="w-full px-4 py-3 rounded-lg bg-white border border-gray-200 text-black placeholder:text-gray-400 focus:border-[#00AEEF] focus:ring-2 focus:ring-[#00AEEF]/20 focus:outline-none resize-y tv-mono text-sm"></textarea>
    </div>
    <div class="grid sm:grid-cols-3 gap-4">
        <div class="space-y-2"><label for="sp-scale" class="block text-sm font-medium text-black">{{ $t('label_scale') }}</label>
            <select id="sp-scale" class="{{ $field }}">
                <option value="1">{{ $t('scale_1') }}</option>
                <option value="2" selected>{{ $t('scale_2') }}</option>
                <option value="4">{{ $t('scale_4') }}</option>
                <option value="8">{{ $t('scale_8') }}</option>
            </select></div>
        <div class="space-y-2"><label for="sp-width" class="block text-sm font-medium text-black">{{ $t('label_width') }}</label>
            <input id="sp-width" type="number" min="1" max="8192" step="1" placeholder="{{ $t('ph_width') }}" class="{{ $field }}" /></div>
        <div class="space-y-2"><label for="sp-format" class="block text-sm font-medium text-black">{{ $t('label_format') }}</label>
            <select id="sp-format" class="{{ $field }}">
                <option value="image/png" selected>PNG</option>
                <option value="image/jpeg">JPG</option>
                <option value="image/webp">WebP</option>
            </select></div>
    </div>
    <div class="grid sm:grid-cols-2 gap-4 items-center">
        <label class="{{ $check }}"><input id="sp-transparent" type="checkbox" checked class="{{ $box }}" /><span>{{ $t('opt_transparent') }}</span></label>
        <div class="flex items-center gap-3"><label for="sp-bg" class="text-sm text-gray-700">{{ $t('label_bg') }}</label>
            <input id="sp-bg" type="color" value="#ffffff" class="h-10 w-16 px-1 rounded-lg bg-white border border-gray-200 cursor-pointer" /></div>
    </div>
    <button id="tool-action-btn" type="submit"
        class="inline-flex items-center justify-center font-medium transition-all duration-200 cursor-pointer disabled:pointer-events-none disabled:opacity-50 relative overflow-hidden transform-gpu focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus-ring)] focus-visible:ring-offset-2 focus-visible:ring-offset-[var(--bg-primary)] bg-gradient-to-r from-[var(--color-primary-orange)] to-[var(--color-orange-hover)] text-white shadow-[0_8px_20px_rgba(0,174,239,0.3),0_4px_10px_rgba(0,174,239,0.2)] hover:-translate-y-0.5 hover:shadow-[0_12px_30px_rgba(0,174,239,0.4),0_6px_15px_rgba(0,174,239,0.3)] active:translate-y-0 active:shadow-[0_4px_15px_rgba(0,174,239,0.3)] h-11 px-6 text-base rounded-full w-full">{{ $t('btn_submit') }}</button>
@endsection

@section('tool_results')
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-6"><div id="sp-preview"></div></div>
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="p-4 border-b border-gray-200"><h2 class="text-lg font-semibold text-gray-900">{{ $t('x_table_title') }}</h2>
            <p class="text-xs text-gray-500 mt-1">{{ $t('x_table_note') }}</p></div>
        <div id="sp-table"></div>
    </div>
@endsection
