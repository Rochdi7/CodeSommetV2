@php
    // Rapport PDF (dompdf, CSS 2.1 uniquement). Même source que emails/tool-report.
    $r = $lead->report ?? [];
    $items = $r['items'] ?? [];
    $fixes = $r['fixes'] ?? [];
    $score = $r['score'] ?? null;
    $host = parse_url((string) ($r['url'] ?? ''), PHP_URL_HOST) ?: ($r['url'] ?? '');
    $work = array_values(array_filter($items, fn ($i) => ($i['status'] ?? '') === 'work'));
    $good = array_values(array_filter($items, fn ($i) => ($i['status'] ?? '') === 'good'));
    $info = array_values(array_filter($items, fn ($i) => ($i['status'] ?? '') === 'info'));
    $tone = $score === null ? '#64748b' : ($score >= 80 ? '#16a34a' : ($score >= 50 ? '#d97706' : '#dc2626'));
    $waUrl = 'https://api.whatsapp.com/send?phone=212632582096&text=' . rawurlencode(__('Bonjour CodeSommet ! J\'ai reçu le rapport :tool pour :host. Pouvez-vous m\'aider à corriger les points relevés ?', ['tool' => $r['tool'] ?? '', 'host' => $host]));
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="utf-8">
<title>{{ __('Votre rapport :tool', ['tool' => $r['tool'] ?? '']) }}</title>
<style>
    @page { margin: 28px 34px; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #0f172a; line-height: 1.5; }
    .brand { font-size: 15px; font-weight: bold; color: #0a0a0a; }
    .brand span { color: #00AEEF; }
    .muted { color: #64748b; }
    h1 { font-size: 20px; margin: 14px 0 2px; }
    h2 { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; margin: 20px 0 8px; }
    .score { width: 100%; border: 1px solid #e2e8f0; background: #f8fafc; border-radius: 8px; margin-top: 14px; }
    .score td { padding: 12px 14px; vertical-align: middle; }
    .ring { width: 62px; height: 62px; background: {{ $tone }}; color: #fff; text-align: center; vertical-align: middle; font-size: 24px; font-weight: bold; border-radius: 8px; }
    .card { border: 1px solid #f9c9aa; background: #fffaf6; border-radius: 6px; padding: 8px 10px; margin: 0 0 7px; page-break-inside: avoid; }
    .card b { font-size: 12px; }
    .lab { color: #c2410c; font-weight: bold; font-size: 10px; }
    table.list { width: 100%; border-collapse: collapse; }
    table.list td { padding: 5px 0; border-bottom: 1px solid #f1f5f9; vertical-align: top; }
    ol { padding-left: 16px; margin: 0; }
    ol li { margin: 0 0 6px; page-break-inside: avoid; }
    .cta { margin-top: 22px; background: #0d0d0d; color: #fff; border-radius: 10px; padding: 16px 18px; text-align: center; page-break-inside: avoid; }
    .cta a.wa { display: inline-block; background: #25A36A; color: #fff; text-decoration: none; font-weight: bold; padding: 9px 18px; border-radius: 20px; }
    .foot { margin-top: 16px; font-size: 9px; color: #94a3b8; }
</style>
</head>
<body>
    <div class="brand">Code<span>Sommet</span></div>
    <div class="muted">{{ $r['tool'] ?? __('Outil CodeSommet') }} · codesommet.com</div>

    <h1>{{ __('Votre rapport') }}{{ $host ? ' — ' . $host : '' }}</h1>
    <div class="muted">{{ __('Analyse du :date', ['date' => $lead->created_at->translatedFormat(__('d F Y à H:i'))]) }}</div>

    @if($score !== null)
    <table class="score"><tr>
        <td style="width:62px;padding-right:0"><table style="border-collapse:collapse"><tr><td class="ring">{{ $score }}</td></tr></table></td>
        <td>
            <div style="font-size:14px;font-weight:bold">{{ __('Score : :score / 100', ['score' => $score]) }}</div>
            @if(!empty($r['headline']))<div>{{ $r['headline'] }}</div>@endif
            @if(count($items))<div><b>{{ __(':count bon(s) point(s)', ['count' => count($good)]) }}</b> {{ __('et') }} <b style="color:#c2410c">{{ __(':count à corriger', ['count' => count($work)]) }}</b>.</div>@endif
        </td>
    </tr></table>
    @endif

    @if(count($work))
    <h2 style="color:#c2410c">{{ __('À corriger') }}</h2>
    @foreach($work as $item)
        <div class="card"><b>{{ $item['title'] }}</b>@if(!empty($item['label'])) <span class="lab">· {{ $item['label'] }}</span>@endif
            @if(!empty($item['detail']))<div class="muted" style="color:#475569">{{ $item['detail'] }}</div>@endif
        </div>
    @endforeach
    @endif

    @if(count($fixes))
    <h2 style="color:#0071bc">{{ __('Comment corriger') }}</h2>
    <ol>
        @foreach($fixes as $fix)
            <li><b>{{ $fix['title'] }}</b>@if(!empty($fix['detail']))<br>{{ $fix['detail'] }}@endif</li>
        @endforeach
    </ol>
    @endif

    @if(count($good))
    <h2 style="color:#15803d">{{ __('Déjà bien') }}</h2>
    <table class="list">
        @foreach($good as $item)
            <tr><td>&#10003; {{ $item['title'] }}</td><td style="text-align:right;color:#15803d">{{ $item['label'] ?? '' }}</td></tr>
        @endforeach
    </table>
    @endif

    @if(count($info))
    <h2 style="color:#475569">{{ __('Mesures') }}</h2>
    <table class="list">
        @foreach($info as $item)
            <tr><td>{{ $item['title'] }}</td><td style="text-align:right">{{ $item['label'] ?? '' }}</td></tr>
        @endforeach
    </table>
    @endif

    <div class="cta">
        <div style="font-size:14px;font-weight:bold;margin-bottom:4px">{{ __('Vous voulez qu\'on corrige tout ça ?') }}</div>
        <div style="color:#cbd5e1;margin-bottom:10px">{{ __('Envoyez-nous ce rapport sur WhatsApp : devis gratuit sous 24 h, sans engagement.') }}</div>
        <a class="wa" href="{{ $waUrl }}">{{ __('Corriger avec un expert sur WhatsApp') }}</a>
        <div style="color:#94a3b8;margin-top:8px">WhatsApp : +212 6 32 58 20 96 · codesommet@gmail.com</div>
    </div>

    <div class="foot">{{ __('Rapport généré automatiquement par l\'outil gratuit :tool de CodeSommet à partir de la page analysée.', ['tool' => $r['tool'] ?? $lead->tool_slug]) }}</div>
</body>
</html>
