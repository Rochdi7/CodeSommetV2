<?php

namespace App\Services\Audit;

use App\Services\Analysis\SiteAnalysis;
use App\Services\ScoringEngine;

/**
 * Contrôles de l'audit complet, classés par rubrique. Chaque contrôle est
 * dérivé d'un fait mesuré (SiteAnalysis + SiteAudit) ; les estimations sont
 * nommées comme telles. Chaque problème porte une consigne de correction
 * (`fix`) et, quand c'est utile, la liste des éléments concernés.
 */
final class AuditChecks
{
    public const SECTIONS = [
        'onpage' => 'SEO on-page',
        'content' => 'Contenu & mots-clés',
        'technical' => 'Technique & indexation',
        'links' => 'Liens',
        'images' => 'Images',
        'performance' => 'Vitesse & performance',
        'console' => 'Erreurs console & JavaScript',
        'security' => 'Sécurité',
        'social' => 'Partage sur les réseaux',
        'accessibility' => 'Accessibilité & mobile',
        'tracking' => 'Mesure d\'audience & conformité',
    ];

    /**
     * @param  array<string, mixed>  $f  SiteAudit::run()
     */
    public static function apply(ScoringEngine $e, SiteAnalysis $a, array $f): void
    {
        self::onpage($e, $a, $f);
        self::content($e, $a, $f);
        self::technical($e, $a, $f);
        self::links($e, $a, $f);
        self::images($e, $a, $f);
        self::performance($e, $a, $f);
        self::console($e, $a, $f);
        self::security($e, $a, $f);
        self::social($e, $a, $f);
        self::accessibility($e, $a, $f);
        self::tracking($e, $a, $f);
        $e->section(null);
    }

    // ─── SEO on-page ─────────────────────────────────────────────────────

    private static function onpage(ScoringEngine $e, SiteAnalysis $a, array $f): void
    {
        $e->section('onpage');
        $inv = $f['inventory'];
        $serp = $f['serp'];

        if (($a->meta['title'] ?? '') !== '') {
            if ($serp['titleTruncated']) {
                $e->warn('Largeur du titre', "Titre de {$serp['titlePx']} px : Google le coupe au-delà de ~{$serp['titleMaxPx']} px (« {$serp['titleDisplay']} »)", 1, 3)
                    ->explain('Raccourcissez le titre à ~55 caractères en gardant le mot-clé principal au début et la marque à la fin.');
            } else {
                $e->pass('Largeur du titre', "Titre affiché en entier dans Google ({$serp['titlePx']} px sur {$serp['titleMaxPx']})", 3, 3);
            }
        }

        if ($inv['titleCount'] > 1) {
            $e->fail('Balises title multiples', "{$inv['titleCount']} balises <title> : Google n'en retient qu'une, au hasard", 3)
                ->explain('Gardez une seule balise <title> dans le <head> (souvent un doublon thème + extension SEO).');
        } else {
            $e->pass('Balises title multiples', 'Une seule balise <title>', 3, 3);
        }

        if ($inv['descriptionCount'] > 1) {
            $e->fail('Méta descriptions multiples', "{$inv['descriptionCount']} méta descriptions : Google peut ignorer la vôtre", 2)
                ->explain('Supprimez les doublons de <meta name="description"> (thème et extension SEO qui en génèrent chacun une).');
        } elseif (($a->meta['description'] ?? '') !== '') {
            if ($serp['descriptionTruncated']) {
                $e->warn('Largeur de la description', "Description de {$serp['descriptionPx']} px : coupée par Google au-delà de ~{$serp['descriptionMaxPx']} px", 1, 2)
                    ->explain('Visez 140-155 caractères, avec un bénéfice clair et un appel à l\'action.');
            } else {
                $e->pass('Largeur de la description', 'Description affichée en entier dans Google', 2, 2);
            }
        }

        $h1 = $inv['h1Texts'][0] ?? '';
        if ($h1 !== '') {
            $len = mb_strlen($h1, 'UTF-8');
            if ($len > 70) {
                $e->warn('Longueur du H1', "H1 de {$len} caractères : trop long pour être un titre clair", 1, 2)
                    ->explain('Un H1 efficace tient en 20 à 70 caractères et reprend l\'expression principale de la page.');
            } elseif ($len < 10) {
                $e->warn('Longueur du H1', "H1 très court ({$len} caractères) : « {$h1} »", 1, 2)
                    ->explain('Rendez le H1 descriptif : il doit dire à Google et au visiteur de quoi parle la page.');
            } else {
                $e->pass('Longueur du H1', "H1 : « " . mb_substr($h1, 0, 90) . ' »', 2, 2);
            }
        }

        $h2 = (int) ($a->content['headingStats']['h2'] ?? 0);
        if ($h2 === 0) {
            $e->warn('Sous-titres H2', 'Aucun sous-titre H2 : le contenu n\'est pas structuré en sections', 0, 3)
                ->explain('Découpez le contenu en sections avec des H2 qui reprennent les questions de vos clients et vos mots-clés secondaires.');
        } else {
            $e->pass('Sous-titres H2', "{$h2} sous-titre(s) H2", 3, 3);
        }

        $headingTexts = array_map(fn ($h) => mb_strtolower(trim((string) $h['text']), 'UTF-8'), $a->headings);
        $dupes = array_filter(array_count_values(array_filter($headingTexts)), fn ($c) => $c > 1);
        if ($inv['emptyHeadings'] > 0) {
            $e->warn('Titres vides', "{$inv['emptyHeadings']} balise(s) de titre vide(s)", 0, 2)
                ->explain('Supprimez les balises h1-h6 vides ou utilisées pour la mise en forme : employez du CSS à la place.');
        } elseif ($dupes !== []) {
            $e->warn('Titres en double', count($dupes) . ' titre(s) répété(s) sur la page', 1, 2)
                ->explain('Chaque titre doit annoncer une section différente.', array_map(fn ($t) => (string) $t, array_keys($dupes)));
        } else {
            $e->pass('Titres vides', 'Aucun titre vide ni répété', 2, 2);
        }

        $path = (string) parse_url($a->url, PHP_URL_PATH);
        $query = (string) parse_url($a->url, PHP_URL_QUERY);
        $urlProblems = [];
        if (mb_strlen($a->url) > 100) {
            $urlProblems[] = 'adresse longue (' . mb_strlen($a->url) . ' caractères)';
        }
        if (preg_match('/[A-Z]/', $path)) {
            $urlProblems[] = 'majuscules';
        }
        if (str_contains($path, '_')) {
            $urlProblems[] = 'tirets bas (_)';
        }
        if ($query !== '' && substr_count($query, '&') >= 2) {
            $urlProblems[] = 'nombreux paramètres';
        }
        if (preg_match('/(sessionid|sid=|phpsessid|jsessionid)/i', $query)) {
            $urlProblems[] = 'identifiant de session';
        }
        if ($urlProblems === []) {
            $e->pass('URL lisible', 'Adresse courte et propre', 3, 3);
        } else {
            $e->warn('URL lisible', 'Adresse à améliorer : ' . implode(', ', $urlProblems), 1, 3)
                ->explain('Utilisez des adresses courtes, en minuscules, avec des tirets : /services/creation-site-web.');
        }

        if ($inv['favicon'] || (int) ($f['extras']['favicon']['status'] ?? 0) === 200) {
            $e->pass('Favicon', 'Icône de site présente (onglets, favoris, résultats Google mobile)', 2, 2);
        } else {
            $e->fail('Favicon', 'Aucune icône de site : Google affiche une icône générique à côté de votre résultat', 2)
                ->explain('Ajoutez <link rel="icon" href="/favicon.svg"> (et une version 48×48 px minimum, exigée par Google).');
        }

        if ($inv['doctypeHtml5']) {
            $e->pass('Doctype', 'Doctype HTML5 déclaré', 1, 1);
        } else {
            $e->warn('Doctype', 'Pas de <!DOCTYPE html> : le navigateur passe en mode de compatibilité (quirks)', 0, 1)
                ->explain('Ajoutez <!DOCTYPE html> tout en haut du document.');
        }

        if (($a->meta['charset'] ?? '') !== '' || str_contains(strtolower((string) ($a->http['contentType'] ?? '')), 'charset')) {
            $e->pass('Encodage', 'Encodage des caractères déclaré (' . (($a->meta['charset'] ?? '') ?: 'en-tête HTTP') . ')', 1, 1);
        } else {
            $e->warn('Encodage', 'Encodage non déclaré : risque d\'accents mal affichés', 0, 1)
                ->explain('Ajoutez <meta charset="utf-8"> en premier dans le <head>.');
        }

        if (($a->meta['keywords'] ?? '') !== '') {
            $e->warn('Balise meta keywords', 'Balise meta keywords présente : ignorée par Google depuis 2009 et révèle vos mots-clés aux concurrents', 0, 0)
                ->explain('Supprimez <meta name="keywords"> : elle n\'apporte rien.');
        }
    }

