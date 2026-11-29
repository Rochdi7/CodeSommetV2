<?php

namespace App\Services\ToolReports;

use App\Models\ToolReportRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/**
 * Rapport PDF d'un lead « rapport outil » : même contenu que l'e-mail
 * (résumé mis en cache côté serveur), joint à l'e-mail et téléchargeable
 * via un lien signé (7 jours).
 */
final class ToolReportPdf
{
    public const LINK_DAYS = 7;

    public static function render(ToolReportRequest $lead): string
    {
        return Pdf::loadView('pdf.tool-report', ['lead' => $lead])
            ->setPaper('a4')
            ->setOption(['defaultFont' => 'DejaVu Sans', 'isRemoteEnabled' => false, 'isFontSubsettingEnabled' => true])
            ->output();
    }

    public static function filename(ToolReportRequest $lead): string
    {
        $host = parse_url((string) ($lead->report['url'] ?? $lead->target_url ?? ''), PHP_URL_HOST) ?: 'site';

        return 'rapport-' . Str::slug(preg_replace('/^www\./', '', $host)) . '-codesommet.pdf';
    }

    public static function url(ToolReportRequest $lead): string
    {
        // La langue du visiteur fait partie de la signature : le PDF téléchargé
        // est rendu dans la même langue que l'e-mail.
        return URL::temporarySignedRoute('tools.report-pdf', now()->addDays(self::LINK_DAYS), [
            'lead' => $lead->id,
            'lang' => app()->getLocale(),
        ]);
    }
}
