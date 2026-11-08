<?php

namespace App\Services\Audit;

/**
 * Détection des technologies visibles : CMS, frameworks, bibliothèques,
 * outils de mesure, consentement cookies, chat, serveur.
 *
 * Signatures publiques (chemins de fichiers, variables globales, en-têtes) :
 * aucune requête supplémentaire. Les versions ne sont rapportées que
 * lorsqu'elles sont lisibles dans le code de la page.
 */
final class TechDetector
{
    /** name => [category, regex sur HTML + URLs des ressources] */
    private const SIGNATURES = [
        'WordPress' => ['cms', '#/wp-content/|/wp-includes/|wp-json#i'],
        'WooCommerce' => ['ecommerce', '#/plugins/woocommerce/|class="[^"]*\bwoocommerce\b|wc-block-#i'],
        'Elementor' => ['builder', '#/plugins/elementor/|elementor-kit-|data-elementor-#i'],
        'Divi' => ['builder', '#et_pb_|/themes/Divi/#'],
        'Shopify' => ['ecommerce', '#cdn\.shopify\.com|Shopify\.theme#i'],
        'Wix' => ['cms', '#static\.wixstatic\.com|wix-bolt|_wixCssImports#i'],
        'Squarespace' => ['cms', '#static1\.squarespace\.com|squarespace-cdn#i'],
        'Webflow' => ['cms', '#data-wf-page|webflow\.js|assets\.website-files\.com#i'],
        'Joomla' => ['cms', '#/media/jui/|/components/com_|Joomla!#'],
        'Drupal' => ['cms', '#Drupal\.settings|/sites/default/files/|drupal\.js#i'],
        'PrestaShop' => ['ecommerce', '#var prestashop|/modules/ps_|content="PrestaShop#i'],
        'Magento' => ['ecommerce', '#Mage\.Cookies|/static/version\d+/|mage/cookies#i'],
        'Ghost' => ['cms', '#ghost-(?:portal|sdk)|content="Ghost#i'],
        'HubSpot CMS' => ['cms', '#hs-scripts\.com|hubspot\.net/hub/|hs-sites\.com#i'],
        'Framer' => ['cms', '#framerusercontent\.com|framer\.com/m/#i'],
        'Next.js' => ['framework', '#__NEXT_DATA__|/_next/static/#'],
        'Nuxt' => ['framework', '#__NUXT__|/_nuxt/#'],
        'Gatsby' => ['framework', '#___gatsby#'],
        'Astro' => ['framework', '#astro-island|/_astro/#'],
        'Angular' => ['framework', '#ng-version=#'],
        'React' => ['framework', '#data-reactroot|react-dom(?:\.production)?(?:\.min)?\.js#i'],
        'Vue.js' => ['framework', '#data-v-[0-9a-f]{6,}|vue(?:\.runtime)?(?:\.global)?(?:\.prod)?(?:\.min)?\.js#i'],
        'Svelte' => ['framework', '#svelte-[a-z0-9]{5,}#'],
        'Laravel' => ['framework', '#laravel_session|XSRF-TOKEN.*laravel|livewire#i'],
        'Alpine.js' => ['library', '#alpinejs|x-data=#i'],
        'Bootstrap' => ['library', '#bootstrap(?:\.bundle)?(?:\.min)?\.(?:css|js)|bootstrap@\d#i'],
        'Tailwind CSS' => ['library', '#tailwindcss|cdn\.tailwindcss\.com#i'],
        'Font Awesome' => ['library', '#font-?awesome|fontawesome#i'],
        'Google Fonts' => ['library', '#fonts\.googleapis\.com#i'],
        'Google Analytics 4' => ['analytics', '#gtag/js\?id=G-|[\'"]G-[A-Z0-9]{6,}[\'"]#'],
        'Universal Analytics' => ['analytics', '#[\'"]UA-\d{4,}-\d+[\'"]|google-analytics\.com/analytics\.js#'],
        'Google Tag Manager' => ['analytics', '#googletagmanager\.com/gtm\.js|GTM-[A-Z0-9]{4,}#'],
        'Google Ads' => ['marketing', '#[\'"]AW-\d{6,}[\'"]|googleadservices\.com#'],
        'Meta Pixel' => ['marketing', '#connect\.facebook\.net/[^"\']*/fbevents\.js|fbq\(\s*[\'"]init#'],
        'TikTok Pixel' => ['marketing', '#analytics\.tiktok\.com#'],
        'LinkedIn Insight' => ['marketing', '#snap\.licdn\.com#'],
        'Hotjar' => ['analytics', '#static\.hotjar\.com|hotjar\.com/c/hotjar-#i'],
        'Microsoft Clarity' => ['analytics', '#clarity\.ms#'],
        'Matomo' => ['analytics', '#matomo\.js|piwik\.js|_paq\.push#'],
        'Plausible' => ['analytics', '#plausible\.io/js#'],
        'Umami' => ['analytics', '#umami\.(?:is|js)#'],
        'Cloudflare Web Analytics' => ['analytics', '#static\.cloudflareinsights\.com#'],
        'Cookiebot' => ['consent', '#consent\.cookiebot\.com|Cookiebot#'],
        'Axeptio' => ['consent', '#axept\.io|axeptio#i'],
        'Tarteaucitron' => ['consent', '#tarteaucitron#i'],
        'OneTrust' => ['consent', '#cdn\.cookielaw\.org|onetrust#i'],
        'Didomi' => ['consent', '#sdk\.privacy-center\.org|didomi#i'],
        'Complianz' => ['consent', '#complianz|cmplz#i'],
        'CookieYes' => ['consent', '#cookieyes|cookie-law-info#i'],
        'Iubenda' => ['consent', '#iubenda#i'],
        'Usercentrics' => ['consent', '#usercentrics#i'],
        'Klaro' => ['consent', '#klaro(?:\.min)?\.js|klaroConfig#i'],
        'Crisp' => ['chat', '#client\.crisp\.chat#'],
        'Tawk.to' => ['chat', '#embed\.tawk\.to#'],
        'Intercom' => ['chat', '#widget\.intercom\.io|intercomSettings#'],
        'Zendesk Chat' => ['chat', '#zopim|zdassets\.com#'],
        'HubSpot Chat' => ['chat', '#js\.usemessages\.com#'],
        'WhatsApp' => ['chat', '#wa\.me/|api\.whatsapp\.com|web\.whatsapp\.com#i'],
        'reCAPTCHA' => ['security', '#google\.com/recaptcha|grecaptcha#'],
        'hCaptcha' => ['security', '#hcaptcha\.com#'],
        'Cloudflare Turnstile' => ['security', '#challenges\.cloudflare\.com/turnstile#'],
        'Stripe' => ['payment', '#js\.stripe\.com#'],
        'PayPal' => ['payment', '#paypal\.com/sdk|paypalobjects#i'],
        'YouTube' => ['media', '#youtube(?:-nocookie)?\.com/embed#'],
        'Vimeo' => ['media', '#player\.vimeo\.com#'],
        'Google Maps' => ['media', '#maps\.google|google\.com/maps|maps\.googleapis\.com#'],
        'Cal.com' => ['booking', '#cal\.com/embed|app\.cal\.(?:com|eu)#'],
        'Calendly' => ['booking', '#calendly\.com#'],
    ];