    // ─── Contenu & mots-clés ─────────────────────────────────────────────

    private static function content(ScoringEngine $e, SiteAnalysis $a, array $f): void
    {
        $e->section('content');
        $k = $f['keywords'];
        $words = (int) ($a->content['wordCount'] ?? 0);

        if ($words >= 300) {
            $e->pass('Volume de texte', "{$words} mots : assez de contenu pour se positionner", 5, 5);
        } elseif ($words >= 150) {
            $e->warn('Volume de texte', "{$words} mots seulement : contenu jugé mince par Google", 2, 5)
                ->explain('Visez au moins 300 mots utiles (600+ pour une page de service) : questions fréquentes, process, tarifs, preuves.');
        } else {
            $e->fail('Volume de texte', "{$words} mots : la page a trop peu de texte pour être bien classée", 5)
                ->explain('Rédigez un vrai contenu (300 mots minimum) qui répond aux questions de vos clients.');
        }

        $primary = $k['primary'] ?? null;
        if ($primary !== null && $words >= 50) {
            $zones = ['titre' => $primary['inTitle'], 'H1' => $primary['inH1'], 'description' => $primary['inDescription']];
            $missing = array_keys(array_filter($zones, fn ($v) => ! $v));
            if ($missing === []) {
                $e->pass('Cohérence des mots-clés', "Expression principale « {$primary['term']} » présente dans le titre, le H1 et la description", 5, 5);
            } else {
                $e->warn('Cohérence des mots-clés', "Expression la plus fréquente « {$primary['term']} » absente : " . implode(', ', $missing), count($missing) === 3 ? 0 : 2, 5)
                    ->explain('Choisissez le mot-clé visé par la page et placez-le dans le titre, le H1, la description et le premier paragraphe.');
            }
        }

        if ($words >= 200 && ($k['maxDensity'] ?? 0) > 4 && isset($k['words'][0])) {
            $e->warn('Sur-optimisation', "« {$k['words'][0]['term']} » représente {$k['maxDensity']} % des mots : risque de bourrage de mots-clés", 0, 2)
                ->explain('Variez le vocabulaire (synonymes, expressions proches) : au-delà de 3-4 %, le texte paraît artificiel.');
        } elseif ($words >= 200) {
            $e->pass('Sur-optimisation', 'Densité naturelle des mots-clés', 2, 2);
        }

        if (($k['sentences'] ?? 0) >= 5) {
            $avg = $k['avgSentenceWords'];
            if ($avg <= 20) {
                $e->pass('Lisibilité', "Phrases de {$avg} mots en moyenne : facile à lire", 2, 2);
            } else {
                $e->warn('Lisibilité', "Phrases de {$avg} mots en moyenne ({$k['longSentences']} de plus de 25 mots) : lecture difficile sur mobile", 1, 2)
                    ->explain('Coupez les phrases longues : une idée par phrase, 15-20 mots en moyenne.');
            }
        }

        $ratio = (float) ($a->content['textToHtmlRatio'] ?? 0);
        if ($ratio >= 10) {
            $e->pass('Ratio texte / code', "{$ratio} % de texte visible", 2, 2);
        } else {
            $e->warn('Ratio texte / code', "{$ratio} % de texte visible : le code pèse beaucoup plus que le contenu", 1, 2)
                ->explain('Allégez le code (CSS/JS inline, constructeur de pages) ou enrichissez le texte.');
        }

        if ($k['loremIpsum'] ?? false) {
            $e->fail('Texte provisoire', 'Du faux texte « Lorem ipsum » est en ligne', 3)
                ->explain('Remplacez tout le texte provisoire par votre vrai contenu : il décrédibilise le site.');
        }

        $year = $k['copyrightYear'] ?? null;
        $current = (int) date('Y');
        if (is_int($year)) {
            if ($year < $current - 1) {
                $e->warn('Site à jour', "Mention « © {$year} » en pied de page : le site paraît abandonné", 0, 1)
                    ->explain('Affichez l\'année en cours (générée automatiquement) et mettez à jour le contenu récent.');
            } else {
                $e->pass('Site à jour', "Pied de page à jour (© {$year})", 1, 1);
            }
        }
    }

    // ─── Technique & indexation ──────────────────────────────────────────

