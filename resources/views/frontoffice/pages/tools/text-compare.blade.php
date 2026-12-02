@php($slug = 'text-compare')
@php($t = fn (string $key) => __("tools/{$slug}.{$key}"))
@extends('frontoffice.layouts.tool')

@php($field = 'w-full px-4 rounded-lg bg-white border border-gray-200 text-black placeholder:text-gray-400 focus:border-[#00AEEF] focus:ring-2 focus:ring-[#00AEEF]/20 focus:outline-none')
@php($check = 'flex items-start gap-3 text-sm text-gray-700 cursor-pointer tv-select-none')
@php($box = 'h-4 w-4 mt-0.5 rounded border-gray-300 accent-[#00AEEF]')

@section('tool_form')
    <div class="grid sm:grid-cols-2 gap-4">
        <div class="space-y-2"><label for="tc-left" class="block text-sm font-medium text-black">{{ $t('label_left') }}<span class="text-[#00AEEF] ml-1">*</span></label>
            <textarea id="tc-left" rows="12" spellcheck="false" placeholder="{{ $t('ph_left') }}" class="{{ $field }} py-3 resize-y tv-mono text-sm"></textarea></div>
        <div class="space-y-2"><label for="tc-right" class="block text-sm font-medium text-black">{{ $t('label_right') }}<span class="text-[#00AEEF] ml-1">*</span></label>
            <textarea id="tc-right" rows="12" spellcheck="false" placeholder="{{ $t('ph_right') }}" class="{{ $field }} py-3 resize-y tv-mono text-sm"></textarea></div>
    </div>
    <div class="grid sm:grid-cols-2 gap-4 items-end">
        <div class="space-y-2"><label for="tc-mode" class="block text-sm font-medium text-black">{{ $t('label_mode') }}</label>
            <select id="tc-mode" class="h-12 {{ $field }}">
                <option value="line" selected>{{ $t('mode_line') }}</option>
                <option value="word">{{ $t('mode_word') }}</option>
            </select></div>
        <button id="tc-swap" type="button" class="h-12 px-4 rounded-lg border border-gray-200 bg-white text-sm font-medium text-gray-800 hover:border-[#00AEEF] hover:text-[#00AEEF] transition-colors">{{ $t('btn_swap') }}</button>
    </div>
    <div class="grid sm:grid-cols-2 gap-3">
        <label class="{{ $check }}"><input id="tc-case" type="checkbox" class="{{ $box }}" /><span>{{ $t('opt_case') }}</span></label>
        <label class="{{ $check }}"><input id="tc-space" type="checkbox" class="{{ $box }}" /><span>{{ $t('opt_space') }}</span></label>
    </div>
    <button id="tool-action-btn" type="submit"
        class="inline-flex items-center justify-center font-medium transition-all duration-200 cursor-pointer disabled:pointer-events-none disabled:opacity-50 relative overflow-hidden transform-gpu focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus-ring)] focus-visible:ring-offset-2 focus-visible:ring-offset-[var(--bg-primary)] bg-gradient-to-r from-[var(--color-primary-orange)] to-[var(--color-orange-hover)] text-white shadow-[0_8px_20px_rgba(0,174,239,0.3),0_4px_10px_rgba(0,174,239,0.2)] hover:-translate-y-0.5 hover:shadow-[0_12px_30px_rgba(0,174,239,0.4),0_6px_15px_rgba(0,174,239,0.3)] active:translate-y-0 active:shadow-[0_4px_15px_rgba(0,174,239,0.3)] h-11 px-6 text-base rounded-full w-full">{{ $t('btn_submit') }}</button>
@endsection

@section('tool_results')
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
        @foreach (['added' => $t('x_stat_added'), 'removed' => $t('x_stat_removed'), 'same' => $t('x_stat_same'), 'similarity' => $t('x_stat_similarity')] as $key => $label)
            <div class="bg-white rounded-xl border border-gray-200 p-4"><div id="tc-stat-{{ $key }}" class="text-2xl md:text-3xl font-bold text-black">0</div><div class="text-xs md:text-sm text-gray-500 mt-1">{{ $label }}</div></div>
        @endforeach
    </div>
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="p-4 border-b border-gray-200"><h2 class="text-lg font-semibold text-gray-900">{{ $t('x_diff_title') }}</h2>
            <p class="text-xs text-gray-500 mt-1">{{ $t('x_diff_legend') }}</p></div>
        <div id="tc-note" class="hidden m-4 p-3 rounded-lg bg-orange-50 border border-orange-200 text-sm text-orange-800"></div>
        <div id="tc-diff"></div>
    </div>
@endsection
