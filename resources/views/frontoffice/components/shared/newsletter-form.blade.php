<div class="newsletter-form-wrapper" id="newsletter-wrap-{{ $id ?? 'default' }}">
    <div id="newsletter-success-{{ $id ?? 'default' }}" class="hidden text-center py-4">
        <div class="text-green-600 font-semibold text-sm">{{ __('shared.x_nl_thanks') }}</div>
        <p class="text-xs text-gray-500 mt-1">{{ __('shared.x_nl_next_articles') }}</p>
    </div>
    <form id="newsletter-form-{{ $id ?? 'default' }}" class="flex flex-col sm:flex-row gap-3" onsubmit="submitNewsletter(event, '{{ $id ?? 'default' }}')">
        @csrf
        <input type="hidden" name="source" value="{{ $source ?? 'website' }}" />
        <input type="email" name="email" placeholder="{{ $placeholder ?? __('shared.x_nl_placeholder') }}" required
            class="flex-1 px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#00AEEF]/30 focus:border-[#00AEEF] bg-white {{ $inputClass ?? '' }}" />
        <button type="submit" class="px-6 py-3 bg-[#00AEEF] text-white rounded-xl text-sm font-semibold hover:bg-[#0099d4] transition-colors whitespace-nowrap {{ $btnClass ?? '' }}">
            {{ $btnText ?? __('shared.x_nl_subscribe') }}
        </button>
    </form>
</div>
<script>
function submitNewsletter(e, formId) {
    e.preventDefault();
    const form = document.getElementById('newsletter-form-' + formId);
    const success = document.getElementById('newsletter-success-' + formId);
    const btn = form.querySelector('button[type="submit"]');
    const originalBtnText = btn.textContent;
    btn.disabled = true; btn.textContent = '...';
    const data = new FormData(form);
    fetch('{{ route("newsletter.subscribe") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
        body: data
    }).then(r => r.json()).then(res => {
        if (res.success && res.already) {
            toastr.info(@json(__('shared.x_nl_already')), @json(__('shared.x_nl_already_title')));
            btn.disabled = false; btn.textContent = originalBtnText;
        } else if (res.success) {
            form.classList.add('hidden');
            success.classList.remove('hidden');
            toastr.success(@json(__('shared.x_nl_next_articles')), @json(__('shared.x_nl_confirmed')));
        } else {
            toastr.error(res.message || @json(__('shared.x_nl_error')), @json(__('shared.x_error')));
            btn.disabled = false; btn.textContent = originalBtnText;
        }
    }).catch(() => {
        toastr.error(@json(__('shared.x_nl_network')), @json(__('shared.x_error')));
        btn.disabled = false; btn.textContent = originalBtnText;
    });
}
</script>