    private static function technical(ScoringEngine $e, SiteAnalysis $a, array $f): void
    {
        $e->section('technical');
        $x = $f['extras'];

        $xRobots = strtolower((string) ($a->http['xRobotsTag'] ?? ''));
        if (str_contains($xRobots, 'noindex')) {
            $e->fail('En-tête X-Robots-Tag', 'Le serveur envoie « X-Robots-Tag: noindex » : la page est exclue de Google', 10)
                ->explain('Retirez noindex de l\'en-tête X-Robots-Tag dans la configuration du serveur.');
        }

        $self = $x['self'] ?? null;
        if ($self !== null && in_array((int) $self['status'], [301, 302, 303, 307, 308], true)) {
            $e->warn('Redirection de l\'adresse', "L'adresse analysée redirige ({$self['status']}) vers " . ($self['location'] ?? '?') . ' : chaque redirection ajoute un aller-retour', 1, 2)
                ->explain('Faites pointer vos liens, campagnes et sitemap directement vers l\'adresse finale.');
        }

        $http = $x['http'] ?? null;
        if ($http !== null) {
            $st = (int) $http['status'];
            $loc = strtolower((string) ($http['location'] ?? ''));
            if (in_array($st, [301, 308], true) && str_starts_with($loc, 'https://')) {
                $e->pass('Redirection HTTP → HTTPS', 'La version http:// redirige définitivement vers https://', 4, 4);
            } elseif (in_array($st, [302, 303, 307], true) && str_starts_with($loc, 'https://')) {
                $e->warn('Redirection HTTP → HTTPS', "La version http:// redirige en temporaire ({$st}) : Google ne transfère pas tout le classement", 2, 4)
                    ->explain('Passez la redirection http → https en 301 (permanente).');
            } elseif ($st >= 200 && $st < 300) {
                $e->fail('Redirection HTTP → HTTPS', 'La version http:// s\'affiche sans redirection : site dupliqué et non sécurisé', 4)
                    ->explain('Redirigez tout le trafic http:// vers https:// en 301 (serveur, .htaccess ou CDN).');
            }
        }

        $www = $x['www'] ?? null;
        if ($www !== null && ($www['error'] ?? null) === null && (int) $www['status'] > 0) {
            $st = (int) $www['status'];
            if (in_array($st, [301, 308], true)) {
                $e->pass('Version www / sans www', 'L\'autre variante (www / sans www) redirige vers la principale', 2, 2);
            } elseif ($st >= 200 && $st < 300) {
                $e->warn('Version www / sans www', 'Les deux variantes (avec et sans www) répondent : contenu dupliqué aux yeux de Google', 0, 2)
                    ->explain('Choisissez une version et redirigez l\'autre en 301.', [$www['url']]);
            } elseif (in_array($st, [302, 303, 307], true)) {
                $e->warn('Version www / sans www', "L'autre variante redirige en temporaire ({$st})", 1, 2)
                    ->explain('Utilisez une redirection 301 entre www et sans www.');
            }
        }

        $nf = $x['notFound'] ?? null;
        if ($nf !== null && (int) $nf['status'] > 0) {
            $st = (int) $nf['status'];
            if (in_array($st, [404, 410], true)) {
                $e->pass('Page 404', 'Une adresse inexistante renvoie bien une erreur 404', 3, 3);
            } elseif ($st >= 200 && $st < 300) {
                $e->fail('Page 404', 'Une adresse inexistante renvoie « 200 OK » (soft 404) : Google indexe des pages vides', 3)
                    ->explain('Configurez le serveur pour renvoyer un vrai statut 404 sur les pages introuvables, avec une page d\'aide.', [$nf['url']]);
            } elseif ($st >= 300 && $st < 400) {
                $e->warn('Page 404', "Les adresses inexistantes redirigent ({$st}) au lieu de renvoyer 404", 1, 3)
                    ->explain('Ne redirigez pas les erreurs vers l\'accueil : renvoyez un statut 404 avec une page utile.');
            }
        }

        $canon = $x['canonical'] ?? null;
        if ($canon !== null && (int) $canon['status'] > 0) {
            $st = (int) $canon['status'];
            if ($st >= 400) {
                $e->fail('Cible de la canonique', "L'URL canonique déclarée renvoie une erreur {$st}", 4)
                    ->explain('Faites pointer la balise canonical vers une page qui existe (souvent la page elle-même).', [$canon['url']]);
            } elseif ($st >= 300) {
                $e->warn('Cible de la canonique', "L'URL canonique redirige ({$st}) : signal contradictoire", 1, 3)
                    ->explain('La canonique doit viser l\'adresse finale, sans redirection.', [$canon['url']]);
            } else {
                $e->warn('Cible de la canonique', 'La canonique désigne une autre adresse : cette page ne sera pas classée elle-même', 0, 0)
                    ->explain('Normal pour une page dupliquée ; sinon, mettez l\'adresse de la page elle-même.', [$canon['url']]);
            }
        }

        $robots = $a->crawlability['robots'] ?? [];
        if ($robots['exists'] ?? false) {
            if ($robots['declaresSitemap'] ?? false) {
                $e->pass('Sitemap dans robots.txt', 'robots.txt indique l\'adresse du sitemap', 1, 1);
            } else {
                $e->warn('Sitemap dans robots.txt', 'robots.txt ne déclare pas le sitemap', 0, 1)
                    ->explain('Ajoutez la ligne « Sitemap: https://votresite/sitemap.xml » dans robots.txt.');
            }
            $content = strtolower((string) ($robots['content'] ?? ''));
            $blockedBots = [];
            foreach (['gptbot' => 'GPTBot (ChatGPT)', 'claudebot' => 'ClaudeBot', 'perplexitybot' => 'PerplexityBot', 'google-extended' => 'Google-Extended (Gemini)', 'ccbot' => 'CCBot'] as $bot => $label) {
                if (preg_match('/user-agent:\s*' . preg_quote($bot, '/') . '\s*\n(?:(?!user-agent).*\n)*?\s*disallow:\s*\/\s*(\n|$)/i', $content . "\n")) {
                    $blockedBots[] = $label;
                }
            }
            if ($blockedBots !== []) {
                $e->warn('Moteurs de recherche IA', 'robots.txt bloque : ' . implode(', ', $blockedBots) . ' — votre site ne sera pas cité par ces IA', 0, 0)
                    ->explain('Si vous voulez être recommandé par ChatGPT, Perplexity ou Gemini, autorisez leurs robots.');
            }
        }

        $sitemap = $a->crawlability['sitemap'] ?? [];
        if (($sitemap['exists'] ?? false) && ! ($sitemap['isIndex'] ?? false)) {
            if ($sitemap['hasLastmod'] ?? false) {
                $e->pass('Dates du sitemap', 'Le sitemap indique la date de mise à jour des pages', 1, 1);
            } else {
                $e->warn('Dates du sitemap', 'Le sitemap n\'indique pas les dates de mise à jour (lastmod)', 0, 1)
                    ->explain('Ajoutez <lastmod> à chaque URL : Google explore plus vite les pages modifiées.');
            }
        }

        $llms = $x['llms'] ?? null;
        if ($llms !== null && (int) $llms['status'] === 200 && ! str_contains(strtolower((string) ($llms['headers']['content-type'] ?? 'text/plain')), 'html')) {
            $e->pass('Fichier llms.txt', 'llms.txt présent : les IA comprennent mieux votre site', 1, 1);
        } else {
            $e->warn('Fichier llms.txt', 'Pas de llms.txt : aucun résumé de votre site à destination des IA (ChatGPT, Perplexity…)', 0, 1)
                ->explain('Publiez /llms.txt : présentation de l\'entreprise, services, pages clés en Markdown.');
        }

        $hreflang = (array) ($a->meta['hreflang'] ?? []);
        if ($hreflang !== []) {
            $codes = array_map(fn ($h) => strtolower((string) ($h['lang'] ?? $h['hreflang'] ?? '')), $hreflang);
            $hrefs = array_map(fn ($h) => rtrim((string) ($h['href'] ?? ''), '/'), $hreflang);
            $problems = [];
            if (! in_array('x-default', $codes, true)) {
                $problems[] = 'pas de x-default';
            }
            if (! in_array(rtrim($a->url, '/'), $hrefs, true)) {
                $problems[] = 'la page ne se référence pas elle-même';
            }
            if ($problems === []) {
                $e->pass('Hreflang', count($hreflang) . ' versions linguistiques correctement déclarées', 2, 2);
            } else {
                $e->warn('Hreflang', 'Hreflang incomplet : ' . implode(', ', $problems), 1, 2)
                    ->explain('Chaque version doit lister toutes les autres, elle-même comprise, plus une entrée x-default.');
            }
        }

        $types = (array) ($a->structuredData['types'] ?? []);
        $hasOrg = array_filter($types, fn ($t) => in_array($t, ['Organization', 'LocalBusiness', 'Corporation', 'ProfessionalService'], true) || str_ends_with((string) $t, 'Business'));
        $isHome = in_array(rtrim((string) parse_url($a->url, PHP_URL_PATH), '/'), ['', '/index.php', '/index.html'], true);
        if ($isHome && $types !== []) {
            if ($hasOrg && in_array('WebSite', $types, true)) {
                $e->pass('Schémas recommandés', 'Organization et WebSite présents sur l\'accueil', 2, 2);
            } else {
                $e->warn('Schémas recommandés', 'Accueil sans ' . implode(' ni ', array_filter([$hasOrg ? null : 'Organization/LocalBusiness', in_array('WebSite', $types, true) ? null : 'WebSite'])), 1, 2)
                    ->explain('Ajoutez en JSON-LD Organization (ou LocalBusiness) et WebSite : nom, logo, réseaux, coordonnées.');
            }
        } elseif (! $isHome && $types !== []) {
            if (in_array('BreadcrumbList', $types, true)) {
                $e->pass('Fil d\'Ariane', 'Schéma BreadcrumbList présent', 1, 1);
            } else {
                $e->warn('Fil d\'Ariane', 'Pas de schéma BreadcrumbList : Google affiche l\'URL brute au lieu du chemin', 0, 1)
                    ->explain('Ajoutez un fil d\'Ariane balisé BreadcrumbList.');
            }
        }

        if ($f['inventory']['metaRefresh'] ?? false) {
            $e->warn('Meta refresh', 'Redirection par <meta http-equiv="refresh"> : mal comprise par Google, pénalisante en accessibilité', 0, 2)
                ->explain('Remplacez-la par une redirection serveur 301.');
        }
    }

