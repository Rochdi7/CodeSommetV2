<?php

namespace App\Services\ToolReports;

use App\Models\ToolReportRequest;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/**
 * Rapport PDF d'un lead « rapport outil » : même contenu que l'e-mail
 * (résumé mis en cache côté serveur), joint à l'e-mail et téléchargeable
 * via un lien signé (7 jours).
 *
 * Dompdf est appelé directement (pas la façade barryvdh) : le rendu ne
 * dépend pas de la découverte des paquets, que deploy.sh a déjà sautée sur
 * l'hébergement mutualisé (proc_open désactivé).
 */
final class ToolReportPdf
{
    public const LINK_DAYS = 7;

    public static function render(ToolReportRequest $lead): string
    {
        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', false);
        $options->set('isFontSubsettingEnabled', true);
        $options->set('tempDir', sys_get_temp_dir());

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(view('pdf.tool-report', ['lead' => $lead])->render(), 'UTF-8');
        $dompdf->setPaper('A4');
        $dompdf->render();

        return (string) $dompdf->output();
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
