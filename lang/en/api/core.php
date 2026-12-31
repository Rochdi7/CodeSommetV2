<?php

/*
 * EN dictionary for the core tool APIs:
 *   /api/tools/{slug}        (ToolsApiController, TitleScorer, SeoRecommendations, ScoringEngine)
 *   /api/crawl-visualizer    (CrawlVisualizerController, app/Services/Crawl)
 *   /api/tools-v2/{slug}     (ToolsV2ApiController error envelope only)
 *   shared analysis notes    (app/Services/Analysis, Analyzers, HeadlessRenderer)
 *
 * See App\Support\ApiTranslator. FR output is never changed.
 * Built in a closure so no variable leaks into the including scope (ApiTranslator::dictionary).
 */

return (static function (): array {

    // ── Chatbot script generator ─────────────────────────────────────────
    // The whole script is returned as ONE string: json_encode(…, PRETTY_PRINT|UNESCAPED_SLASHES).
    // Rebuild that exact string here (FR + EN) so a single pattern covers it.
    $chatbotFr = [
        'greetingCasual' => "Bonjour 👋 Bienvenue ! Comment puis-je vous aider aujourd'hui ?",
        'greeting' => 'Bienvenue ! Je suis là pour vous accompagner. Comment puis-je vous aider ?',
        'quickReplies' => ['Découvrir nos services', 'Demander un devis', 'Parler à un conseiller', 'Questions fréquentes'],
        'intents' => [
            ['Demande de tarif', ['Combien ça coûte ?', 'Quels sont vos tarifs ?', 'Informations tarifaires'], "Très bonne question ! Nos tarifs dépendent de vos besoins précis. Pouvez-vous m'en dire un peu plus sur votre projet ? Je peux aussi vous mettre en relation avec notre équipe pour un devis détaillé."],
            ['Informations services', ['Quels services proposez-vous ?', 'Parlez-moi de vos services', 'Que faites-vous ?'], 'Nous proposons une gamme de solutions {industry2} adaptées à vos besoins. Souhaitez-vous en savoir plus sur un service en particulier, ou préférez-vous une présentation générale ?'],
            ['Assistance', ["J'ai besoin d'aide", "Assistance s'il vous plaît", 'Je rencontre un problème'], "Je suis désolé d'apprendre que vous rencontrez un problème. Je vous mets en relation avec notre équipe support. Pouvez-vous décrire brièvement la difficulté ?"],
        ],
        'questions' => ['Quel est le nom de votre entreprise ?', 'Combien de collaborateurs compte-t-elle ?', 'Quel est votre objectif principal ?'],
        'fallback' => 'Je ne suis pas certain de bien comprendre. Souhaitez-vous que je vous mette en relation avec un conseiller ?',
        'handoff' => ['parler à un humain', "parler à quelqu'un", 'vraie personne', 'conseiller', 'agent'],
    ];
    $chatbotEn = [
        'greetingCasual' => 'Hi 👋 Welcome! How can I help you today?',
        'greeting' => "Welcome! I'm here to help. How can I assist you?",
        'quickReplies' => ['Explore our services', 'Request a quote', 'Talk to an advisor', 'Frequently asked questions'],
        'intents' => [
            ['Pricing inquiry', ['How much does it cost?', 'What are your prices?', 'Pricing information'], 'Great question! Our pricing depends on your specific needs. Could you tell me a bit more about your project? I can also connect you with our team for a detailed quote.'],
            ['Service information', ['What services do you offer?', 'Tell me about your services', 'What do you do?'], 'We offer a range of {industry2} solutions tailored to your needs. Would you like to learn more about a specific service, or would you prefer a general overview?'],
            ['Support', ['I need help', 'Support, please', "I'm having a problem"], "I'm sorry to hear you're having a problem. I'll connect you with our support team. Could you briefly describe the issue?"],
        ],
        'questions' => ['What is your company name?', 'How many employees does it have?', 'What is your main goal?'],
        'fallback' => "I'm not sure I understand. Would you like me to connect you with an advisor?",
        'handoff' => ['talk to a human', 'talk to someone', 'real person', 'advisor', 'agent'],
    ];
    $chatbotJson = static function (array $t, bool $casual): string {
        $script = [
            'welcomeMessage' => $casual ? $t['greetingCasual'] : $t['greeting'],
            'industry' => '{industry}',
            'tone' => '{tone}',
            'quickReplies' => $t['quickReplies'],
            'intents' => array_map(fn ($i) => ['name' => $i[0], 'phrases' => $i[1], 'response' => $i[2]], $t['intents']),
            'leadQualification' => [
                'question1' => $t['questions'][0],
                'question2' => $t['questions'][1],
                'question3' => $t['questions'][2],
            ],
            'fallbackMessage' => $t['fallback'],
            'handoffTriggers' => $t['handoff'],
        ];

        return json_encode($script, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    };

    // Individual chatbot strings (they only ever appear inside the JSON above,
    // listed so the fragments are covered too).
    $chatbotParts = [];
    $flatFr = [$chatbotFr['greetingCasual'], $chatbotFr['greeting'], ...$chatbotFr['quickReplies'], ...$chatbotFr['questions'], $chatbotFr['fallback'], ...$chatbotFr['handoff']];
    $flatEn = [$chatbotEn['greetingCasual'], $chatbotEn['greeting'], ...$chatbotEn['quickReplies'], ...$chatbotEn['questions'], $chatbotEn['fallback'], ...$chatbotEn['handoff']];
    foreach ($chatbotFr['intents'] as $k => $intent) {
        $flatFr = [...$flatFr, $intent[0], ...$intent[1], $intent[2]];
        $flatEn = [...$flatEn, $chatbotEn['intents'][$k][0], ...$chatbotEn['intents'][$k][1], $chatbotEn['intents'][$k][2]];
    }
    foreach ($flatFr as $k => $fr) {
        if ($fr !== $flatEn[$k]) {
            $chatbotParts[$fr] = $flatEn[$k];
        }
    }
    $chatbotPatterns = [];
    foreach ($chatbotParts as $fr => $en) {
        if (str_contains($fr, '{')) {
            $chatbotPatterns[$fr] = $en;
            unset($chatbotParts[$fr]);
        }
    }

    // ── Landing page generator ───────────────────────────────────────────
    // One Markdown string; {product} is interpolated 5 times, {description}
    // is the user's text or the default French sentence (translated below).
    $landingFr = "# {product} — Trame de page d'atterrissage\n\n"
        . "## Section héros\n"
        . "**Titre :** Transformez votre activité avec {product2}\n"
        . "**Sous-titre :** La solution tout-en-un pour gagner du temps, réduire vos coûts et accélérer votre croissance.\n"
        . "**Bouton d'action :** Commencer gratuitement →\n\n"
        . "## Section problème\n"
        . "Vous jonglez entre trop d'outils ? Vous perdez du temps sur des tâches manuelles ? Vous n'êtes pas seul : décrivez ici le problème concret que rencontre votre audience.\n\n"
        . "## Section solution\n"
        . "{product3} supprime cette complexité. {description}\n\n"
        . "## Fonctionnalités clés\n"
        . "✅ **Prise en main immédiate** — opérationnel en quelques minutes\n"
        . "✅ **Analyses détaillées** — suivez les indicateurs qui comptent\n"
        . "✅ **Support réactif** — une équipe disponible pour vous accompagner\n"
        . "✅ **Intégrations** — compatible avec vos outils existants\n\n"
        . "## Preuve sociale\n"
        . "_À remplacer par un témoignage client authentique._ Exemple de format : « Depuis que nous utilisons {product4}, notre productivité a nettement progressé. » — Prénom N., fonction, entreprise\n\n"
        . "## Appel à l'action final\n"
        . "**Prêt à vous lancer ?** Rejoignez les entreprises qui font confiance à {product5}.\n"
        . "**[Démarrer l'essai gratuit]** — sans carte bancaire.";
    $landingEn = "# {product} — Landing page outline\n\n"
        . "## Hero section\n"
        . "**Headline:** Transform your business with {product2}\n"
        . "**Subheadline:** The all-in-one solution to save time, cut costs and accelerate your growth.\n"
        . "**Call-to-action button:** Get started for free →\n\n"
        . "## Problem section\n"
        . "Juggling too many tools? Losing time on manual tasks? You're not alone: describe the concrete problem your audience faces here.\n\n"
        . "## Solution section\n"
        . "{product3} removes this complexity. {description}\n\n"
        . "## Key features\n"
        . "✅ **Instant onboarding** — up and running in minutes\n"
        . "✅ **Detailed analytics** — track the metrics that matter\n"
        . "✅ **Responsive support** — a team ready to help you\n"
        . "✅ **Integrations** — works with your existing tools\n\n"
        . "## Social proof\n"
        . "_Replace with an authentic customer testimonial._ Example format: \"Since we started using {product4}, our productivity has improved significantly.\" — First name L., job title, company\n\n"
        . "## Final call to action\n"
        . "**Ready to get started?** Join the businesses that trust {product5}.\n"
        . "**[Start your free trial]** — no credit card required.";
    $landingLines = [];
    $landingLinePatterns = [];
    $frLines = explode("\n", $landingFr);
    $enLines = explode("\n", $landingEn);
    foreach ($frLines as $k => $line) {
        if ($line === '' || $line === $enLines[$k]) {
            continue;
        }
        if (str_contains($line, '{')) {
            $landingLinePatterns[$line] = $enLines[$k];
        } else {
            $landingLines[$line] = $enLines[$k];
        }
    }

    $exact = [
        // ── SEO foundations score (SeoFoundationsTool) ───────────────────
        'Barème sur 100 : accessibilité 30, HTTPS 25, certificat SSL 20, sitemap 10, robots.txt 10, redirection WWW 5. Ce score ne mesure pas les backlinks.' => 'Out of 100: accessibility 30, HTTPS 25, SSL certificate 20, sitemap 10, robots.txt 10, WWW redirect 5. This score does not measure backlinks.',
        'Accessibilité du domaine' => 'Domain accessibility',
        'Certificat SSL' => 'SSL certificate',
        'Redirection WWW' => 'WWW redirect',
        'Le serveur est joignable mais ne renvoie aucune page exploitable' => 'The server is reachable but returns no usable page',
        'Le domaine ne répond pas' => 'The domain does not respond',
        "HTTPS n'est pas disponible sur ce domaine" => 'HTTPS is not available on this domain',
        'HTTPS est actif, mais la version HTTP reste accessible sans redirection' => 'HTTPS is active, but the HTTP version is still reachable without a redirect',
        'HTTPS est actif et le HTTP y redirige' => 'HTTPS is active and HTTP redirects to it',
        'HTTPS est actif' => 'HTTPS is active',
        "HTTPS n'a pas répondu à temps : relancez l'analyse" => 'HTTPS did not respond in time: run the analysis again',
        "Certificat SSL non vérifiable : le serveur n'a pas répondu à temps" => 'SSL certificate could not be checked: the server did not respond in time',
        'robots.txt inaccessible : le site ne se charge pas correctement' => 'robots.txt unreachable: the site does not load correctly',
        'Sitemap inaccessible : le site ne se charge pas correctement' => 'Sitemap unreachable: the site does not load correctly',
        "Renouvelez ou réinstallez le certificat chez votre hébergeur (Let's Encrypt est gratuit) et activez le renouvellement automatique." => "Renew or reinstall the certificate with your host (Let's Encrypt is free) and turn on automatic renewal.",
        'Certificat SSL valide' => 'Valid SSL certificate',
        'Aucun certificat SSL détecté' => 'No SSL certificate detected',
        'Le certificat SSL ne correspond pas à ce domaine' => 'The SSL certificate does not match this domain',
        "Certificat SSL présent, mais la page n'a pas répondu à temps pour le vérifier" => 'SSL certificate present, but the page did not respond in time to verify it',
        "Le certificat SSL n'est pas reconnu (autosigné ou chaîne incomplète)" => 'The SSL certificate is not trusted (self-signed or incomplete chain)',
        'sitemap.xml trouvé' => 'sitemap.xml found',
        'Sitemap trouvé via robots.txt' => 'Sitemap found through robots.txt',
        'Aucun sitemap XML trouvé' => 'No XML sitemap found',
        'robots.txt trouvé' => 'robots.txt found',
        'Aucun robots.txt valide trouvé' => 'No valid robots.txt found',
        'Choisissez une seule version (avec ou sans www) et redirigez l\'autre vers elle en 301.' => 'Pick one version (with or without www) and 301-redirect the other to it.',
        'Redirection WWW non vérifiable : le domaine ne répond pas' => 'WWW redirect could not be checked: the domain does not respond',
        'Une seule version du domaine existe (avec ou sans www)' => 'Only one version of the domain exists (with or without www)',
        'Les versions avec et sans www mènent à une seule adresse' => 'The www and non-www versions lead to a single address',
        'Les versions avec et sans www répondent toutes les deux, sans redirection' => 'The www and non-www versions both respond, with no redirect',

        // ── ToolsApiController: envelope ─────────────────────────────────
        "Cet outil nécessite des identifiants d'API qui ne sont pas configurés." => 'This tool requires API credentials that are not configured.',
        "Aucune donnée estimée n'est renvoyée : ces métriques ne peuvent pas être calculées à partir du HTML de la page." => "No estimated data is returned: these metrics cannot be calculated from the page's HTML.",

        // ── Heading analyzer ─────────────────────────────────────────────
        'Aucun H1 trouvé. Chaque page doit comporter exactement un H1.' => 'No H1 found. Every page should have exactly one H1.',
        'Aucun H2 — utilisez des H2 pour structurer les sections principales.' => 'No H2 — use H2s to structure the main sections.',

        // ── Canonical checker ────────────────────────────────────────────
        'Aucune balise canonical trouvée' => 'No canonical tag found',
        "L'URL canonique devrait être absolue" => 'The canonical URL should be absolute',
        'La page combine noindex et une balise canonical — signaux contradictoires pour les moteurs' => 'The page combines noindex with a canonical tag — conflicting signals for search engines',
        'Codes hreflang dupliqués — chaque langue doit être unique' => 'Duplicate hreflang codes — each language must be unique',
        'Pas de hreflang x-default — recommandé pour les visiteurs hors langues déclarées' => 'No hreflang x-default — recommended for visitors outside the declared languages',

        // ── Internal link analyzer / website readiness ───────────────────
        'Cet outil recense le maillage interne sans tester les liens. Utilisez le vérificateur de liens morts pour obtenir les codes de statut réels.' => 'This tool maps internal linking without testing the links. Use the broken link checker to get the actual status codes.',
        'Contrôles de préparation au lancement (santé du domaine)' => 'Launch readiness checks (domain health)',

        // ── Domain authority checker ─────────────────────────────────────
        'Autorité faible — profil de liens encore peu développé.' => 'Low authority — the link profile is still underdeveloped.',
        "L'autorité de domaine progresse en obtenant des liens éditoriaux depuis des sites reconnus de votre secteur." => 'Domain authority grows by earning editorial links from recognized sites in your industry.',
        'Privilégiez la qualité et la pertinence thématique des domaines référents plutôt que leur nombre.' => 'Favor the quality and topical relevance of referring domains over their number.',

        // ── Mobile-friendly test ─────────────────────────────────────────
        'Viewport présent mais sans width=device-width :' => 'Viewport present but without width=device-width:',
        "Le zoom est désactivé — problème d'accessibilité (WCAG 1.4.4)" => 'Zoom is disabled — accessibility issue (WCAG 1.4.4)',
        'Balise meta viewport absente' => 'Meta viewport tag missing',
        'Media queries détectées dans le HTML' => 'Media queries detected in the HTML',
        'Aucune media query inline détectée' => 'No inline media queries detected',
        'Tailles de police' => 'Font sizes',
        'Aucune taille en px dans le HTML — probablement définie en CSS externe (non mesurable ici, exclu du score)' => 'No px sizes in the HTML — probably defined in external CSS (not measurable here, excluded from the score)',
        'Cibles tactiles' => 'Tap targets',
        'Aucune dimension inline sur les éléments interactifs — dimensionnement en CSS externe (non mesurable ici, exclu du score)' => 'No inline dimensions on interactive elements — sized in external CSS (not measurable here, excluded from the score)',
        'Défilement horizontal' => 'Horizontal scrolling',
        'Aucun défilement horizontal forcé' => 'No forced horizontal scrolling',
        'overflow-x: scroll détecté — peut provoquer un débordement horizontal' => 'overflow-x: scroll detected — may cause horizontal overflow',
        'Analyse limitée au HTML renvoyé par le serveur : les feuilles CSS externes et les styles appliqués par JavaScript ne sont pas évalués.' => 'Analysis limited to the HTML returned by the server: external CSS stylesheets and styles applied by JavaScript are not evaluated.',

        // ── Core Web Vitals / page speed ─────────────────────────────────
        "Optimisez l'image LCP : format moderne (WebP/AVIF), dimensions explicites et préchargement." => 'Optimize the LCP image: modern format (WebP/AVIF), explicit dimensions and preloading.',
        'Réduisez le JavaScript bloquant : code-splitting, `defer`, suppression du code inutilisé.' => 'Reduce render-blocking JavaScript: code-splitting, `defer`, removing unused code.',
        "Réservez l'espace des images et publicités (width/height) pour éviter les décalages (CLS)." => 'Reserve space for images and ads (width/height) to avoid layout shifts (CLS).',
        'Données terrain (utilisateurs réels)' => 'Field data (real users)',
        'Données laboratoire (simulation)' => 'Lab data (simulation)',
        'Convertissez les images en WebP ou AVIF et servez-les en dimensions adaptées.' => 'Convert images to WebP or AVIF and serve them at appropriate dimensions.',
        'Ajoutez width et height sur chaque image pour éviter les décalages de mise en page.' => 'Add width and height to every image to avoid layout shifts.',
        'Différez le JavaScript non critique avec `defer` ou `async`.' => 'Defer non-critical JavaScript with `defer` or `async`.',
        'Analyse statique du HTML' => 'Static HTML analysis',
        "Aucun score de performance n'est calculé : mesurer LCP, INP et CLS exige un rendu navigateur. Configurez PAGESPEED_API_KEY pour obtenir les métriques réelles de Google." => "No performance score is calculated: measuring LCP, INP and CLS requires browser rendering. Configure PAGESPEED_API_KEY to get Google's real metrics.",

        // ── Blog title generator: emotional hooks + scoring ──────────────
        'Bénéfice' => 'Benefit',
        'Pédagogie' => 'Education',
        'Preuve' => 'Proof',
        'Exhaustivité' => 'Comprehensiveness',
        'Crainte' => 'Fear',
        'Curiosité' => 'Curiosity',
        'Simplicité' => 'Simplicity',
        'Urgence' => 'Urgency',
        'Longueur' => 'Length',
        'Chiffre' => 'Number',
        'Mots à impact' => 'Power words',
        'Nombre de mots' => 'Word count',
        'Lisibilité' => 'Readability',
        "Score calculé à partir de critères mesurables du titre. Aucune estimation de CTR n'est fournie car elle dépend de facteurs non observables (position SERP, concurrence, intention)." => 'Score calculated from measurable criteria of the title. No CTR estimate is provided because it depends on unobservable factors (SERP position, competition, intent).',

        // ── TitleScorer ──────────────────────────────────────────────────
        'Titre' => 'Title',
        'Titre vide — aucun critère mesurable' => 'Empty title — no measurable criteria',
        'Contient un chiffre (format liste ou donnée concrète)' => 'Contains a number (list format or concrete data)',
        'Aucun chiffre — envisagez un format « N méthodes… »' => 'No number — consider an "N methods…" format',
        'Aucun mot à impact détecté' => 'No power words detected',
        'Séparateur et formulation interrogative' => 'Separator and question phrasing',
        'Séparateur présent (deux-points, tiret ou barre)' => 'Separator present (colon, dash or pipe)',
        'Formulation interrogative' => 'Question phrasing',
        'Ni séparateur ni question — structure plate' => 'No separator or question — flat structure',
        'Ponctuation et casse correctes' => 'Correct punctuation and capitalization',
        'tout en majuscules' => 'all caps',
        "points d'exclamation multiples" => 'multiple exclamation marks',
        "tout en majuscules, points d'exclamation multiples" => 'all caps, multiple exclamation marks',
        // "Détectés : {words}" — accent-free power words matched in the (French) title,
        // single words + the combinations the title templates produce.
        'complet' => 'complete',
        'gratuit' => 'free',
        'rapide' => 'fast',
        'essentiel' => 'essential',
        'meilleur' => 'best',
        'eprouve' => 'proven',
        'concret' => 'concrete',
        'pratique' => 'practical',
        'efficace' => 'effective',
        'strategie' => 'strategy',
        'methode' => 'method',
        'astuce' => 'tips',
        'erreur' => 'mistakes',
        'eviter' => 'avoid',
        'reussir' => 'succeed',
        'ameliorer' => 'improve',
        'augmenter' => 'increase',
        'debutant' => 'beginner',
        'etape' => 'step',
        'exemple' => 'example',
        'comparatif' => 'comparison',
        'guide, complet' => 'guide, complete',
        'guide, pratique, etape' => 'guide, practical, step',
        'methode, method' => 'method',
        'eprouve, methode, method' => 'proven, method',

        // ── SeoRecommendations catalog ───────────────────────────────────
        'facile' => 'easy',
        'moyenne' => 'medium',
        'Balise <title>' => '<title> tag',
        "Le title est le signal on-page le plus fort pour comprendre le sujet d'une page, et le texte cliquable affiché dans les résultats de recherche." => "The title is the strongest on-page signal for understanding a page's topic, and the clickable text shown in search results.",
        'Influence directement le positionnement et le taux de clic depuis la SERP.' => 'Directly influences rankings and click-through rate from the SERP.',
        'Rédigez un title unique de 50 à 60 caractères, plaçant le mot-clé principal en début.' => 'Write a unique title of 50 to 60 characters, with the main keyword near the start.',
        '<title>Accueil</title>' => '<title>Home</title>',
        '<title>Création de sites web à Marrakech | CodeSommet</title>' => '<title>Website Design in Marrakech | CodeSommet</title>',
        'Méta description' => 'Meta description',
        "Google l'utilise fréquemment comme extrait sous le lien. Elle n'est pas un facteur de classement direct, mais un argumentaire de clic." => "Google often uses it as the snippet below the link. It is not a direct ranking factor, but it is a pitch for the click.",
        'Agit sur le taux de clic ; une description absente laisse Google composer un extrait arbitraire.' => 'Affects click-through rate; a missing description lets Google compose an arbitrary snippet.',
        "Rédigez 120 à 160 caractères décrivant précisément le contenu, avec un appel à l'action." => 'Write 120 to 160 characters that accurately describe the content, with a call to action.',
        '<meta name="description" content="Bienvenue sur notre site">' => '<meta name="description" content="Welcome to our website">',
        '<meta name="description" content="Agence web à Marrakech spécialisée en sites vitrines et e-commerce. Devis gratuit sous 24 h.">' => '<meta name="description" content="Web agency in Marrakech specializing in business websites and e-commerce. Free quote within 24 hours.">',
        'Titre H1' => 'H1 heading',
        "Le H1 énonce le sujet principal de la page pour les moteurs comme pour les lecteurs d'écran, qui l'utilisent pour naviguer." => 'The H1 states the main topic of the page for search engines and for screen readers, which use it to navigate.',
        'Renforce la pertinence thématique ; son absence prive la page de son signal de hiérarchie le plus clair.' => 'Reinforces topical relevance; without it the page loses its clearest hierarchy signal.',
        'Placez exactement un H1 par page, distinct du title mais cohérent avec lui.' => 'Use exactly one H1 per page, distinct from the title but consistent with it.',
        '<div class="titre-geant">Nos services</div>' => '<div class="titre-geant">Our services</div>',
        '<h1>Création de sites web sur mesure</h1>' => '<h1>Custom website design</h1>',
        'Viewport mobile' => 'Mobile viewport',
        'Sans viewport, un mobile rend la page à une largeur de bureau puis la réduit : texte minuscule et zoom obligatoire.' => 'Without a viewport, a phone renders the page at desktop width and then shrinks it: tiny text and forced zooming.',
        "Google indexe en mobile-first : une page non adaptée est pénalisée sur l'ensemble des requêtes." => 'Google uses mobile-first indexing: a page that is not mobile-friendly is penalized across all queries.',
        'Ajoutez la balise viewport dans le <head>, sans désactiver le zoom.' => 'Add the viewport tag in the <head>, without disabling zoom.',
        'URL canonique' => 'Canonical URL',
        "La canonical indique quelle version fait autorité lorsqu'un même contenu est accessible via plusieurs URL (paramètres, HTTP/HTTPS, avec ou sans www)." => 'The canonical indicates which version is authoritative when the same content is reachable at several URLs (parameters, HTTP/HTTPS, with or without www).',
        'Évite la dilution du contenu dupliqué et concentre le signal des liens sur une seule URL.' => 'Prevents duplicate-content dilution and consolidates link signals on a single URL.',
        'Ajoutez une canonical absolue et auto-référente sur chaque page indexable.' => 'Add an absolute, self-referencing canonical to every indexable page.',
        'Balises Open Graph' => 'Open Graph tags',
        "Open Graph contrôle le titre, la description et l'image affichés lorsqu'un lien est partagé sur les réseaux sociaux et messageries." => 'Open Graph controls the title, description and image shown when a link is shared on social networks and messaging apps.',
        'Pas de facteur de classement direct, mais un partage sans aperçu visuel obtient nettement moins de clics.' => 'Not a direct ranking factor, but a share without a visual preview gets far fewer clicks.',
        'Déclarez au minimum og:title, og:description, og:image (1200×630) et og:url.' => 'Declare at least og:title, og:description, og:image (1200×630) and og:url.',
        '<!-- aucune balise og: -->' => '<!-- no og: tags -->',
        '<meta property="og:title" content="Création de sites web"><meta property="og:image" content="https://codesommet.com/og.jpg">' => '<meta property="og:title" content="Website design"><meta property="og:image" content="https://codesommet.com/og.jpg">',
        'Texte alternatif des images' => 'Image alt text',
        "L'attribut alt décrit l'image aux lecteurs d'écran et aux moteurs, qui ne peuvent pas interpréter le visuel." => 'The alt attribute describes the image to screen readers and search engines, which cannot interpret the visual.',
        "Conditionne l'accessibilité (WCAG 1.1.1) et le référencement dans Google Images." => 'Required for accessibility (WCAG 1.1.1) and for ranking in Google Images.',
        "Décrivez la fonction de l'image. Pour une image purement décorative, utilisez alt=\"\" — c'est la déclaration correcte, pas une omission." => 'Describe the purpose of the image. For a purely decorative image, use alt="" — that is the correct declaration, not an omission.',
        "<img src=\"equipe.jpg\" alt=\"L'équipe CodeSommet réunie en atelier\"> et <img src=\"separateur.png\" alt=\"\">" => '<img src="equipe.jpg" alt="The CodeSommet team together in a workshop"> and <img src="separateur.png" alt="">',
        'données structurées' => 'structured data',
        'Données structurées (Schema.org)' => 'Structured data (Schema.org)',
        'Les données structurées expliquent explicitement à Google la nature du contenu : article, produit, entreprise locale, FAQ.' => 'Structured data explicitly tells Google what the content is: article, product, local business, FAQ.',
        "Condition d'éligibilité aux résultats enrichis (étoiles, prix, FAQ dépliables), qui augmentent nettement la visibilité." => 'A prerequisite for rich results (stars, prices, expandable FAQs), which significantly increase visibility.',
        'Ajoutez un bloc JSON-LD dans le <head>, format recommandé par Google, puis validez-le avec le test des résultats enrichis.' => "Add a JSON-LD block in the <head>, Google's recommended format, then validate it with the Rich Results Test.",
        '<!-- aucune donnée structurée -->' => '<!-- no structured data -->',
        'Fichier robots.txt' => 'robots.txt file',
        "robots.txt indique aux robots ce qu'ils peuvent explorer et où trouver le sitemap." => 'robots.txt tells crawlers what they may crawl and where to find the sitemap.',
        "Un fichier mal configuré peut désindexer un site entier ; son absence gaspille le budget d'exploration." => 'A misconfigured file can deindex an entire site; a missing one wastes crawl budget.',
        "Publiez /robots.txt et déclarez-y l'URL du sitemap." => 'Publish /robots.txt and declare the sitemap URL in it.',
        'Sitemap XML' => 'XML sitemap',
        'Le sitemap liste les URL à indexer, ce qui accélère la découverte des pages profondes ou peu liées.' => 'The sitemap lists the URLs to index, which speeds up discovery of deep or poorly linked pages.',
        "Améliore la couverture d'indexation, en particulier sur les sites volumineux ou récents." => 'Improves index coverage, especially on large or new sites.',
        'Générez /sitemap.xml, déclarez-le dans robots.txt et soumettez-le dans la Search Console.' => 'Generate /sitemap.xml, declare it in robots.txt and submit it in Search Console.',
        '<!-- aucun sitemap -->' => '<!-- no sitemap -->',
        'HTTPS chiffre les échanges et constitue un signal de classement confirmé par Google depuis 2014.' => 'HTTPS encrypts traffic and has been a ranking signal confirmed by Google since 2014.',
        'Les navigateurs signalent « Non sécurisé » sur les pages HTTP, ce qui nuit fortement à la confiance.' => 'Browsers flag HTTP pages as "Not secure", which seriously hurts trust.',
        'Installez un certificat TLS et redirigez tout le trafic HTTP vers HTTPS en 301.' => 'Install a TLS certificate and 301-redirect all HTTP traffic to HTTPS.',
        'http:// accessible sans redirection' => 'http:// reachable without a redirect',
        'http://exemple.com → 301 → https://exemple.com' => 'http://example.com → 301 → https://example.com',
        'Attribut lang' => 'lang attribute',
        "L'attribut lang sur <html> indique la langue du contenu aux moteurs et aux synthèses vocales." => 'The lang attribute on <html> tells search engines and text-to-speech tools the language of the content.',
        "Améliore le ciblage linguistique et l'accessibilité (WCAG 3.1.1)." => 'Improves language targeting and accessibility (WCAG 3.1.1).',
        'Déclarez la langue, et la région si le ciblage le justifie.' => 'Declare the language, and the region if your targeting calls for it.',
        'Poids de la page' => 'Page weight',
        'Un HTML volumineux retarde le premier rendu, surtout sur réseau mobile.' => 'Heavy HTML delays the first render, especially on mobile networks.',
        "Dégrade le LCP, l'un des trois Core Web Vitals pris en compte par Google." => 'Hurts LCP, one of the three Core Web Vitals used by Google.',
        'Activez la compression, supprimez le CSS/JS inutilisé et différez le non critique.' => 'Enable compression, remove unused CSS/JS and defer non-critical resources.',
        'HTML de 800 Ko avec styles inline' => '800 KB of HTML with inline styles',
        'HTML sous 100 Ko, compressé en gzip ou brotli' => 'HTML under 100 KB, compressed with gzip or brotli',

        // ── ScoringEngine ────────────────────────────────────────────────
        'Pourcentage des points réellement atteignables. Résultat reproductible pour un même contenu.' => 'Percentage of the points actually achievable. Reproducible result for the same content.',

        // ── Analysis pipeline notes ──────────────────────────────────────
        "Le contraste des couleurs et l'ordre de tabulation nécessitent un moteur de rendu et ne sont pas évalués ici." => 'Color contrast and tab order require a rendering engine and are not evaluated here.',
        'Analyse fondée sur le balisage : les tailles réelles des fichiers ne sont pas téléchargées, afin de ne pas multiplier les requêtes sortantes.' => 'Markup-based analysis: actual file sizes are not downloaded, to avoid multiplying outgoing requests.',
        "Le téléchargement force `identity` (protection anti-bombe de compression) : la capacité de compression du serveur n'est pas mesurée ici." => "The download forces `identity` encoding (compression-bomb protection): the server's compression support is not measured here.",
        "Le HTML renvoyé par le serveur contient déjà le contenu : le rendu navigateur n'apporterait rien." => 'The HTML returned by the server already contains the content: browser rendering would add nothing.',
        "Cette page semble rendue côté client, mais Playwright/Chromium n'est pas installé sur ce serveur. L'analyse porte donc sur le HTML brut, qui sous-estime la page réellement indexée par Google." => 'This page appears to be rendered client-side, but Playwright/Chromium is not installed on this server. The analysis therefore covers the raw HTML, which underestimates the page Google actually indexes.',
        'Le rendu navigateur a échoué ou dépassé le délai. Les résultats portent sur le HTML brut.' => 'Browser rendering failed or timed out. The results are based on the raw HTML.',
        "Mesures issues d'un rendu de laboratoire sur ce serveur. Elles ne remplacent pas les données terrain (CrUX) qui reflètent l'expérience réelle des utilisateurs." => 'Measurements from a lab render on this server. They do not replace field data (CrUX), which reflects the real user experience.',
        'Le rendu navigateur est désactivé par configuration (HEADLESS_RENDERING=false).' => 'Browser rendering is disabled by configuration (HEADLESS_RENDERING=false).',
        'La fonction PHP proc_open est désactivée sur cet hébergement : aucun processus externe ne peut être lancé. Configuration courante en mutualisé.' => 'The PHP proc_open function is disabled on this hosting: no external process can be launched. This is a common setup on shared hosting.',
        'Le script de rendu resources/js/render-page.cjs est absent du déploiement.' => 'The rendering script resources/js/render-page.cjs is missing from the deployment.',
        "Playwright n'est pas installé (node_modules absent du déploiement)." => 'Playwright is not installed (node_modules missing from the deployment).',
        'Aucun binaire Chromium trouvé. Il pèse environ 2,8 Go, ce qui dépasse le quota disque de la plupart des hébergements mutualisés.' => 'No Chromium binary found. It takes about 2.8 GB, which exceeds the disk quota of most shared hosting plans.',
        'Le rendu navigateur est disponible.' => 'Browser rendering is available.',

        // ── Crawl visualizer (pages + robots.txt) ────────────────────────
        'Bloquée par robots.txt' => 'Blocked by robots.txt',
        'URL refusée' => 'URL rejected',
        'Délai dépassé' => 'Timed out',
        'Inaccessible' => 'Unreachable',
        'Balise meta robots noindex' => 'Meta robots noindex tag',
        'Aucun groupe « User-agent: * » : les robots non listés peuvent tout explorer.' => 'No "User-agent: *" group: crawlers that are not listed can crawl everything.',
        'Saisissez une URL valide commençant par http:// ou https://.' => 'Enter a valid URL starting with http:// or https://.',
        'Action inconnue.' => 'Unknown action.',
        "Cette URL ne peut pas être explorée. Indiquez l'adresse publique d'un site web." => 'This URL cannot be crawled. Enter the public address of a website.',
        "L'exploration a échoué. Réessayez dans un instant." => 'The crawl failed. Please try again in a moment.',
        'Toutes les URL doivent appartenir au site exploré.' => 'All URLs must belong to the crawled site.',

        // ── Tools v2 envelope ────────────────────────────────────────────
        'Outil introuvable.' => 'Tool not found.',
        "Cette URL ne peut pas être analysée. Indiquez l'adresse publique d'un site web." => 'This URL cannot be analyzed. Enter the public address of a website.',
        "L'analyse a échoué. Vérifiez l'URL et réessayez dans un instant." => 'The analysis failed. Check the URL and try again in a moment.',

        // ── Landing page generator: default solution sentence ────────────
        "Notre plateforme automatise votre flux de travail pour que vous puissiez vous concentrer sur l'essentiel." => 'Our platform automates your workflow so you can focus on what matters.',
    ];

    $patterns = [
        // ── SEO foundations score (SeoFoundationsTool) ───────────────────
        'Le serveur répond par une erreur (HTTP {code})' => 'The server responds with an error (HTTP {code})',
        'Le domaine répond, mais refuse notre robot (HTTP {code})' => 'The domain responds but refuses our bot (HTTP {code})',
        "La page d'accueil renvoie une erreur (HTTP {code})" => 'The homepage returns an error (HTTP {code})',
        'Le domaine répond (HTTP {code})' => 'The domain responds (HTTP {code})',
        'Le certificat SSL expire dans {n} jours' => 'The SSL certificate expires in {n} days',
        "Certificat SSL valide jusqu'au {date}" => 'SSL certificate valid until {date}',
        'Le certificat SSL a expiré le {date}' => 'The SSL certificate expired on {date}',
        'La version {host} existe mais ne fonctionne pas en HTTPS' => 'The {host} version exists but does not work over HTTPS',

        // ── Heading analyzer ─────────────────────────────────────────────
        'Plusieurs H1 détectés ({n}). Un seul H1 par page.' => 'Multiple H1s detected ({n}). Use only one H1 per page.',
        'Rupture de hiérarchie : H{from} → H{to} (niveau H{skipped} sauté) avant « {text} »' => 'Hierarchy break: H{from} → H{to} (level H{skipped} skipped) before "{text}"',

        // ── Canonical checker ────────────────────────────────────────────
        'Plusieurs balises canonical ({n}) — Google risque de toutes les ignorer' => 'Multiple canonical tags ({n}) — Google may ignore all of them',
        'Canonical inter-domaine détectée : {url}' => 'Cross-domain canonical detected: {url}',

        // ── Image alt analyzer ───────────────────────────────────────────
        "{n} image(s) sans attribut alt — un lecteur d'écran annoncera le nom du fichier" => '{n} image(s) without an alt attribute — a screen reader will announce the file name',

        // ── Domain authority checker ─────────────────────────────────────
        'Spam Score élevé ({n}%) — audit du profil de liens recommandé.' => 'High Spam Score ({n}%) — a link profile audit is recommended.',
        "{metric} {value}/10, ramené sur 100 pour l'affichage. Métrique propre à ce fournisseur : ce n'est pas le Domain Authority de Moz." => "{metric} {value}/10, scaled to 100 for display. Provider-specific metric: this is not Moz's Domain Authority.",
        '{metric}, échelle 0-100, fournie par {source}.' => '{metric}, 0-100 scale, provided by {source}.',

        // ── Mobile-friendly test ─────────────────────────────────────────
        'Viewport correctement configuré : {content}' => 'Viewport correctly configured: {content}',
        'Viewport présent mais sans width=device-width : {content}' => 'Viewport present but without width=device-width: {content}',
        'Aucune media query inline ; {n} feuille(s) CSS externe(s) non analysée(s)' => 'No inline media queries; {n} external CSS stylesheet(s) not analyzed',
        '{n} taille(s) inline détectée(s), toutes ≥ 12px' => '{n} inline font size(s) detected, all ≥ 12px',
        '{n} taille(s) de police inférieure(s) à 12px — difficilement lisibles sur mobile' => '{n} font size(s) below 12px — hard to read on mobile',
        '{n} élément(s) interactif(s) inline vérifié(s), tous ≥ 44px' => '{n} inline interactive element(s) checked, all ≥ 44px',
        '{n} élément(s) interactif(s) sous 44px — cible tactile trop petite (recommandation Google)' => '{n} interactive element(s) under 44px — tap target too small (Google recommendation)',

        // ── Core Web Vitals (value and unit are glued: "2600ms", "0.12") ─
        '{label} ({metric}) : {value} — au-delà du seuil de {poor}' => '{label} ({metric}): {value} — above the {poor} threshold',
        '{label} ({metric}) : {value} — à améliorer (cible < {good})' => '{label} ({metric}): {value} — needs improvement (target < {good})',

        // ── Page speed fallback (static HTML hints) ──────────────────────
        'Page volumineuse : {n} Ko de HTML' => 'Large page: {n} KB of HTML',
        '{n} balises <script> — envisagez un regroupement' => '{n} <script> tags — consider bundling them',
        '{n} image(s) sans width/height — risque de décalage (CLS)' => '{n} image(s) without width/height — layout shift risk (CLS)',
        '{n} Ko' => '{n} KB',

        // ── Blog title generator templates ({topic} = user input, ucwords) ─
        '{n} méthodes éprouvées pour {topic} (qui fonctionnent vraiment)' => '{n} proven methods for {topic} (that actually work)',
        'Comment {topic} : le guide complet pour débuter' => "How to {topic}: the complete beginner's guide",
        'La stratégie {topic} qui a doublé nos résultats' => 'The {topic} strategy that doubled our results',
        "{topic} : tout ce qu'il faut savoir avant de se lancer" => '{topic}: everything you need to know before getting started',
        'Pourquoi la plupart échouent avec {topic} (et comment y remédier)' => 'Why most people fail at {topic} (and how to fix it)',
        'Le secret de {topic} que les experts ne partagent pas' => "The {topic} secret experts won't share",
        '{n} erreurs de {topic} que vous commettez sans le savoir' => "{n} {topic} mistakes you're making without realizing it",
        '{topic} en toute simplicité : une méthode pas à pas' => '{topic} made simple: a step-by-step method',
        'Arrêtez de mal aborder {topic} — voici la bonne approche' => "Stop approaching {topic} the wrong way — here's the right approach",
        '{topic} : le guide pratique, étape par étape' => '{topic}: the practical step-by-step guide',

        // ── TitleScorer ──────────────────────────────────────────────────
        '{n} caractères — dans la plage optimale (50-60)' => '{n} characters — within the optimal range (50-60)',
        "{n} caractères — un peu court, la SERP tolère jusqu'à 60" => '{n} characters — a bit short, the SERP allows up to 60',
        '{n} caractères — risque de troncature dans les résultats' => '{n} characters — may be truncated in search results',
        '{n} caractères — sera tronqué par Google' => '{n} characters — will be truncated by Google',
        '{n} caractères — trop court pour être descriptif' => '{n} characters — too short to be descriptive',
        'Détectés : {words}' => 'Detected: {words}',
        '{n} mots — structure lisible' => '{n} words — readable structure',
        '{n} mots — acceptable' => '{n} words — acceptable',
        '{n} mots — hors de la plage lisible (6-12)' => '{n} words — outside the readable range (6-12)',
        'Pénalité : {notes}' => 'Penalty: {notes}',

        // ── Crawl visualizer ─────────────────────────────────────────────
        'Redirection {code}' => 'Redirect {code}',
        'Code HTTP {code}' => 'HTTP status {code}',
        'Pas une page HTML ({type})' => 'Not an HTML page ({type})',
        'Canonique vers {url}' => 'Canonical points to {url}',
        'Envoyez entre 1 et {n} URL par requête.' => 'Send between 1 and {n} URLs per request.',

        // ── robots.txt parser (RobotsRules) ──────────────────────────────
        'Ligne {n} : « {line} » ignorée (pas de « : »).' => 'Line {n}: "{line}" ignored (no ":").',
        "Ligne {n} : l'URL de sitemap doit être absolue." => 'Line {n}: the sitemap URL must be absolute.',
        'Ligne {n} : « {field} » apparaît avant tout User-agent et sera ignoré.' => 'Line {n}: "{field}" appears before any User-agent and will be ignored.',
        'Ligne {n} : le motif « {value} » devrait commencer par « / » (il ne correspondra à aucune URL).' => 'Line {n}: the pattern "{value}" should start with "/" (it will not match any URL).',
        "Ligne {n} : « Allow: » vide n'a aucun effet." => 'Line {n}: an empty "Allow:" has no effect.',
        'Ligne {n} : Crawl-delay est ignoré par Google (pris en compte par Bing et Yandex).' => 'Line {n}: Crawl-delay is ignored by Google (supported by Bing and Yandex).',
        "Ligne {n} : « {field} » n'est pas une directive standard et sera ignorée par la plupart des robots." => 'Line {n}: "{field}" is not a standard directive and will be ignored by most crawlers.',
        'Ligne {n} : directive inconnue « {field} ».' => 'Line {n}: unknown directive "{field}".',
        'Le groupe « {agents} » ne contient aucune règle : tout lui est permis.' => 'The group "{agents}" contains no rules: everything is allowed for it.',
    ];

    // Whole generated documents (chatbot JSON, landing page Markdown).
    $patterns[$chatbotJson($chatbotFr, false)] = $chatbotJson($chatbotEn, false);
    $patterns[$chatbotJson($chatbotFr, true)] = $chatbotJson($chatbotEn, true);
    $patterns[$landingFr] = $landingEn;

    return [
        'exact' => $exact + $chatbotParts + $landingLines,
        'patterns' => $patterns + $chatbotPatterns + $landingLinePatterns,
    ];
})();