    // ─── Liens ───────────────────────────────────────────────────────────

    private static function links(ScoringEngine $e, SiteAnalysis $a, array $f): void
    {
        $e->section('links');
        $L = $f['links'];
        $inv = $f['inventory'];

        $broken = fn (array $l) => in_array((int) ($l['status'] ?? 0), [404, 410], true) || ((int) ($l['status'] ?? 0) >= 500 && (int) ($l['status'] ?? 0) <= 599);
        $brokenInternal = array_values(array_filter($L['internal'], $broken));
        $brokenExternal = array_values(array_filter($L['external'], $broken));
        $redirectsInternal = array_values(array_filter($L['internal'], fn ($l) => in_array((int) ($l['status'] ?? 0), [301, 302, 303, 307, 308], true)));

        $fmt = fn (array $l) => $l['status'] . ' — ' . $l['url'] . ($l['text'] !== '' ? ' (« ' . $l['text'] . ' »)' : '');

        if ($brokenInternal !== []) {
            $e->fail('Liens internes cassés', count($brokenInternal) . ' lien(s) interne(s) mènent à une page introuvable', 5)
                ->explain('Corrigez ou supprimez ces liens, et redirigez en 301 les anciennes adresses.', array_map($fmt, $brokenInternal));
        } elseif ($L['internal'] !== []) {
            $e->pass('Liens internes cassés', 'Aucun lien interne cassé parmi ' . count($L['internal']) . ' vérifiés', 5, 5);
        }

        if ($brokenExternal !== []) {
            $e->warn('Liens externes cassés', count($brokenExternal) . ' lien(s) externe(s) cassé(s)', 1, 3)
                ->explain('Mettez à jour ou retirez les liens vers des pages disparues.', array_map($fmt, $brokenExternal));
        } elseif ($L['external'] !== []) {
            $e->pass('Liens externes cassés', 'Aucun lien externe cassé', 3, 3);
        }

        if ($redirectsInternal !== []) {
            $e->warn('Liens vers des redirections', count($redirectsInternal) . ' lien(s) interne(s) passent par une redirection', 1, 2)
                ->explain('Faites pointer les liens directement vers l\'adresse finale.', array_map(fn ($l) => $l['status'] . ' — ' . $l['url'] . ' → ' . ($l['location'] ?? '?'), $redirectsInternal));
        } elseif ($L['internal'] !== []) {
            $e->pass('Liens vers des redirections', 'Les liens internes pointent directement vers leur destination', 2, 2);
        }

        $count = (int) $L['internalTotal'];
        if ($count >= 3) {
            $e->pass('Maillage interne', "{$count} liens internes", 2, 2);
        } else {
            $e->warn('Maillage interne', "{$count} lien(s) interne(s) seulement : Google découvre mal vos autres pages", 0, 2)
                ->explain('Reliez la page à vos services, contact et articles avec des liens descriptifs.');
        }

        $total = count($a->links);
        if ($total > 300) {
            $e->warn('Nombre de liens', "{$total} liens sur la page : la valeur transmise à chacun est diluée", 0, 1)
                ->explain('Allégez les menus et pieds de page surchargés.');
        }

        $anchors = $inv['anchors'];
        if ($anchors['empty'] > 0) {
            $e->warn('Liens sans texte', "{$anchors['empty']} lien(s) sans texte ni libellé : invisibles pour Google et les lecteurs d'écran", 0, 2)
                ->explain('Ajoutez un texte ou un aria-label (« Facebook », « Accueil ») aux liens-icônes.', $anchors['emptyHrefs']);
        } else {
            $e->pass('Liens sans texte', 'Tous les liens ont un texte ou un libellé', 2, 2);
        }

        if ($anchors['generic'] !== []) {
            $list = [];
            foreach ($anchors['generic'] as $t => $n) {
                $list[] = "« {$t} » ×{$n}";
            }
            $e->warn('Textes de liens génériques', 'Ancres peu descriptives : ' . implode(', ', array_slice($list, 0, 5)), 0, 1)
                ->explain('Remplacez « cliquez ici » par la destination : « voir nos tarifs de création de site ».');
        }

        $nofollowInternal = count(array_filter($a->links, fn ($l) => ($l['internal'] ?? false) && ($l['nofollow'] ?? false)));
        if ($nofollowInternal > 0) {
            $e->warn('Nofollow interne', "{$nofollowInternal} lien(s) interne(s) en nofollow : vous bloquez votre propre maillage", 0, 1)
                ->explain('Retirez rel="nofollow" des liens vers vos propres pages.');
        }

        if (str_starts_with($a->url, 'https://') && $anchors['insecure'] > 0) {
            $e->warn('Liens non sécurisés', "{$anchors['insecure']} lien(s) en http:// au lieu de https://", 0, 1)
                ->explain('Mettez à jour les liens en https://.');
        }
    }

    // ─── Images ──────────────────────────────────────────────────────────

