<?php

/*
 * EN dictionary for /api/tools-v2/{slug} (app/Services/ToolsV2 + handlers).
 * See App\Support\ApiTranslator. FR output is never changed.
 */

// CSP weak points (SecurityHeadersCheckerTool): joined with ', ' in a fixed order.
// Built in a closure so no variable leaks into the including scope (ApiTranslator::dictionary).
return (static function (): array {
    $weak = [
        "'unsafe-inline' sans nonce ni hash" => "'unsafe-inline' without nonce or hash",
        "'unsafe-eval'" => "'unsafe-eval'",
        'source « * » dans script-src ou default-src' => 'source "*" in script-src or default-src',
        'object-src non restreint' => 'object-src not restricted',
    ];
    $lists = [];
    $keys = array_keys($weak);
    for ($mask = 1; $mask < (1 << count($keys)); $mask++) {
        $fr = [];
        $en = [];
        foreach ($keys as $i => $k) {
            if ($mask & (1 << $i)) {
                $fr[] = $k;
                $en[] = $weak[$k];
            }
        }
        if (count($fr) > 1) {
            $lists[implode(', ', $fr)] = implode(', ', $en);
        }
    }

return [
    'exact' => $lists + [
        // ── Controller (ToolsV2ApiController) ──
        'Outil introuvable.' => 'Tool not found.',
        'Cette URL ne peut pas être analysée. Indiquez l\'adresse publique d\'un site web.' => 'This URL cannot be analyzed. Enter the public address of a website.',
        'L\'analyse a échoué. Vérifiez l\'URL et réessayez dans un instant.' => 'The analysis failed. Check the URL and try again in a moment.',

        // ── Input ──
        'Saisissez une URL.' => 'Enter a URL.',
        'URL trop longue.' => 'URL too long.',
        'Cette adresse n\'est pas une URL valide.' => 'This address is not a valid URL.',
        'Une des URL est trop longue.' => 'One of the URLs is too long.',
        'Saisissez au moins une URL.' => 'Enter at least one URL.',
        'Champ texte invalide.' => 'Invalid text field.',
        'Saisissez un texte.' => 'Enter some text.',

        // ── RobotsFetcher / SitemapReader ──
        'Inaccessible' => 'Unreachable',
        'Le serveur renvoie une page HTML à la place du fichier' => 'The server returns an HTML page instead of the file',
        'Hôte différent, non lu' => 'Different host, not read',
        'Inaccessible (délai ou connexion)' => 'Unreachable (timeout or connection error)',
        'Page HTML au lieu de XML' => 'HTML page instead of XML',
        'XML invalide ou vide' => 'Invalid or empty XML',

        // ── AI crawler access checker ──
        'Entraînement des modèles' => 'Model training',
        'Index ChatGPT Search (citations)' => 'ChatGPT Search index (citations)',
        'Navigation à la demande d\'un utilisateur' => 'User-initiated browsing',
        'Index de recherche Claude' => 'Claude search index',
        'Entraînement Gemini (n\'affecte pas la recherche)' => 'Gemini training (does not affect Search)',
        'Recherche Google et AI Overviews' => 'Google Search and AI Overviews',
        'Recherche Bing et Copilot' => 'Bing Search and Copilot',
        'Index de recherche Perplexity' => 'Perplexity search index',
        'Entraînement Apple Intelligence' => 'Apple Intelligence training',
        'Entraînement des modèles Meta AI' => 'Meta AI model training',
        'Alexa et services Amazon' => 'Alexa and Amazon services',
        'Entraînement (TikTok, Doubao)' => 'Training (TikTok, Doubao)',
        'Corpus ouvert utilisé pour l\'entraînement' => 'Open corpus used for training',
        'Réponses DuckAssist' => 'DuckAssist answers',
        'Recherche You.com' => 'You.com search',
        'Page inaccessible' => 'Page unreachable',

        // ── Bot viewer ──
        'Navigateur (Chrome)' => 'Browser (Chrome)',
        'Googlebot (ordinateur)' => 'Googlebot (desktop)',
        'Facebook (aperçus)' => 'Facebook (previews)',
        'curl (sans navigateur)' => 'curl (no browser)',
        'Choisissez au moins un robot.' => 'Choose at least one bot.',
        'Redirection vers une cible refusée' => 'Redirect to a blocked target',
        'Délai dépassé' => 'Timed out',
        'Trop de redirections' => 'Too many redirects',
        'Redirection par meta refresh' => 'Meta refresh redirect',
        'Texte légèrement différent (contenu dynamique, date, cookies…)' => 'Slightly different text (dynamic content, date, cookies…)',
        'Meta description différente' => 'Different meta description',
        'absente' => 'missing',
        'aucune' => 'none',

        // ── N-gram extractor ──
        'Aucun texte visible sur cette page (contenu chargé en JavaScript ?).' => 'No visible text on this page (content loaded with JavaScript?).',

        // ── robots.txt tester ──
        'Google Actualités' => 'Google News',
        'X / Twitter (cartes)' => 'X / Twitter (cards)',
        'LinkedIn (aperçus)' => 'LinkedIn (previews)',
        'OpenAI (entraînement)' => 'OpenAI (training)',
        'ChatGPT (navigation)' => 'ChatGPT (browsing)',
        'Anthropic (entraînement)' => 'Anthropic (training)',
        'Claude (navigation)' => 'Claude (browsing)',
        'Gemini (entraînement)' => 'Gemini (training)',
        'Meta AI (entraînement)' => 'Meta AI (training)',
        'Tous les robots (*)' => 'All bots (*)',
        'Indiquez l\'adresse du site ou collez le contenu d\'un robots.txt.' => 'Enter the site address or paste the contents of a robots.txt file.',

        // ── Security headers checker ──
        'Page servie en HTTP' => 'Page served over HTTP',
        'Sans HTTPS, aucun en-tête de sécurité ne protège les visiteurs.' => 'Without HTTPS, no security header protects visitors.',
        'Activez HTTPS et redirigez tout le trafic HTTP (301).' => 'Enable HTTPS and redirect all HTTP traffic (301).',
        'Strict-Transport-Security absent' => 'Strict-Transport-Security missing',
        'Les navigateurs peuvent encore tenter une connexion HTTP à ce domaine.' => 'Browsers may still attempt an HTTP connection to this domain.',
        'Ajoutez HSTS avec une durée d\'au moins un an.' => 'Add HSTS with a duration of at least one year.',
        'Une durée inférieure à un an est jugée insuffisante par Google et par le preload HSTS.' => 'A duration under one year is considered insufficient by Google and by the HSTS preload list.',
        'Portez max-age à 31536000 (un an) ou plus.' => 'Set max-age to 31536000 (one year) or more.',
        'Pensez à includeSubDomains si tous vos sous-domaines sont en HTTPS.' => 'Consider includeSubDomains if all your subdomains use HTTPS.',
        'Content-Security-Policy absent' => 'Content-Security-Policy missing',
        'Sans CSP, un script injecté (XSS) s\'exécute sans entrave.' => 'Without a CSP, an injected script (XSS) runs unhindered.',
        'Déployez d\'abord une politique en mode Report-Only, puis durcissez-la.' => 'Deploy a policy in Report-Only mode first, then tighten it.',
        'CSP en mode Report-Only uniquement' => 'CSP in Report-Only mode only',
        'La politique est observée mais rien n\'est bloqué.' => 'The policy is monitored but nothing is blocked.',
        'Passez en Content-Security-Policy une fois les rapports propres.' => 'Switch to Content-Security-Policy once the reports are clean.',
        'Content-Security-Policy stricte' => 'Strict Content-Security-Policy',
        'CSP présente mais permissive' => 'CSP present but permissive',
        'Remplacez unsafe-inline par des nonces, supprimez unsafe-eval et ajoutez object-src \'none\'.' => 'Replace unsafe-inline with nonces, remove unsafe-eval and add object-src \'none\'.',
        "'unsafe-inline' sans nonce ni hash" => "'unsafe-inline' without nonce or hash",
        'source « * » dans script-src ou default-src' => 'source "*" in script-src or default-src',
        'object-src non restreint' => 'object-src not restricted',
        'X-Content-Type-Options absent' => 'X-Content-Type-Options missing',
        'Le navigateur peut « deviner » un type MIME et exécuter un fichier comme script.' => 'The browser may "guess" a MIME type and execute a file as a script.',
        'Ajoutez l\'en-tête.' => 'Add the header.',
        'Protection contre le clickjacking (CSP frame-ancestors)' => 'Clickjacking protection (CSP frame-ancestors)',
        'X-Frame-Options est redondant mais utile pour les anciens navigateurs.' => 'X-Frame-Options is redundant but useful for older browsers.',
        'Préférez à terme CSP frame-ancestors, plus souple.' => 'Eventually prefer CSP frame-ancestors, which is more flexible.',
        'ALLOW-FROM n\'est plus supporté.' => 'ALLOW-FROM is no longer supported.',
        'Utilisez CSP frame-ancestors.' => 'Use CSP frame-ancestors.',
        'Aucune protection contre le clickjacking' => 'No clickjacking protection',
        'La page peut être intégrée dans une iframe sur n\'importe quel site.' => 'The page can be embedded in an iframe on any site.',
        'Ajoutez frame-ancestors à votre CSP (ou X-Frame-Options).' => 'Add frame-ancestors to your CSP (or X-Frame-Options).',
        'Referrer-Policy absent' => 'Referrer-Policy missing',
        'Les URL complètes (paramètres compris) sont transmises aux sites tiers.' => 'Full URLs (including parameters) are sent to third-party sites.',
        'Ajoutez une politique.' => 'Add a policy.',
        'Le chemin complet fuit vers les sites tiers.' => 'The full path leaks to third-party sites.',
        'Préférez strict-origin-when-cross-origin.' => 'Prefer strict-origin-when-cross-origin.',
        'Permissions-Policy présent' => 'Permissions-Policy present',
        'Permissions-Policy absent' => 'Permissions-Policy missing',
        'Caméra, micro, géolocalisation… restent accessibles aux scripts tiers.' => 'Camera, microphone, geolocation… remain accessible to third-party scripts.',
        'Désactivez ce que la page n\'utilise pas.' => 'Disable what the page doesn\'t use.',
        'En-têtes Cross-Origin présents' => 'Cross-Origin headers present',
        'Cross-Origin-Opener-Policy / Resource-Policy absents' => 'Cross-Origin-Opener-Policy / Resource-Policy missing',
        'Recommandés pour isoler la page des fenêtres et ressources tierces.' => 'Recommended to isolate the page from third-party windows and resources.',
        'Cookies sans attributs de sécurité' => 'Cookies without security attributes',
        'Ajoutez Secure, HttpOnly (sauf accès JS requis) et SameSite=Lax ou Strict.' => 'Add Secure, HttpOnly (unless JS access is required) and SameSite=Lax or Strict.',
        'Aucun cookie déposé par cette réponse' => 'No cookies set by this response',
        'Pas de version logicielle exposée dans les en-têtes' => 'No software version exposed in the headers',
        'Version logicielle exposée' => 'Software version exposed',
        'Masquez ces en-têtes (server_tokens off, expose_php = Off, Header unset X-Powered-By).' => 'Hide these headers (server_tokens off, expose_php = Off, Header unset X-Powered-By).',
        'Attention aux performances si cette page est publique.' => 'Watch out for performance if this page is public.',

        // ── Sitemap URL extractor ──
        'Aucune URL trouvée' => 'No URLs found',
        'Aucun sitemap lisible.' => 'No readable sitemap.',
        'Les fichiers lus ne contiennent aucune entrée <url>.' => 'The files read contain no <url> entries.',
        'Aucun sitemap déclaré dans robots.txt' => 'No sitemap declared in robots.txt',
        'Ajoutez une ligne « Sitemap: https://… » pour que tous les robots le trouvent.' => 'Add a "Sitemap: https://…" line so all bots can find it.',
        'Une URL ne devrait apparaître qu\'une fois, dans un seul sitemap.' => 'A URL should appear only once, in a single sitemap.',
        'Un sitemap ne peut lister que des URL de son propre hôte (www inclus/exclu compte comme un hôte différent).' => 'A sitemap can only list URLs from its own host (with or without www counts as a different host).',
        'Listez les URL canoniques finales (https).' => 'List the final canonical URLs (https).',
        'Mélange de barres obliques finales' => 'Mixed trailing slashes',
        'Acceptable si ce sont des pages canoniques distinctes ; sinon, retirez-les.' => 'Acceptable if they are distinct canonical pages; otherwise, remove them.',
        'Aucune date lastmod' => 'No lastmod dates',
        'Google utilise lastmod pour prioriser l\'exploration quand il est fiable.' => 'Google uses lastmod to prioritize crawling when it is reliable.',
        'Format attendu : AAAA-MM-JJ ou date-heure ISO 8601 (W3C Datetime).' => 'Expected format: YYYY-MM-DD or ISO 8601 date-time (W3C Datetime).',
        'Toutes les URL ont le même lastmod' => 'All URLs have the same lastmod',
        'Un lastmod identique partout (souvent la date de génération) est ignoré par Google.' => 'An identical lastmod everywhere (often the generation date) is ignored by Google.',
        'Limite du protocole : découpez en plusieurs fichiers via un index.' => 'Protocol limit: split into several files using a sitemap index.',
        'Lecture partielle' => 'Partial read',
        'Limite de 25 fichiers / 10 000 URL atteinte.' => 'Limit of 25 files / 10,000 URLs reached.',
        // Singular forms (the patterns below would produce "1 URLs").
        '1 URL en double' => '1 duplicate URL',
        '1 URL sur un autre hôte' => '1 URL on another host',
        '1 URL en http://' => '1 URL on http://',
        '1 URL avec paramètres' => '1 URL with parameters',
        '1 URL avec des majuscules' => '1 URL with uppercase letters',
        '1 URL sans lastmod' => '1 URL without lastmod',
        '1 lastmod illisibles' => '1 unreadable lastmod value',

        // ── Structured data extractor ──
        'Indiquez une URL ou collez du JSON-LD.' => 'Enter a URL or paste JSON-LD.',
        '@context absent : les moteurs ignorent le bloc sans « https://schema.org ».' => '@context missing: search engines ignore the block without "https://schema.org".',
    ],

    'patterns' => [
        // Lists joined with ' · ' (cookie flags, bot block signals): longest first, and
        // before any other pattern starting with a placeholder (they would swallow the list).
        '{a} · {b} · {c} · {d} · {e} · {f}' => '{a} · {b} · {c} · {d} · {e} · {f}',
        '{a} · {b} · {c} · {d} · {e}' => '{a} · {b} · {c} · {d} · {e}',
        '{a} · {b} · {c} · {d}' => '{a} · {b} · {c} · {d}',
        '{a} · {b} · {c}' => '{a} · {b} · {c}',
        '{a} · {b}' => '{a} · {b}',

        // Input
        'URL invalide : {url}' => 'Invalid URL: {url}',
        'Au maximum {max} URL par analyse.' => 'At most {max} URLs per analysis.',
        'Texte trop long (maximum {n} Ko).' => 'Text too long (maximum {n} KB).',

        // Shared HTTP error
        'La page a répondu avec le code HTTP {code}.' => 'The page responded with HTTP status {code}.',

        // Bot viewer
        'Au maximum {n} robots par analyse (plus le navigateur de référence).' => 'At most {n} bots per analysis (plus the reference browser).',
        'HTTP {code} : réponse typique d\'un pare-feu ou d\'une protection anti-bot' => 'HTTP {code}: typical firewall or anti-bot protection response',
        'Page de vérification / blocage détectée (« {signal} »)' => 'Verification / block page detected ("{signal}")',
        'Statut {status} contre HTTP {base} pour le navigateur' => 'Status {status} vs. HTTP {base} for the browser',
        'URL finale différente : {url}' => 'Different final URL: {url}',
        'Titre différent : « {title} »' => 'Different title: "{title}"',
        'Canonique différente : {canonical}' => 'Different canonical: {canonical}',
        'Directives robots différentes : {directives}' => 'Different robots directives: {directives}',
        'H1 différent : « {h1} »' => 'Different H1: "{h1}"',
        '{pct} % de mots visibles ({bot} contre {base})' => '{pct}% visible words ({bot} vs. {base})',
        '{pct} % de mots visibles' => '{pct}% visible words',
        '{bot} liens internes contre {base}' => '{bot} internal links vs. {base}',

        // robots.txt tester
        'Au maximum {n} robots par test.' => 'At most {n} bots per test.',

        // Security headers checker
        'HSTS présent mais max-age court ({age} s)' => 'HSTS present but max-age is short ({age} s)',
        'HSTS actif ({value})' => 'HSTS enabled ({value})',
        'Points faibles : {list}.' => 'Weak points: {list}.',
        'X-Frame-Options avec une valeur obsolète ({value})' => 'X-Frame-Options with an obsolete value ({value})',
        'Referrer-Policy permissive ({value})' => 'Permissive Referrer-Policy ({value})',
        '{n} cookie(s) avec Secure, HttpOnly et SameSite' => '{n} cookie(s) with Secure, HttpOnly and SameSite',
        '{name} ({flags} manquant)' => '{name} (missing {flags})',

        // Sitemap URL extractor
        '{n} URL en double' => '{n} duplicate URLs',
        '{n} URL sur un autre hôte' => '{n} URLs on another host',
        '{n} URL en http://' => '{n} URLs on http://',
        '{with} URL avec « / » final, {without} sans : vérifiez que chacune est bien la version canonique.' => '{with} URL(s) with a trailing "/", {without} without: check that each one is the canonical version.',
        '{n} URL avec paramètres' => '{n} URLs with parameters',
        '{n} URL avec des majuscules' => '{n} URLs with uppercase letters',
        '{n} URL sans lastmod' => '{n} URLs without lastmod',
        '{n} lastmod illisibles' => '{n} unreadable lastmod values',
        'Sitemap illisible : {url}' => 'Unreadable sitemap: {url}',
        'Plus de 50 000 URL dans {url}' => 'More than 50,000 URLs in {url}',
        'Fichier de plus de 50 Mo : {url}' => 'File larger than 50 MB: {url}',
        'Limite de {files} fichiers / {urls} URL atteinte.' => 'Limit of {files} files / {urls} URLs reached.',

        // Structured data extractor
        '{error} (corrigible : virgule finale ou commentaire)' => '{error} (fixable: trailing comma or comment)',
        '@context inhabituel : {context}' => 'Unusual @context: {context}',
        'Propriété « {key} » : les propriétés schema.org commencent par une minuscule (camelCase).' => 'Property "{key}": schema.org properties start with a lowercase letter (camelCase).',
        '« {key} » n\'est pas au format ISO 8601 (AAAA-MM-JJ ou AAAA-MM-JJThh:mm:ss+hh:mm).' => '"{key}" is not in ISO 8601 format (YYYY-MM-DD or YYYY-MM-DDThh:mm:ss+hh:mm).',
        'Question n°{n} : « name » et « acceptedAnswer.text » sont requis.' => 'Question #{n}: "name" and "acceptedAnswer.text" are required.',
        'Les « position » du fil d\'Ariane devraient aller de 1 à {n} sans trou.' => 'Breadcrumb "position" values should run from 1 to {n} with no gaps.',
    ],
];
})();