    /** PHP : fin du support de sécurité (php.net/supported-versions). */
    private const PHP_EOL = [
        '5' => '2018-12-31', '7.0' => '2019-01-10', '7.1' => '2019-12-01', '7.2' => '2020-11-30', '7.3' => '2021-12-06',
        '7.4' => '2022-11-28', '8.0' => '2023-11-26', '8.1' => '2025-12-31', '8.2' => '2026-12-31', '8.3' => '2027-12-31',
        '8.4' => '2028-12-31',
    ];

    /**
     * @param  array<string, string>  $headers
     * @param  list<array<string, mixed>>  $resources
     * @return array<string, mixed>
     */
    public static function detect(string $html, array $headers, array $resources, string $generator): array
    {
        $resourceUrls = implode("\n", array_map(fn ($r) => (string) ($r['url'] ?? ''), $resources));
        // On limite la recherche aux 600 premiers Ko : suffisant pour les
        // signatures, sans regex sur 5 Mo.
        $hay = substr($html, 0, 600_000) . "\n" . $resourceUrls . "\n" . ($headers['set-cookie'] ?? '') . "\n" . $generator;

        $found = [];
        foreach (self::SIGNATURES as $name => [$category, $re]) {
            if (preg_match($re, $hay)) {
                $found[$name] = ['name' => $name, 'category' => $category, 'version' => null];
            }
        }

        // Versions lisibles.
        if (preg_match('#WordPress\s+(\d+\.\d+(?:\.\d+)?)#i', $generator, $m) || preg_match('#ver=(\d+\.\d+(?:\.\d+)?)[^"\']*wp-(?:emoji|embed)#i', $html, $m)) {
            $found['WordPress'] = ['name' => 'WordPress', 'category' => 'cms', 'version' => $m[1]];
        }
        if (preg_match('#Joomla!?\s+(\d+\.\d+)#i', $generator, $m)) {
            $found['Joomla'] = ['name' => 'Joomla', 'category' => 'cms', 'version' => $m[1]];
        }
        if (preg_match('#Drupal\s+(\d+)#i', $generator, $m)) {
            $found['Drupal'] = ['name' => 'Drupal', 'category' => 'cms', 'version' => $m[1]];
        }

        $libs = self::libraryVersions($resourceUrls . "\n" . substr($html, 0, 600_000));
        foreach ($libs as $name => $version) {
            $found[$name] = ['name' => $name, 'category' => 'library', 'version' => $version];
        }

        // Serveur et langage exposés par les en-têtes.
        $server = trim((string) ($headers['server'] ?? ''));
        $powered = trim((string) ($headers['x-powered-by'] ?? ''));
        $php = null;
        if (preg_match('#PHP/(\d+)\.(\d+)(?:\.(\d+))?#i', $powered . ' ' . $server, $m)) {
            $php = $m[1] . '.' . $m[2] . (isset($m[3]) ? '.' . $m[3] : '');
            $found['PHP'] = ['name' => 'PHP', 'category' => 'server', 'version' => $php];
        }
        if ($server !== '') {
            $found['server:' . $server] = ['name' => mb_substr($server, 0, 60), 'category' => 'server', 'version' => null];
        }

        $vulnerable = [];
        if (isset($libs['jQuery']) && version_compare($libs['jQuery'], '3.5.0', '<')) {
            $vulnerable[] = "jQuery {$libs['jQuery']} : failles XSS connues (CVE-2020-11022, CVE-2020-11023), corrigées en 3.5.0";
        }
        if (isset($libs['jQuery UI']) && version_compare($libs['jQuery UI'], '1.13.0', '<')) {
            $vulnerable[] = "jQuery UI {$libs['jQuery UI']} : failles XSS connues (CVE-2021-41182/41183/41184), corrigées en 1.13.0";
        }
        if (isset($libs['Bootstrap']) && (version_compare($libs['Bootstrap'], '3.4.1', '<')
            || (version_compare($libs['Bootstrap'], '4.0.0', '>=') && version_compare($libs['Bootstrap'], '4.3.1', '<')))) {
            $vulnerable[] = "Bootstrap {$libs['Bootstrap']} : faille XSS connue (CVE-2019-8331), corrigée en 3.4.1 / 4.3.1";
        }
        if (isset($libs['AngularJS'])) {
            $vulnerable[] = "AngularJS {$libs['AngularJS']} : framework abandonné depuis janvier 2022, plus aucun correctif de sécurité";
        }
        if (isset($libs['Lodash']) && version_compare($libs['Lodash'], '4.17.21', '<')) {
            $vulnerable[] = "Lodash {$libs['Lodash']} : failles connues (CVE-2021-23337, pollution de prototype), corrigées en 4.17.21";
        }
        if (isset($libs['Moment.js']) && version_compare($libs['Moment.js'], '2.29.4', '<')) {
            $vulnerable[] = "Moment.js {$libs['Moment.js']} : faille ReDoS connue (CVE-2022-31129), corrigée en 2.29.4";
        }

        $phpEol = null;
        if ($php !== null) {
            $parts = explode('.', $php);
            $key = $parts[0] === '5' ? '5' : $parts[0] . '.' . ($parts[1] ?? '0');
            $eol = self::PHP_EOL[$key] ?? null;
            if ($eol !== null && strtotime($eol) < time()) {
                $phpEol = ['version' => $php, 'eol' => $eol];
            }
        }

        $byCategory = fn (array $cats) => array_values(array_filter($found, fn ($t) => in_array($t['category'], $cats, true)));

        return [
            'items' => array_values($found),
            'cms' => array_column($byCategory(['cms', 'ecommerce']), 'name'),
            'analytics' => array_column($byCategory(['analytics']), 'name'),
            'marketing' => array_column($byCategory(['marketing']), 'name'),
            'consent' => array_column($byCategory(['consent']), 'name'),
            'chat' => array_column($byCategory(['chat']), 'name'),
            'vulnerable' => $vulnerable,
            'phpEol' => $phpEol,
            'serverHeader' => $server,
            'poweredBy' => $powered,
            'versionDisclosure' => (bool) preg_match('#\d+\.\d+#', $server . ' ' . $powered) || preg_match('#\d+\.\d+#', $generator) === 1,
            'generator' => $generator,
            'universalAnalytics' => isset($found['Universal Analytics']),
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function libraryVersions(string $hay): array
    {
        $out = [];
        $patterns = [
            'jQuery' => ['#jquery[.-]?(\d+\.\d+\.\d+)(?:\.min)?\.js#i', '#jquery@(\d+\.\d+\.\d+)#i', '#/jquery/(\d+\.\d+\.\d+)/#i', '#jquery(?:\.min)?\.js\?ver=(\d+\.\d+\.\d+)#i'],
            'jQuery UI' => ['#jquery-ui[.-]?(\d+\.\d+\.\d+)#i', '#/jqueryui/(\d+\.\d+\.\d+)/#i'],
            'Bootstrap' => ['#bootstrap@(\d+\.\d+\.\d+)#i', '#/bootstrap/(\d+\.\d+\.\d+)/#i', '#bootstrap[.-](\d+\.\d+\.\d+)(?:\.min)?\.(?:css|js)#i'],
            'AngularJS' => ['#angular(?:js)?@(1\.\d+\.\d+)#i', '#/angular\.js/(1\.\d+\.\d+)/#i', '#angular[.-](1\.\d+\.\d+)(?:\.min)?\.js#i'],
            'Lodash' => ['#lodash@(\d+\.\d+\.\d+)#i', '#/lodash\.js/(\d+\.\d+\.\d+)/#i'],
            'Moment.js' => ['#moment@(\d+\.\d+\.\d+)#i', '#/moment\.js/(\d+\.\d+\.\d+)/#i'],
        ];
        foreach ($patterns as $name => $res) {
            foreach ($res as $re) {
                if (preg_match($re, $hay, $m)) {
                    $out[$name] = $m[1];
                    break;
                }
            }
        }

        return $out;
    }
}