    private static function images(ScoringEngine $e, SiteAnalysis $a, array $f): void
    {
        $e->section('images');
        $imgs = array_values(array_filter($f['resources'], fn ($r) => $r['type'] === 'image'));
        if ($imgs === []) {
            return;
        }

        $noDims = array_values(array_filter($imgs, fn ($r) => ((int) ($r['width'] ?? 0) === 0 || (int) ($r['height'] ?? 0) === 0) && ! str_ends_with(strtolower((string) parse_url($r['url'], PHP_URL_PATH)), '.svg')));
        if ($noDims !== []) {
            $e->warn('Dimensions des images', count($noDims) . '/' . count($imgs) . ' images sans width/height : la page « saute » au chargement (CLS)', count($noDims) <= 2 ? 2 : 0, 3)
                ->explain('Indiquez width et height (ou aspect-ratio en CSS) sur chaque image.', array_map(fn ($r) => $r['url'], $noDims));
        } else {
            $e->pass('Dimensions des images', 'Toutes les images réservent leur place (pas de décalage)', 3, 3);
        }

        // Format servi réellement (Content-Type négocié) des images sondées ;
        // à défaut, l'extension.
        $format = function (array $r): string {
            $ct = strtolower((string) ($r['contentType'] ?? ''));
            if (preg_match('#image/(avif|webp|jpeg|jpg|png|gif|svg)#', $ct, $m)) {
                return $m[1] === 'jpg' ? 'jpeg' : $m[1];
            }
            $ext = strtolower(pathinfo((string) parse_url($r['url'], PHP_URL_PATH), PATHINFO_EXTENSION));

            return $ext === 'jpg' ? 'jpeg' : $ext;
        };
        $probedImgs = array_filter($imgs, fn ($r) => (int) ($r['status'] ?? 0) === 200);
        $raster = array_filter($probedImgs, fn ($r) => in_array($format($r), ['jpeg', 'png', 'gif', 'webp', 'avif'], true));
        $legacy = array_values(array_filter($raster, fn ($r) => in_array($format($r), ['jpeg', 'png', 'gif'], true)));
        if ($raster !== []) {
            if (count($legacy) > count($raster) / 2) {
                $e->warn('Formats d\'image modernes', count($legacy) . '/' . count($raster) . ' images vérifiées servies en JPEG/PNG/GIF : 25-50 % plus lourdes qu\'en WebP/AVIF', 1, 3)
                    ->explain('Convertissez les images en WebP ou AVIF (avec <picture> pour les anciens navigateurs).', array_map(fn ($r) => $r['url'], $legacy));
            } else {
                $e->pass('Formats d\'image modernes', 'Images majoritairement en WebP/AVIF', 3, 3);
            }
        }

        $heavy = $f['caching']['heavyImages'];
        if ($heavy !== []) {
            $e->warn('Poids des images', count($heavy) . ' image(s) de plus de 300 Ko', 0, 3)
                ->explain('Compressez et redimensionnez les images à leur taille d\'affichage (souvent < 150 Ko).', array_map(fn ($r) => self::kb($r['bytes']) . ' — ' . $r['url'], $heavy));
        } elseif (array_filter($imgs, fn ($r) => is_int($r['bytes'] ?? null)) !== []) {
            $e->pass('Poids des images', 'Aucune image de plus de 300 Ko', 3, 3);
        }

        $lazy = count(array_filter($imgs, fn ($r) => $r['lazy'] ?? false));
        if (count($imgs) > 5 && $lazy === 0) {
            $e->warn('Chargement différé', count($imgs) . ' images, aucune en chargement différé : tout est téléchargé d\'emblée', 0, 2)
                ->explain('Ajoutez loading="lazy" aux images situées sous la ligne de flottaison.');
        } elseif (count($imgs) > 5) {
            $e->pass('Chargement différé', "{$lazy} image(s) en chargement différé", 2, 2);
        }

        $lcp = $f['speed']['lcpImage'] ?? null;
        if ($lcp !== null && ($lcp['lazy'] ?? false)) {
            $e->warn('Image principale différée', 'L\'image principale (en haut de page) est en loading="lazy" : elle s\'affiche en retard', 0, 2)
                ->explain('Retirez loading="lazy" de l\'image du haut de page et ajoutez fetchpriority="high".', [$lcp['url']]);
        }

        $badAlt = array_values(array_filter($imgs, fn ($r) => is_string($r['alt'] ?? null) && (mb_strlen($r['alt']) > 125 || preg_match('/^(img|dsc|image|photo|screenshot|capture)[\s_-]?\d+|\.(jpe?g|png|webp|gif)$/i', trim($r['alt'])))));
        if ($badAlt !== []) {
            $e->warn('Qualité des textes alternatifs', count($badAlt) . ' texte(s) alternatif(s) trop long(s) ou en nom de fichier', 0, 1)
                ->explain('Décrivez l\'image en une phrase courte (< 125 caractères), sans « image de ».', array_map(fn ($r) => '« ' . mb_substr((string) $r['alt'], 0, 80) . ' » — ' . $r['url'], $badAlt));
        }
    }

    // ─── Vitesse & performance ───────────────────────────────────────────

    private static function performance(ScoringEngine $e, SiteAnalysis $a, array $f): void
    {
        $e->section('performance');
        $s = $f['speed'];
        $t = $s['timing'] ?? [];

        if (is_int($t['server'] ?? null) || is_int($t['ttfb'] ?? null)) {
            // Temps de calcul du serveur (requête envoyée → premier octet) :
            // la latence réseau entre notre serveur et le leur n'est pas
            // de leur fait et reste affichée à part.
            $server = (int) ($t['server'] ?? $t['ttfb']);
            $ttfb = is_int($t['ttfb'] ?? null) ? ' — premier octet à ' . self::sec($t['ttfb']) . ' depuis notre serveur' : '';
            if ($server <= 400) {
                $e->pass('Temps de réponse serveur', "Le serveur génère la page en {$server} ms{$ttfb}", 5, 5);
            } elseif ($server <= 1000) {
                $e->warn('Temps de réponse serveur', "Le serveur met {$server} ms à générer la page (objectif < 400 ms){$ttfb}", 2, 5)
                    ->explain('Activez un cache de pages, mettez à jour PHP, optimisez la base de données ou changez d\'hébergement.');
            } else {
                $e->fail('Temps de réponse serveur', 'Le serveur met ' . self::sec($server) . " à générer la page : chaque visiteur attend{$ttfb}", 5)
                    ->explain('Cache de pages, hébergement plus performant et CDN sont prioritaires.');
            }
        }

        $c = $f['compression'];
        if ($c['encoding'] === null) {
            // mesure impossible : rien n'est affirmé
        } elseif ($c['htmlBytes'] < 10_000) {
            // Document minuscule : la compression ne changerait rien de mesurable.
        } elseif ($c['compressed']) {
            $e->pass('Compression du HTML', 'Le HTML est compressé (' . $c['encoding'] . ')', 4, 4);
        } else {
            $e->fail('Compression du HTML', 'Le HTML est envoyé sans compression : ' . self::kb($c['htmlBytes']) . ' au lieu de ~' . self::kb($c['gzipBytes']) . ' compressé', 4)
                ->explain('Activez gzip ou Brotli sur le serveur (mod_deflate, nginx gzip on, ou via le CDN).');
        }

        $unc = $f['caching']['uncompressed'];
        if ($unc !== []) {
            $e->warn('Compression CSS / JS', count($unc) . ' fichier(s) CSS/JS servis sans compression', 0, 2)
                ->explain('Activez gzip/Brotli pour text/css et application/javascript.', array_map(fn ($r) => self::kb($r['bytes']) . ' — ' . $r['url'], $unc));
        }

        $poor = $f['caching']['poorCache'];
        $checked = (int) $f['caching']['staticChecked'];
        if ($checked > 0) {
            if ($poor === []) {
                $e->pass('Cache navigateur', "Les {$checked} fichiers statiques sont mis en cache durablement", 3, 3);
            } else {
                $e->warn('Cache navigateur', count($poor) . "/{$checked} fichiers statiques sans cache durable : retéléchargés à chaque visite", count($poor) < $checked / 2 ? 2 : 0, 3)
                    ->explain('Servez CSS, JS, images et polices avec Cache-Control: max-age=31536000, immutable (noms de fichiers versionnés).', $poor);
            }
        }

        $total = (int) $s['totalBytes'];
        $known = $total > 0;
        if ($known) {
            $notMeasured = (int) $s['unknownSizes'] + (int) ($s['unprobed'] ?? 0);
            $label = self::kb($total) . ($notMeasured > 0 ? " (+{$notMeasured} fichier(s) non mesuré(s))" : '');
            if ($total <= 1_500_000) {
                $e->pass('Poids de la page', "Poids mesuré : {$label}", 4, 4);
            } elseif ($total <= 3_000_000) {
                $e->warn('Poids de la page', "Page lourde : {$label} (objectif < 1,5 Mo)", 2, 4)
                    ->explain('Compressez les images, retirez les scripts et polices inutiles.');
            } else {
                $e->fail('Poids de la page', "Page très lourde : {$label} — coûteux en 4G", 4)
                    ->explain('Priorité : images (format, taille), vidéos en arrière-plan, scripts tiers.');
            }
        }

        $req = (int) $s['requests'];
        if ($req <= 50) {
            $e->pass('Nombre de requêtes', "{$req} fichiers chargés", 2, 2);
        } elseif ($req <= 100) {
            $e->warn('Nombre de requêtes', "{$req} fichiers chargés : beaucoup d'allers-retours", 1, 2)
                ->explain('Regroupez les fichiers, supprimez les extensions et scripts inutiles.');
        } else {
            $e->fail('Nombre de requêtes', "{$req} fichiers chargés : la page multiplie les téléchargements", 2)
                ->explain('Supprimez les extensions inutiles et regroupez CSS/JS.');
        }

        $blockingCss = array_values(array_filter($f['resources'], fn ($r) => $r['type'] === 'style' && ($r['blocking'] ?? false)));
        if (count($blockingCss) > 3) {
            $e->warn('CSS bloquant', count($blockingCss) . ' feuilles de style bloquent l\'affichage', 1, 2)
                ->explain('Regroupez les CSS, intégrez le CSS critique dans la page et chargez le reste en différé.', array_map(fn ($r) => $r['url'], $blockingCss));
        } else {
            $e->pass('CSS bloquant', count($blockingCss) . ' feuille(s) de style bloquante(s)', 2, 2);
        }

        $js = (int) $s['jsBytes'];
        if ($js > 0) {
            if ($js <= 300_000) {
                $e->pass('Poids du JavaScript', self::kb($js) . ' de JavaScript', 4, 4);
            } elseif ($js <= 700_000) {
                $e->warn('Poids du JavaScript', self::kb($js) . ' de JavaScript : le téléphone met du temps à l\'exécuter', 2, 4)
                    ->explain('Retirez les bibliothèques inutiles, chargez les scripts tiers après interaction.');
            } else {
                $e->fail('Poids du JavaScript', self::kb($js) . ' de JavaScript : page lente à devenir interactive', 4)
                    ->explain('Audit des scripts : extensions, pixels, chats, sliders… chacun coûte du temps de calcul.');
            }
        }

        $dom = (int) ($f['inventory']['domElements'] ?? 0);
        if ($dom > 3000) {
            $e->fail('Taille du DOM', "{$dom} éléments HTML : affichage et interactions ralentis", 2)
                ->explain('Simplifiez la structure (constructeurs de pages très imbriqués, menus géants).');
        } elseif ($dom > 1500) {
            $e->warn('Taille du DOM', "{$dom} éléments HTML (recommandé < 1 500)", 1, 2)
                ->explain('Allégez la structure HTML.');
        } elseif ($dom > 0) {
            $e->pass('Taille du DOM', "{$dom} éléments HTML", 2, 2);
        }

        $lcp = (int) $s['lcpMs'];
        if ($lcp <= 2500) {
            $e->pass('Affichage principal (estimé)', 'Contenu principal estimé à ' . self::sec($lcp) . ' sur mobile 4G', 5, 5);
        } elseif ($lcp <= 4000) {
            $e->warn('Affichage principal (estimé)', 'Contenu principal estimé à ' . self::sec($lcp) . ' sur mobile 4G (objectif 2,5 s)', 2, 5)
                ->explain('Allégez l\'image du haut de page, réduisez CSS/JS bloquants et accélérez le serveur.');
        } else {
            $e->fail('Affichage principal (estimé)', 'Contenu principal estimé à ' . self::sec($lcp) . ' sur mobile 4G : beaucoup de visiteurs partent avant', 5)
                ->explain('Priorité vitesse : serveur, image principale, scripts bloquants.');
        }

        if ($s['fontDelay']) {
            $e->warn('Affichage des polices', 'Polices web sans font-display: swap : le texte reste invisible pendant leur chargement', 0, 1)
                ->explain('Ajoutez font-display: swap (ou &display=swap pour Google Fonts).');
        }

        $third = (int) $s['thirdPartyCount'];
        if ($third > 10) {
            $e->warn('Services tiers', "{$third} domaines tiers contactés : chacun ajoute connexion et calcul", 0, 1)
                ->explain('Gardez les services tiers indispensables, chargez les autres après consentement ou interaction.', array_map(fn ($h, $n) => "{$h} ({$n})", array_keys($s['thirdPartyDomains']), $s['thirdPartyDomains']));
        }

        $preconnect = array_flip($f['inventory']['preconnects'] ?? []);
        $criticalThird = array_unique(array_map(fn ($r) => $r['host'], array_filter($f['resources'], fn ($r) => ($r['blocking'] ?? false) && ! ($r['firstParty'] ?? true))));
        $missing = array_values(array_filter($criticalThird, fn ($h) => ! isset($preconnect[$h])));
        if ($missing !== []) {
            $e->warn('Préconnexion', 'Domaines tiers critiques sans preconnect : ' . implode(', ', array_slice($missing, 0, 4)), 0, 1)
                ->explain('Ajoutez <link rel="preconnect" href="https://domaine" crossorigin> pour ces domaines.');
        }
    }

