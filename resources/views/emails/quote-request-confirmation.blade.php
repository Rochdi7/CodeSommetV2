<x-mail-layout :subject="__('Nous avons bien reçu votre demande de devis')" :eyebrow="__('Demande de devis')" :heading="__('Merci, :name !', ['name' => e($quoteRequest->name)])" :subheading="__('Votre demande de devis a bien été reçue. Notre équipe l\'étudie et revient vers vous sous 24 à 48h ouvrées.')">

    <div style="background:#f8fafc; border-radius:10px; border:1px solid #eef2f7; padding:18px 20px; margin-bottom:22px;">
        <p style="margin:0 0 10px; font-size:12px; font-weight:600; color:#94a3b8; text-transform:uppercase; letter-spacing:0.04em;">{{ __('Récapitulatif de votre demande') }}</p>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
            <x-mail-field-row :label="__('Type de projet')" :value="$quoteRequest->project_type" />
            <x-mail-field-row label="Budget" :value="$quoteRequest->budget" />
            <x-mail-field-row :label="__('Délai souhaité')" :value="$quoteRequest->timeline" />
        </table>
    </div>

    <p style="margin:0 0 16px; font-size:14px; color:#334155; line-height:1.7;">
        {!! __("En attendant, n'hésitez pas à consulter quelques-unes de nos réalisations ou à nous répondre directement à cet e-mail si vous souhaitez ajouter des informations.") !!}
    </p>

    <div style="margin-top:24px;">
        <a href="{{ app()->getLocale() === 'en' ? url(lurl('/our-work', 'en')) : url('/our-work') }}" style="display:inline-block; background:#00AEEF; color:#ffffff; font-size:14px; font-weight:600; text-decoration:none; padding:12px 24px; border-radius:8px;">{{ __('Voir nos réalisations') }}</a>
    </div>

    <p style="margin:24px 0 0; font-size:13px; color:#94a3b8; line-height:1.6;">
        {{ __('À très bientôt,') }}<br>
        {!! __("L'équipe CodeSommet") !!}
    </p>

</x-mail-layout>