    // ─── Console & JavaScript ────────────────────────────────────────────

    private static function console(ScoringEngine $e, SiteAnalysis $a, array $f): void
    {
        $e->section('console');
        $items = $f['console'];
        $errors = array_values(array_filter($items, fn ($i) => $i['level'] === 'error'));
        $warnings = array_values(array_filter($items, fn ($i) => $i['level'] === 'warning'));
        $line = fn ($i) => $i['message'];

        if ($errors !== []) {
            $e->fail('Erreurs console', count($errors) . ' erreur(s) affichée(s) dans la console du navigateur à chaque visite', 5)
                ->explain('Corrigez les fichiers manquants, le contenu mixte et la politique CSP : chaque erreur casse potentiellement une fonctionnalité.', array_map($line, $errors));
        } else {
            $e->pass('Erreurs console', 'Aucune erreur console détectée', 5, 5);
        }

        if ($warnings !== []) {
            $e->warn('Avertissements console', count($warnings) . ' avertissement(s) console', 1, 2)
                ->explain('Traitez ces avertissements avant qu\'ils ne deviennent des erreurs (dépréciations Chrome).', array_map($line, $warnings));
        } else {
            $e->pass('Avertissements console', 'Aucun avertissement console détecté', 2, 2);
        }

        $vuln = $f['tech']['vulnerable'] ?? [];
        if ($vuln !== []) {
            $e->fail('Bibliothèques vulnérables', count($vuln) . ' bibliothèque(s) JavaScript avec failles de sécurité connues', 4)
                ->explain('Mettez à jour ces bibliothèques (ou retirez-les si elles ne servent plus).', $vuln);
        } else {
            $e->pass('Bibliothèques vulnérables', 'Aucune bibliothèque JavaScript vulnérable détectée', 4, 4);
        }

        $inline = $f['inventory']['inline'];
        if ($inline['documentWrite']) {
            $e->warn('document.write()', 'Un script utilise document.write() : bloque l\'affichage', 0, 1)
                ->explain('Remplacez document.write par une insertion DOM ou un script async.');
        }

        if ($inline['scriptBytes'] > 100_000) {
            $e->warn('JavaScript inline', self::kb($inline['scriptBytes']) . ' de JavaScript inline : retéléchargé à chaque page, jamais mis en cache', 0, 1)
                ->explain('Déplacez ce code dans des fichiers .js mis en cache.');
        }
    }

    // ─── Sécurité ────────────────────────────────────────────────────────

    private static function security(ScoringEngine $e, SiteAnalysis $a, array $f): void
    {
        $e->section('security');
        $sec = (array) ($a->http['security'] ?? []);
        $headers = (array) ($a->http['headers'] ?? []);
        $https = str_starts_with($a->url, 'https://');

        $cert = $f['certificate'];
        if ($https && is_array($cert)) {
            $d = (int) $cert['daysLeft'];
            if ($d < 0) {
                $e->fail('Certificat SSL', "Certificat expiré depuis le {$cert['validTo']} : les navigateurs bloquent le site", 5)
                    ->explain('Renouvelez immédiatement le certificat (Let\'s Encrypt gratuit, renouvellement automatique).');
            } elseif (! $cert['matchesHost']) {
                $e->fail('Certificat SSL', 'Le certificat ne correspond pas au nom de domaine : alerte de sécurité chez les visiteurs', 5)
                    ->explain('Installez un certificat couvrant ce nom de domaine (avec et sans www).');
            } elseif ($d < 15) {
                $e->fail('Certificat SSL', "Certificat valable encore {$d} jour(s) seulement (jusqu'au {$cert['validTo']})", 5)
                    ->explain('Renouvelez le certificat maintenant et activez le renouvellement automatique.');
            } elseif ($d < 30) {
                $e->warn('Certificat SSL', "Certificat expire dans {$d} jours ({$cert['validTo']})", 3, 5)
                    ->explain('Vérifiez que le renouvellement automatique fonctionne.');
            } else {
                $e->pass('Certificat SSL', "Certificat valide jusqu'au {$cert['validTo']} ({$d} jours)" . ($cert['issuer'] !== '' ? ' — ' . $cert['issuer'] : ''), 5, 5);
            }
        }

        if ($https) {
            if ($sec['strictTransportSecurity'] ?? null) {
                $e->pass('HSTS', 'HSTS actif : les navigateurs forcent le HTTPS', 2, 2);
            } else {
                $e->warn('HSTS', 'En-tête Strict-Transport-Security absent', 0, 2)
                    ->explain('Ajoutez Strict-Transport-Security: max-age=31536000; includeSubDomains.');
            }
        }

        if ($sec['contentSecurityPolicy'] ?? false) {
            $e->pass('Politique CSP', 'Content-Security-Policy définie', 2, 2);
        } else {
            $e->warn('Politique CSP', 'Pas de Content-Security-Policy : aucune protection contre l\'injection de scripts', 0, 2)
                ->explain('Définissez une CSP adaptée à vos scripts (commencez en mode Report-Only).');
        }

        if (strtolower((string) ($sec['xContentTypeOptions'] ?? '')) === 'nosniff') {
            $e->pass('X-Content-Type-Options', 'nosniff actif', 1, 1);
        } else {
            $e->warn('X-Content-Type-Options', 'En-tête X-Content-Type-Options: nosniff absent', 0, 1)
                ->explain('Ajoutez X-Content-Type-Options: nosniff.');
        }

        $frameProtected = ($sec['xFrameOptions'] ?? null) || str_contains(strtolower((string) ($headers['content-security-policy'] ?? '')), 'frame-ancestors');
        if ($frameProtected) {
            $e->pass('Protection clickjacking', 'Le site ne peut pas être intégré dans un cadre malveillant', 1, 1);
        } else {
            $e->warn('Protection clickjacking', 'Ni X-Frame-Options ni frame-ancestors : le site peut être piégé dans une iframe', 0, 1)
                ->explain('Ajoutez X-Frame-Options: SAMEORIGIN ou CSP frame-ancestors \'self\'.');
        }

        if ($sec['referrerPolicy'] ?? null) {
            $e->pass('Referrer-Policy', 'Referrer-Policy définie', 1, 1);
        } else {
            $e->warn('Referrer-Policy', 'Referrer-Policy absente', 0, 1)
                ->explain('Ajoutez Referrer-Policy: strict-origin-when-cross-origin.');
        }

        $tech = $f['tech'];
        if ($tech['phpEol'] ?? null) {
            $e->fail('Version de PHP', "PHP {$tech['phpEol']['version']} n'a plus de correctifs de sécurité depuis le {$tech['phpEol']['eol']}", 4)
                ->explain('Passez à PHP 8.3 ou plus récent (compatibilité à tester), et masquez la version.');
        }
        if ($tech['versionDisclosure'] ?? false) {
            $e->warn('Version exposée', 'Le site affiche publiquement les versions de ses logiciels (' . trim(implode(' ', array_filter([$tech['serverHeader'], $tech['poweredBy'], $tech['generator']]))) . ')', 0, 1)
                ->explain('Masquez les versions (ServerTokens Prod, expose_php = Off, retrait de la balise generator) : elles aident les attaquants.');
        }

        $cookies = (string) ($headers['set-cookie'] ?? '');
        if ($cookies !== '') {
            $lower = strtolower($cookies);
            $issues = [];
            if ($https && ! str_contains($lower, 'secure')) {
                $issues[] = 'Secure';
            }
            if (! str_contains($lower, 'httponly')) {
                $issues[] = 'HttpOnly';
            }
            if (! str_contains($lower, 'samesite')) {
                $issues[] = 'SameSite';
            }
            if ($issues === []) {
                $e->pass('Cookies sécurisés', 'Cookies avec Secure, HttpOnly et SameSite', 1, 1);
            } else {
                $e->warn('Cookies sécurisés', 'Cookies sans attribut ' . implode(', ', $issues), 0, 1)
                    ->explain('Ajoutez Secure; HttpOnly; SameSite=Lax aux cookies de session.');
            }
        }

        $mixed = array_values(array_filter($f['resources'], fn ($r) => $r['insecure'] ?? false));
        if ($https) {
            if ($mixed !== []) {
                $e->fail('Contenu mixte', count($mixed) . ' fichier(s) chargé(s) en http:// sur une page https://', 3)
                    ->explain('Remplacez http:// par https:// dans ces adresses.', array_map(fn ($r) => $r['url'], $mixed));
            } else {
                $e->pass('Contenu mixte', 'Tous les fichiers sont chargés en https://', 3, 3);
            }
        }

        $forms = $f['inventory']['forms'];
        if ($forms['insecureAction'] > 0) {
            $e->fail('Formulaires non sécurisés', "{$forms['insecureAction']} formulaire(s) envoient les données en http:// (non chiffré)", 3)
                ->explain('Faites pointer l\'action des formulaires vers une adresse https://.');
        }
    }

    // ─── Partage sur les réseaux ─────────────────────────────────────────

    private static function social(ScoringEngine $e, SiteAnalysis $a, array $f): void
    {
        $e->section('social');
        $og = $a->social;

        $required = ['og:title', 'og:description', 'og:image', 'og:url', 'og:type'];
        $missing = array_values(array_filter($required, fn ($k) => trim((string) ($og[$k] ?? '')) === ''));
        if (count($missing) < count($required)) {
            if ($missing === []) {
                $e->pass('Open Graph complet', 'Titre, description, image, URL et type de partage définis', 3, 3);
            } else {
                $e->warn('Open Graph complet', 'Balises de partage manquantes : ' . implode(', ', $missing), count($missing) <= 2 ? 1 : 0, 3)
                    ->explain('Complétez les balises og: pour maîtriser l\'aperçu sur WhatsApp, Facebook et LinkedIn.');
            }
        }

        $img = $f['extras']['ogImage'] ?? null;
        if ($img !== null) {
            $st = (int) ($img['status'] ?? 0);
            if ($st === 200) {
                $size = is_int($img['bytes'] ?? null) ? ' (' . self::kb($img['bytes']) . ')' : '';
                $e->pass('Image de partage', "L'image de partage est accessible{$size}", 2, 2);
            } elseif ($st >= 400) {
                $e->fail('Image de partage', "L'image de partage renvoie une erreur {$st} : aperçu vide sur les réseaux", 2)
                    ->explain('Corrigez l\'adresse og:image (image 1200×630 px, < 1 Mo, URL absolue).', [$img['url']]);
            }
        } elseif (isset($og['og:title'])) {
            $e->fail('Image de partage', 'Aucune image de partage (og:image) : lien sans visuel sur WhatsApp, Facebook, LinkedIn', 2)
                ->explain('Ajoutez <meta property="og:image" content="https://…/partage.jpg"> (1200×630 px).');
        }

        if ($a->meta['hasTwitterCard'] ?? false) {
            $e->pass('Carte X (Twitter)', 'Carte de partage X définie', 1, 1);
        } else {
            $e->warn('Carte X (Twitter)', 'Pas de twitter:card : aperçu réduit sur X', 0, 1)
                ->explain('Ajoutez <meta name="twitter:card" content="summary_large_image">.');
        }

        $social = array_filter($a->links, fn ($l) => preg_match('#(facebook\.com|instagram\.com|linkedin\.com|twitter\.com|//x\.com|tiktok\.com|youtube\.com)#i', (string) ($l['href'] ?? '')));
        if ($social !== []) {
            $e->pass('Liens vers vos réseaux', count($social) . ' lien(s) vers vos réseaux sociaux', 1, 1);
        } else {
            $e->warn('Liens vers vos réseaux', 'Aucun lien vers vos réseaux sociaux : signal de confiance manquant', 0, 1)
                ->explain('Ajoutez vos profils (LinkedIn, Instagram, Facebook…) en pied de page et dans le schéma Organization (sameAs).');
        }
    }

    // ─── Accessibilité & mobile ──────────────────────────────────────────

    private static function accessibility(ScoringEngine $e, SiteAnalysis $a, array $f): void
    {
        $e->section('accessibility');
        $inv = $f['inventory'];
        $viewport = strtolower((string) ($a->meta['viewport'] ?? ''));

        if ($viewport !== '') {
            $blocksZoom = str_contains(preg_replace('/\s+/', '', $viewport), 'user-scalable=no') || str_contains(preg_replace('/\s+/', '', $viewport), 'user-scalable=0')
                || (preg_match('/maximum-scale\s*=\s*([\d.]+)/', $viewport, $m) && (float) $m[1] < 2);
            if ($blocksZoom) {
                $e->warn('Zoom autorisé', 'Le zoom est bloqué sur mobile (user-scalable=no / maximum-scale) : gênant pour les malvoyants', 0, 2)
                    ->explain('Retirez user-scalable=no et maximum-scale de la balise viewport.');
            } else {
                $e->pass('Zoom autorisé', 'Les visiteurs peuvent zoomer sur mobile', 2, 2);
            }
        }

        $forms = $inv['forms'];
        if ($forms['inputsWithoutLabel'] > 0) {
            $e->warn('Champs de formulaire', "{$forms['inputsWithoutLabel']} champ(s) sans libellé : incompréhensibles pour les lecteurs d'écran", 0, 2)
                ->explain('Associez chaque champ à un <label for> ou un aria-label (le placeholder ne suffit pas).');
        } elseif ($forms['count'] > 0) {
            $e->pass('Champs de formulaire', 'Tous les champs ont un libellé', 2, 2);
        }

        if ($inv['buttonsWithoutName'] > 0) {
            $e->warn('Boutons sans nom', "{$inv['buttonsWithoutName']} bouton(s) sans texte ni libellé", 0, 2)
                ->explain('Ajoutez un texte ou un aria-label aux boutons-icônes (menu, fermer, recherche).');
        } else {
            $e->pass('Boutons sans nom', 'Tous les boutons ont un nom accessible', 2, 2);
        }

        if ($inv['duplicateIdCount'] > 0) {
            $e->warn('Identifiants en double', "{$inv['duplicateIdCount']} id utilisé(s) plusieurs fois : formulaires et scripts peuvent se tromper d'élément", 0, 1)
                ->explain('Rendez chaque attribut id unique dans la page.', array_map(fn ($id, $n) => "#{$id} ×{$n}", array_keys($inv['duplicateIds']), $inv['duplicateIds']));
        } else {
            $e->pass('Identifiants en double', 'Tous les id sont uniques', 1, 1);
        }

        if ($inv['iframesWithoutTitle'] > 0) {
            $e->warn('Titres des iframes', "{$inv['iframesWithoutTitle']} iframe(s) sans title (vidéo, carte…)", 0, 1)
                ->explain('Ajoutez title="Vidéo de présentation" (ou équivalent) à chaque iframe.');
        }

        if ($inv['positiveTabindex'] > 0) {
            $e->warn('Ordre de tabulation', "{$inv['positiveTabindex']} élément(s) avec tabindex positif : navigation clavier désordonnée", 0, 1)
                ->explain('N\'utilisez que tabindex="0" ou "-1".');
        }

        if ($inv['appleTouchIcon'] || $inv['manifest']) {
            $e->pass('Icône écran d\'accueil', 'Icône pour l\'écran d\'accueil des téléphones définie', 1, 1);
        } else {
            $e->warn('Icône écran d\'accueil', 'Pas d\'apple-touch-icon ni de manifest : icône floue si le site est ajouté à l\'écran d\'accueil', 0, 1)
                ->explain('Ajoutez <link rel="apple-touch-icon" href="/apple-touch-icon.png"> (180×180 px).');
        }
    }

    // ─── Mesure d'audience & conformité ──────────────────────────────────

    private static function tracking(ScoringEngine $e, SiteAnalysis $a, array $f): void
    {
        $e->section('tracking');
        $t = $f['tech'];
        $analytics = array_values(array_diff($t['analytics'], ['Universal Analytics']));

        if ($analytics !== []) {
            $e->pass('Mesure d\'audience', 'Outil(s) de mesure : ' . implode(', ', $analytics), 3, 3);
        } elseif ($a->isLikelyClientRendered()) {
            $e->warn('Mesure d\'audience', 'Aucun outil de mesure visible dans le HTML (il peut être injecté par JavaScript)', 1, 3)
                ->explain('Vérifiez que Google Analytics 4 (ou Matomo, Plausible) est bien installé.');
        } else {
            $e->fail('Mesure d\'audience', 'Aucun outil de mesure d\'audience : vous ne savez pas d\'où viennent vos visiteurs ni ce qu\'ils font', 3)
                ->explain('Installez Google Analytics 4 (ou une alternative respectueuse comme Matomo/Plausible) et reliez Search Console.');
        }

        if ($t['universalAnalytics'] ?? false) {
            $e->warn('Ancien Google Analytics', 'Code Universal Analytics (UA-) encore présent : il ne collecte plus rien depuis juillet 2023', 0, 1)
                ->explain('Retirez l\'ancien code UA- et vérifiez que GA4 est en place.');
        }

        $trackers = array_merge($t['marketing'], array_diff($analytics, ['Plausible', 'Umami', 'Cloudflare Web Analytics', 'Matomo']));
        if ($trackers !== []) {
            if ($t['consent'] !== []) {
                $e->pass('Consentement cookies', 'Outil de consentement détecté : ' . implode(', ', $t['consent']), 2, 2);
            } else {
                $e->warn('Consentement cookies', 'Traceurs détectés (' . implode(', ', array_slice($trackers, 0, 4)) . ') sans outil de consentement visible : risque RGPD / loi 09-08', 0, 2)
                    ->explain('Installez une bannière de consentement qui bloque les traceurs avant l\'accord du visiteur.');
            }
        }

        $hasContact = (bool) array_filter($a->links, fn ($l) => preg_match('#^(tel|mailto):|wa\.me|api\.whatsapp\.com#i', (string) ($l['href'] ?? '')));
        if ($hasContact) {
            $e->pass('Contact en un clic', 'Téléphone, e-mail ou WhatsApp cliquable', 2, 2);
        } else {
            $e->warn('Contact en un clic', 'Aucun téléphone, e-mail ou WhatsApp cliquable sur la page', 0, 2)
                ->explain('Ajoutez un lien tel:, mailto: ou WhatsApp visible : sur mobile, c\'est le premier geste de contact.');
        }
    }

    // ─── Formatage ───────────────────────────────────────────────────────

    public static function kb(int $bytes): string
    {
        return $bytes >= 1_000_000
            ? str_replace('.', ',', (string) round($bytes / 1_048_576, 1)) . ' Mo'
            : max(1, (int) round($bytes / 1024)) . ' Ko';
    }

    public static function sec(int $ms): string
    {
        return str_replace('.', ',', (string) round($ms / 1000, 1)) . ' s';
    }
}
