<?php

namespace Database\Seeders;

use App\Support\Localizer;
use Database\Seeders\Concerns\SyncsBlogArticles;
use Illuminate\Database\Seeder;

/**
 * Traductions des articles du blog (décembre 2026) : version anglaise des 7 articles
 * français et version française de l'article anglais « vet-morocco-tour-companies ».
 *
 * Chaque entrée porte 'language' et 'translation_of' (slug de l'article d'origine) :
 * les deux versions partagent un translation_group (hreflang réciproques). Une
 * traduction n'est créée que si l'article d'origine existe ; image, catégorie,
 * auteur et date de publication manquants sont repris de l'original.
 *
 * Les liens internes sont des chemins internes ($r) : localize_links() les sert
 * en /en/… sur la version anglaise. Les liens vers un autre article visent le
 * slug de la traduction dans la même langue.
 *   php artisan db:seed --class=BlogTranslationsSeeder
 */
class BlogTranslationsSeeder extends Seeder
{
    use SyncsBlogArticles;

    protected function articles(): array
    {
        // Chemin INTERNE (/tools/x, /services/x…) et non le slug public de la langue
        // courante : localize_links() le sert ensuite en /en/… ou en slug FR selon la page.
        $r = function (string $name, ?string $slug = null): string {
            $path = $slug === null ? route($name, [], false) : route($name, $slug, false);
            if ($path === '/en' || str_starts_with($path, '/en/')) {
                $path = substr($path, 3) ?: '/';
            }

            return Localizer::fromFr($path) ?? $path;
        };

        return array_merge(
            $this->guides($r),
            $this->industryArticles($r),
            $this->vetMoroccoFr(),
        );
    }

    private function guides(callable $r): array
    {
        return [
            // ───────────────────────────────────────────── 1. WEBSITE COST IN MOROCCO (EN)
            [
                'slug'             => 'how-much-does-a-website-cost-in-morocco',
                'language'         => 'en',
                'translation_of'   => 'prix-site-web-maroc-combien-coute-la-creation-d-un-site-internet',
                'title'            => 'How much does a website cost in Morocco? A complete pricing guide',
                'meta_title'       => 'How Much Does a Website Cost in Morocco?',
                'meta_description' => 'Brochure site, online store or custom platform: what drives the cost of a website in Morocco, the yearly costs, realistic timelines and questions to ask.',
                'excerpt'          => 'Why can two quotes for "a website" differ by a factor of several? Here are the factors that set the price of building a website in Morocco, the recurring costs to plan for and the questions to ask before you sign.',
                'featured_image'             => 'blog/prix-site-web-maroc-cout-creation-site-internet.webp',
                'featured_image_alt'         => 'Miniature house, shop and tower with price tags, in front of a quote, a calculator and coins',
                'featured_image_caption'     => 'Brochure website, online store or custom platform: each type of site has its own pricing structure.',
                'featured_image_description' => ' 3D illustration on a floating island: a small house (brochure website), a shop with Moroccan zellige tiles (e-commerce website) and a multi-storey glass tower (custom web platform), each topped with a price tag. In the foreground, a quote with checkboxes, coins and a calculator; icons link the buildings to the domain name, hosting, maintenance, SEO and timeline.',
                'tags'             => ['Website cost', 'Morocco', 'Brochure website', 'Quote'],
                'content'          => <<<HTML
<blockquote><p><strong>In short:</strong> there is no single price for a website in Morocco. The cost depends on three factors: what the site has to do (present, sell or manage), how much custom work it needs (design, features, integrations) and the support included (content, SEO, training, maintenance). A brochure website is the most affordable, an online store costs more, and a platform is priced feature by feature. Also budget every year for the domain name, hosting and maintenance.</p></blockquote>

<p>"How much does a website cost in Morocco?" is often the first question a business asks before contacting an agency. The honest answer is that there is no single price: a five-page brochure site, an online store and a business platform need neither the same work, nor the same skills, nor the same maintenance. This guide explains what really changes the price of building a website in Morocco, so you can compare quotes on solid ground.</p>

<h2>Why there is no single price</h2>
<p>The price of a website depends on three things: what the site has to do (present, sell, manage), how much custom work it requires (design, features, integrations) and the support included (content, search engine optimisation, training, maintenance). Two very different quotes for "a website" often describe two different projects. Before comparing amounts, compare the scope.</p>

<h2>The three types of website compared</h2>
<table>
<thead>
<tr><th>Type of website</th><th>Goal</th><th>What changes the price</th><th>Indicative timeline</th></tr>
</thead>
<tbody>
<tr><td>Brochure website</td><td>Generate calls, quote requests and visits</td><td>Number of pages, languages, design, copywriting</td><td>2 to 5 days once the content is approved</td></tr>
<tr><td>E-commerce website</td><td>Sell online</td><td>Catalogue, payment, delivery, stock integrations</td><td>In stages, depending on the catalogue and payments</td></tr>
<tr><td>Custom platform</td><td>Run a business process or an online service</td><td>User roles, business rules, integrations, security</td><td>An MVP in a few weeks, then iterations</td></tr>
</tbody>
</table>

<h2>Cost of a brochure website in Morocco: what changes it</h2>
<p>A brochure website presents your company, your services and your contact details in order to generate calls, quote requests or visits. It is the most affordable type of website, but its price varies with:</p>
<ul>
<li><strong>the number of pages</strong> and of different page templates (home, services, portfolio, contact…);</li>
<li><strong>the number of languages</strong>: French, Arabic, English, sometimes Spanish for northern Morocco;</li>
<li><strong>the design</strong>: adapting a template or creating a custom mock-up;</li>
<li><strong>the content</strong>: supplied by you or written by the agency, with or without photos;</li>
<li><strong>the features</strong>: quote form, appointment booking, WhatsApp button, blog.</li>
</ul>
<p>A well-built brochure website can be delivered in 2 to 5 days once the scope and content are approved. It is often the best starting point: it can later grow into online sales or a customer area. The <a href="{$r('case-study', 'akoubri')}">brochure website of the Akoubri practice in Marrakech</a> is one example: portfolio, renderings, journal and online quote request.</p>

<h2>Cost of an e-commerce website: the items to budget for</h2>
<p>An online store costs significantly more than a brochure website, because it manages a catalogue, payments, orders and stock. The items that weigh the most are:</p>
<ul>
<li>the size of the catalogue, product variants (sizes, colours) and product import;</li>
<li>payment methods: card payment through your Moroccan bank, cash on delivery, international solutions;</li>
<li>delivery: zones, fees per city, connection with your logistics partners;</li>
<li>sales features: discount codes, customer accounts, abandoned cart reminders;</li>
<li>integrations: stock, invoicing or CRM software.</li>
</ul>
<p>The choice of solution matters too: a subscription platform, an open-source CMS with extensions or <a href="{$r('service', 'ecommerce-website-development')}">custom e-commerce website development</a> do not have the same cost structure. We detail these options in our <a href="{$r('blog.show', 'ecommerce-in-morocco-guide-to-launching-an-online-store')}">guide to e-commerce in Morocco</a>, and the <a href="{$r('case-study', 'glamworlds')}">GlamWorlds store</a> case study shows what an SEO-optimised Shopify store involves.</p>

<h2>Custom platforms and web applications: a budget built feature by feature</h2>
<p>For a customer portal, a booking tool, a CRM adapted to your processes or a SaaS platform, the price is built feature by feature: number of user roles, business rules, dashboards, integrations with other software, security requirements. Good practice is to launch a first version limited to the essentials (the MVP), then enrich it. Our article <a href="{$r('blog.show', 'build-a-saas-platform-mvp-multi-tenancy-billing-where-to-start')}">building a SaaS platform: where to start</a> explains this approach.</p>

<h2>Recurring costs: domain name, hosting, maintenance</h2>
<p>The build price is not the only budget to plan. Every year, allow for:</p>
<ul>
<li><strong>the domain name</strong> (.ma, .com or both): .ma names are managed by the ANRT and registered through an accredited registrar. Once the domain is live, a <a href="{$r('tool', 'domain-health-checker')}">domain health check</a> reviews its DNS, SSL certificate and email configuration in a single report;</li>
<li><strong>hosting</strong>, whose level depends on traffic and the type of site;</li>
<li><strong>maintenance</strong>: security updates, backups, fixes and small improvements;</li>
<li>for an e-commerce website, <strong>payment fees</strong> charged by the bank or the payment provider.</li>
</ul>
<p>Always ask for these recurring costs to appear clearly in the quote, separately from the build price.</p>

<h2>Search engine optimisation (SEO): included, optional or separate?</h2>
<p>A website that is not visible on Google generates few leads. Check what the quote includes: a clean technical foundation (speed, structure, tags) should be part of any website build. Keyword research, content and local SEO, on the other hand, are a service in their own right, usually carried out over time. If visibility is your priority, have the website and <a href="{$r('service', 'seo-maroc')}">SEO support in Morocco</a> quoted together, so the site structure serves your search goals from day one.</p>

<h2>Build timelines: what is realistic</h2>
<p>The timeline depends on the type of site and how quickly feedback flows. A brochure website can go live in 2 to 5 days once the content is available; an online store or a custom platform is planned in stages, with intermediate approvals. What delays a project most often is not development, but waiting for content (copy, photos, logo) and approvals.</p>

<h2>Does the price change from one city to another?</h2>
<p>Very little. The cost of a website depends on its scope, not on the company's address: projects are now run remotely, with video check-ins and meetings when useful. We work with businesses all over Morocco, including for a <a href="{$r('location', 'casablanca')}">website in Casablanca</a>, a <a href="{$r('location', 'rabat')}">website in Rabat</a>, a <a href="{$r('location', 'marrakech')}">web project in Marrakech</a>, in <a href="{$r('location', 'tangier')}">Tangier</a> or in <a href="{$r('location', 'agadir')}">Agadir</a>. What changes from city to city is mainly the local keywords to target for SEO.</p>

<h2>What a professional website should include</h2>
<ul>
<li>fast, readable display on mobile, where most visits happen (a <a href="{$r('tool', 'page-speed-analyzer')}">page speed test</a> checks it in a minute);</li>
<li>pages that answer your customers' questions, with clear calls to action;</li>
<li>a legal notice, a privacy policy and, in Morocco, compliance with Law 09-08 on personal data;</li>
<li>a valid SSL certificate (HTTPS), to <a href="{$r('tool', 'ssl-certificate-checker')}">check regularly</a>, and regular backups;</li>
<li>an analytics tool to track visits and enquiries;</li>
<li>an admin area so you can update your content without depending on the agency.</li>
</ul>

<h2>Questions to ask an agency before requesting a quote</h2>
<ol>
<li>Can you show me websites similar to mine that are live today?</li>
<li>What is included in the price, and what is optional?</li>
<li>How many revision rounds are planned before launch?</li>
<li>What are the recurring costs (hosting, maintenance, domain name)?</li>
<li>Will I be able to edit my content myself?</li>
<li>What is the schedule, and what is the payment plan?</li>
<li>Who will work on my project and how will we communicate?</li>
</ol>
<p>Be wary of promises of first place on Google and of very low prices with no breakdown of the scope: they often hide deferred costs or a website that is hard to evolve.</p>

<h2>Get an accurate price for your project</h2>
<p>The most reliable way to know the price of your website is to describe your project: goals, pages, features, languages and target date. CodeSommet uses custom pricing: you receive a <a href="{$r('get-quote')}">detailed quote within 24 hours</a>, with no commitment. To discover our approach to <a href="{$r('home')}">website development in Morocco</a>, also see our <a href="{$r('our-work')}">case studies</a>.</p>

<h2>Frequently asked questions</h2>
<h3>How much does a website cost in Morocco?</h3>
<p>There is no single price: the cost depends on the type of site (brochure, e-commerce, platform), the share of custom work and the support included. A brochure website is the most affordable, an online store costs significantly more, and a platform is priced by features. A detailed, item-by-item quote is the only way to get a reliable figure.</p>
<h3>How long does it take to build a brochure website?</h3>
<p>A brochure website can go live in 2 to 5 days once the scope and content (copy, photos, logo) are approved. An online store or a custom platform is planned in stages, with intermediate approvals.</p>
<h3>What costs should I plan for every year?</h3>
<p>Domain name renewal, hosting, maintenance (security updates, backups, fixes) and, for an online store, the payment fees charged by the bank or the payment provider.</p>
<h3>Is SEO included in the price of a website?</h3>
<p>A clean technical foundation (speed, structure, tags) should be included in any build. Keyword research, content and local SEO are a separate service carried out over time, to be quoted with the website if visibility is a priority.</p>
<h3>Do I need a .ma domain name?</h3>
<p>It is not mandatory, but .ma clearly signals a Moroccan business. It is registered through a registrar accredited by the ANRT. Many businesses register both the .ma and the .com to protect their brand.</p>
HTML,
            ],

            // ───────────────────────────────────────────── 2. E-COMMERCE IN MOROCCO (EN)
            [
                'slug'             => 'ecommerce-in-morocco-guide-to-launching-an-online-store',
                'language'         => 'en',
                'translation_of'   => 'e-commerce-maroc-guide-lancer-boutique-en-ligne',
                'title'            => 'E-commerce in Morocco: the guide to launching an online store',
                'meta_title'       => 'E-commerce in Morocco: Launch an Online Store',
                'meta_description' => 'Legal status, card payment or cash on delivery, logistics, trust, platform: the steps to launch an online store in Morocco without costly mistakes.',
                'excerpt'          => 'Selling online in Morocco means settling five topics before the design even starts: legal status, payment, delivery, buyer trust and the choice of platform. Here is the guide to launching your store on solid foundations.',
                'featured_image'             => 'blog/e-commerce-maroc-lancer-boutique-en-ligne.webp',
                'featured_image_alt'         => 'Miniature Moroccan shop on a smartphone, payment icons and a scooter courier heading to several cities',
                'featured_image_caption'     => 'An online store in Morocco: card payment or cash on delivery, delivery to several cities, trust from the very first visit.',
                'featured_image_description' => '3D illustration of a traditional Moroccan shop (horseshoe arch door, zellige tiles, striped awning) standing on a smartphone. Around it float a shopping basket, a bank card, a banknote (cash on delivery), a padlock with a shield and a checklist. Parcels leave the shop and a scooter courier follows light trails towards houses in several cities.',
                'tags'             => ['E-commerce', 'Morocco', 'Online payment', 'Delivery'],
                'content'          => <<<HTML
<blockquote><p><strong>In short:</strong> to launch an online store in Morocco, settle these in order: the legal status (auto-entrepreneur or company, with RC and ICE numbers), payment methods (cash on delivery and bank card through a contract with your bank and the CMI), delivery and returns, trust (complete product pages, fast contact, compliance with Law 09-08), then the choice of platform. Finish with a pre-launch testing checklist.</p></blockquote>

<p>E-commerce in Morocco is growing, driven by heavy use of smartphones and social media. But an online store that really sells is more than a nicely presented catalogue: it needs a legal framework, suitable payment methods, reliable logistics and reassured buyers. This guide walks through the steps to launch an online store in Morocco, in the order the decisions need to be made.</p>

<h2>1. Choose a suitable legal status</h2>
<p>To sell online over the long term, you need a legal existence: the auto-entrepreneur status works for starting a small business, while a company (an SARL, for example) becomes necessary as soon as the business grows or you hire. Your company identifiers (RC, ICE) must appear in your legal notice and on your invoices. This framework is also a prerequisite for opening an online payment contract with your bank.</p>

<h2>2. Offer the right payment methods</h2>
<p>In Morocco, cash on delivery remains very common: it reassures buyers who do not yet trust the store. Also offering card payment reduces refused deliveries and return costs. To accept Moroccan cards, you sign a distance-selling contract with your bank, which gives you access to the CMI payment platform; the bank first checks that your website displays terms and conditions of sale, a returns policy and your legal notice. If you sell internationally, a solution such as PayPal can complement the setup depending on the target countries.</p>

<h2>3. Organise delivery and returns</h2>
<p>Delivery often makes or breaks the customer experience. Choose partners able to cover your target cities, collect cash on delivery if you offer it and send you parcel tracking. Display delivery times and fees by zone clearly, and write a simple returns policy: it is as much a selling point as an obligation.</p>

<h2>4. Build trust from the very first visit</h2>
<ul>
<li>complete product pages: real photos, dimensions, materials, availability;</li>
<li>visible contact details and fast contact, for example through WhatsApp;</li>
<li>genuine customer reviews and terms of sale that are easy to find;</li>
<li>a secure website (HTTPS) and a privacy policy compliant with Law 09-08 on personal data, overseen by the CNDP.</li>
</ul>

<h2>5. Choose the right platform</h2>
<p>There are three main options, with very different cost structures:</p>
<table>
<thead>
<tr><th>Option</th><th>Launch</th><th>Costs</th><th>What to watch in Morocco</th></tr>
</thead>
<tbody>
<tr><td>Subscription platform</td><td>Fast</td><td>Monthly subscription and paid apps</td><td>Built-in payment solutions are not always available to a Moroccan business</td></tr>
<tr><td>Open-source CMS (WooCommerce)</td><td>Medium</td><td>Free to start, then hosting, extensions, maintenance</td><td>Check local payment and delivery extensions</td></tr>
<tr><td>Custom store</td><td>In stages</td><td>Higher initial investment, no platform commission</td><td>Adapts to your rules: delivery by city, cash on delivery, trade prices</td></tr>
</tbody>
</table>
<p>The right choice depends on the size of your catalogue, your integrations and your ambitions; our article on <a href="{$r('blog.show', 'how-much-does-a-website-cost-in-morocco')}">how much a website costs in Morocco</a> details the budget impact of each option. Two concrete examples: the <a href="{$r('case-study', 'glamworlds')}">GlamWorlds Shopify store</a>, specialised in luxury sunglasses, and the <a href="{$r('case-study', 'dental-pro')}">Dental Pro e-commerce platform</a>, which brings together a catalogue, a blog and a back office for the dental sector.</p>

<h2>6. Prepare your visibility: SEO and social media</h2>
<p>Many Moroccan stores start on Instagram or Facebook. It is a good acquisition channel, but your website must also be findable on Google: structured categories and product pages, unique titles and descriptions, fast loading on mobile. Add <a href="{$r('tool', 'schema-generator')}">Product structured data</a> (price, availability, reviews) to help search engines understand your product pages. Before launch, check your website's technical foundation with our <a href="{$r('tool', 'website-analyzer')}">free SEO audit</a>, then work on your customers' searches over time with <a href="{$r('service', 'seo-maroc')}">SEO adapted to the Moroccan market</a>.</p>

<h2>7. The pre-launch checklist</h2>
<ol>
<li>Legal notice, terms of sale, returns policy and privacy policy published.</li>
<li>Payments tested in real conditions (card and cash on delivery).</li>
<li>Delivery fees and times displayed for each zone.</li>
<li>Test orders placed end to end, confirmation emails included.</li>
<li>Website checked on mobile with a <a href="{$r('tool', 'mobile-friendly-test')}">mobile-friendly test</a>, product photos run through an <a href="{$r('tool', 'image-compressor')}">image compression tool</a>, fast pages.</li>
<li>Analytics tool and conversion tracking in place.</li>
</ol>

<h2>Getting support</h2>
<p>Launching an online store in Morocco means coordinating legal, payment, logistics and technical work. Our <a href="{$r('service', 'ecommerce-website-development')}">e-commerce website development in Morocco</a> covers scoping, building the store, payment integration and pre-launch testing, for merchants in <a href="{$r('location', 'casablanca')}">Casablanca</a>, <a href="{$r('location', 'marrakech')}">Marrakech</a>, <a href="{$r('location', 'rabat')}">Rabat</a> and all over Morocco. Describe your catalogue and delivery cities to <a href="{$r('get-quote')}">receive a costed proposal</a>.</p>

<h2>Frequently asked questions</h2>
<h3>Do you need a legal status to sell online in Morocco?</h3>
<p>Yes, to sell over the long term. The auto-entrepreneur status is enough to start a small business; a company (an SARL, for example) becomes necessary as the business grows. The RC and ICE identifiers must appear in the legal notice and on invoices, and the bank requires this framework to open online payment collection.</p>
<h3>How do you accept card payments on a Moroccan online store?</h3>
<p>By signing a distance-selling contract with your bank, which gives access to the CMI payment platform. The bank first checks that the website displays terms and conditions of sale, a returns policy and a complete legal notice.</p>
<h3>Should you offer cash on delivery?</h3>
<p>In most cases, yes: it remains very common in Morocco and reassures new customers. Ideally, combine it with card payment, which reduces refused parcels and return costs.</p>
<h3>Shopify, WooCommerce or a custom store: which to choose in Morocco?</h3>
<p>A subscription platform launches quickly, but its built-in payments are not always available to a Moroccan business. WooCommerce is free to start but needs hosting and maintenance. Custom development costs more at launch but adapts to your rules (delivery by city, cash on delivery) with no platform commission.</p>
HTML,
            ],
        ];
    }

    private function industryArticles(callable $r): array
    {
        return [
            // ───────────────────────────────────────────── 3. FINTECH (EN)
            [
                'slug'             => 'fintech-website-7-elements-that-reassure-visitors',
                'language'         => 'en',
                'translation_of'   => 'site-web-fintech-7-elements-qui-rassurent-un-visiteur',
                'title'            => 'Fintech website: the 7 elements that reassure a visitor before they contact you',
                'meta_title'       => 'Fintech Website: 7 Elements That Build Trust',
                'meta_description' => 'Regulatory status, security, clear pricing, an identifiable team: the 7 elements a fintech website must show before a prospect will contact you.',
                'excerpt'          => 'In finance, a visitor will not fill in a form until they feel reassured. Here are the seven concrete elements that separate a fintech website that inspires trust from one that drives prospects away.',
                'featured_image_alt'         => 'Glowing trust tiles (padlock, shield, reviews, bank) leading to a lit-up financial office',
                'featured_image_caption'     => 'Every proof of trust brings the visitor closer to contacting you: security, compliance, reviews, transparency.',
                'featured_image_description' => '3D illustration: a visitor crosses a ravine on seven glowing tiles representing the trust elements of a fintech website (data security, protection, validation, customer reviews, certification, banking framework, human contact) towards a lit-up office, under a growth curve.',
                'tags'             => ['Fintech', 'Trust', 'Web security', 'Conversion'],
                'content'          => <<<HTML
<blockquote><p><strong>In short:</strong> a fintech website converts when it proves it is reliable before asking for anything. The seven decisive elements are a precise value proposition, visible regulatory information, a factual security page, clear pricing, an identifiable team, screenshots of the real product and a graduated contact journey. If you have to prioritise: regulatory status, security and pricing.</p></blockquote>

<p>A fintech website does not sell a product like any other: it asks a stranger to trust it with money, bank details or the management of a company's cash. Before clicking "Request a demo", the visitor is therefore looking for proof. Not promises, proof. Below we have gathered the seven elements we consistently find on payment, neobank, wealth management and lending websites that convert well. They apply just as much to a start-up preparing its launch as to an established player redesigning its online presence.</p>

<h2>1. A value proposition that says what you do, not what you dream of being</h2>
<p>The first mistake fintech websites make is vague vocabulary: "reinventing finance", "unlocking your financial potential". A visitor arriving from a Google search wants to know within three seconds whether they are in the right place. An effective page title names the audience and the service: "Card payments for independent retailers", "Business account for freelancers", "Invoice financing for SMEs".</p>
<p>Just below, add a sentence that explains how it works in practice: who it is for, what it takes to open an account, how long it takes. This precision immediately lowers the sense of risk, because it shows that you know your customer.</p>

<h2>2. Regulatory information, visible and readable</h2>
<p>Depending on your activity, you are subject to a licence, a registration or supervision (payment institution, crypto-asset service provider, crowdfunding intermediary, broker…). In Morocco, this role falls notably to Bank Al-Maghrib for payment institutions; in Europe, to the national supervisory authorities. This information often appears only in the legal notice, at the bottom of the page, in tiny print. That is a shame: it is one of the strongest trust arguments you have.</p>
<h3>Where to place it</h3>
<ul>
<li>In the footer of every page, with the exact name of the authority and the registration number.</li>
<li>On the home page, in a short and clear "Regulatory framework" section.</li>
<li>On the pricing page and the contact page, where the decision is made.</li>
</ul>
<p>If you operate under a partner's licence (a white-label banking model, for example), say so explicitly. Informed visitors will check anyway, and an omission that gets discovered costs more than an honest explanation.</p>

<h2>3. A security section that explains, without marketing jargon</h2>
<p>A "100% secure" badge reassures nobody. What reassures is a dedicated page describing your actual practices: encryption of data in transit and at rest, strong authentication, segregation of client funds, backup policy, incident management, any audits. Write this page as if you were answering the IT manager of a business customer, then simplify it for the general public.</p>
<p>Security also starts with the technical basics. An expired or misconfigured TLS certificate triggers a browser warning that instantly wipes out any credibility. Check your configuration regularly with an <a href="{$r('tool', 'ssl-certificate-checker')}">SSL certificate checker</a>: expiry date, certificate chain, accepted protocols. Add a <a href="{$r('tool', 'security-headers-checker')}">check of your HTTP security headers</a> (HSTS, Content-Security-Policy, X-Frame-Options): these are simple settings that your business customers' security teams look at first.</p>

<h2>4. Clear pricing, with no hidden asterisks</h2>
<p>In finance, opaque pricing is perceived as an intention to hide something. Even if your offer is complex, publish at least:</p>
<ul>
<li>the fee structure (subscription, commission per transaction, currency exchange fees, withdrawal fees…);</li>
<li>the cases in which additional fees apply;</li>
<li>a worked example for a typical use.</li>
</ul>
<p>If your prices are quote-based, explain what they depend on (volume, sector, risk level). A "Pricing" page that only says "Contact us" loses some of the visitors who would have qualified themselves with a few reference points.</p>

<h2>5. Proof that you really exist: team, address, people to talk to</h2>
<p>Online financial scams have made people wary of "faceless" companies. An "About" page with the founders, their background and their responsibilities, a physical address, a phone number that gets answered and a named email address change the perception. If your company is young, own it: "founded in 2024 by two former banking developers" is more credible than copy that suggests a multinational.</p>
<h3>Customer testimonials</h3>
<p>Only use verifiable testimonials, with the company name and the person's job title. An anonymous testimonial ("John, entrepreneur") adds nothing, and can even do harm. If you do not yet have customers to quote, it is better to show nothing and rely on the transparency of the team and the product.</p>

<h2>6. Screenshots or a demo of the real product</h2>
<p>Many fintech websites settle for abstract illustrations. Yet the visitor wants to see the interface they are going to use: the dashboard, a statement, the transfer screen, the mobile app. Real (anonymised) screenshots or a short video of the user journey show that the product exists and works. They also answer an implicit question: "will this be easy to use for me or my team?" That is the approach of the <a href="{$r('case-study', 'hssabek')}">Hssabek invoicing SaaS</a> case study: every screen shown (quotes, invoices, credit notes, VAT reports) is the one the customer actually uses.</p>

<h2>7. A contact journey suited to the level of commitment</h2>
<p>A single "Open an account" button on every page is too abrupt for a visitor discovering your brand. Offer several levels of commitment:</p>
<ul>
<li>download a product sheet or integration documentation (API, accounting connectors);</li>
<li>book a 20-minute call with an adviser;</li>
<li>try a simulator (cost, savings, financing time);</li>
<li>open an account or request an offer.</li>
</ul>
<p>The form itself must stay short. Every extra field (company number, revenue, monthly volume) should be justified by a sentence: "This information helps us direct you to the right offer". And say what happens next: who calls back, and within what timeframe.</p>

<h2>Bonus: performance and accessibility are part of trust</h2>
<p>A slow website, or one that breaks on mobile, sends the same signal as a poorly maintained bank branch. Fintech pages are often weighed down by analytics, chat and ad-tracking scripts. Take stock of these scripts, remove the ones that no longer serve a purpose, then <a href="{$r('tool', 'core-web-vitals-checker')}">measure your Core Web Vitals</a> to check the real effect on loading. Also make sure forms work with a keyboard and a screen reader: it is a legal requirement in many contexts, and a sign of seriousness in all of them.</p>

<h2>Where to start?</h2>
<p>If you have to prioritise, start with points 2, 3 and 4: regulatory status, security and pricing. These are the three pages visitors open before contacting you, and they are the ones where fintech websites most often say nothing. The rest (value proposition, team, demo, contact journey) improves afterwards through iterations, by observing how visitors actually behave.</p>
<p>Preparing the launch or redesign of your platform? Our team supports financial companies with <a href="{$r('service', 'fintech-website-development')}">fintech website development</a>, from page structure to integration with your business systems. And if your needs go beyond a brochure website, discover our approach to custom <a href="{$r('service', 'fintech-platform-development')}">fintech platform development</a>, or to <a href="{$r('service', 'saas-platform-development')}">subscription SaaS platforms</a>. For an initial estimate, <a href="{$r('get-quote')}">describe your fintech project</a>: you will get an answer within 24 hours.</p>

<h2>Frequently asked questions</h2>
<h3>What reassures visitors most on a fintech website?</h3>
<p>The three elements most often checked before getting in touch are the regulatory framework (supervisory authority and licence number), a factual security page and clear pricing. Next come an identifiable team, screenshots of the real product and a short form that says what happens next.</p>
<h3>Where should a fintech display its regulatory information?</h3>
<p>In the footer of every page, with the exact name of the authority and the registration number, then in a short dedicated section on the home page, and again on the pricing and contact pages, where the visitor makes their decision.</p>
<h3>Is a "secure website" badge enough to reassure visitors?</h3>
<p>No. A generic badge proves nothing. What reassures is a page describing actual practices (encryption, strong authentication, segregation of funds, backups, incident management) and a valid TLS certificate, with no browser warning.</p>
<h3>What is the difference between a fintech website and a fintech platform?</h3>
<p>The fintech website serves acquisition and trust: it presents the offer, reassures and generates enquiries. The fintech platform is the product itself: customer accounts, transactions, identity verification, back office. Many companies launch the website first, then build the platform in stages.</p>
HTML,
            ],

            // ───────────────────────────────────────────── 4. TELEMEDICINE (EN)
            [
                'slug'             => 'telemedicine-website-for-clinics-what-to-include',
                'language'         => 'en',
                'translation_of'   => 'site-web-telemedecine-cabinet-clinique-que-doit-il-contenir',
                'title'            => 'Telemedicine website for a practice or clinic: what should it include?',
                'meta_title'       => 'Telemedicine Website: What It Should Include',
                'meta_description' => 'Pages, practical information, appointment booking, privacy, mobile: what a telemedicine website should include for a medical practice or a clinic.',
                'excerpt'          => 'Offering online consultations is not enough: patients need to understand how it works, who it is for and how to book. An overview of the essential content of a telemedicine website.',
                'featured_image_alt'         => 'Patient holding a smartphone from which a miniature medical practice emerges, with a privacy shield and a calendar',
                'featured_image_caption'     => 'Teleconsultation starts on the website: inform, reassure about privacy, let patients book an appointment.',
                'featured_image_description' => '3D illustration of a patient at home in the evening consulting a doctor remotely: a miniature practice appears above their phone, surrounded by a heartbeat line, a shield with a padlock (health data protection) and an appointment booking calendar.',
                'tags'             => ['Telemedicine', 'Healthcare', 'Appointment booking', 'Accessibility'],
                'content'          => <<<HTML
<blockquote><p><strong>In short:</strong> an effective telemedicine website first answers the patient's three questions (can I consult remotely for my problem, how does it work, how much does it cost) and lets them book without calling. It should include a "how it works" page, the list of conditions treated, one page per specialty, the practitioners, a privacy page in plain language, the fees and an FAQ built from real questions.</p></blockquote>

<p>More and more medical practices, health centres and clinics offer remote consultations. But between "offering teleconsultation" and "having a website that actually lets patients use it", there is a gap that many organisations underestimate. The website is often the first point of contact for a hesitant patient: it must answer their practical questions, reassure them about privacy and let them act without having to call. Here is what it should include, section by section.</p>

<h2>A home page that answers the patient's three questions</h2>
<p>A patient arriving on your website almost always asks the same questions: can I consult remotely for my problem? How does it work in practice? How much does it cost, and is it reimbursed? The home page must answer them visibly, before any institutional story about the history of the practice.</p>
<p>In practice, that means an explicit headline ("Online consultations with a general practitioner, Monday to Saturday"), an immediately visible booking button, then three short blocks: "For which conditions", "How it works", "Fees and reimbursement". The rest of the page can present the team and the specialties.</p>

<h2>A "How a teleconsultation works" page</h2>
<p>This is the most visited page on this type of website, and often the most neglected. It should describe, step by step, what the patient will go through:</p>
<ol>
<li>booking the appointment (online, by phone, usual waiting times);</li>
<li>what to prepare: identity document, insurance card, current prescriptions, list of treatments;</li>
<li>the equipment needed: a smartphone or computer with a camera, an internet connection, an up-to-date browser;</li>
<li>how the consultation itself runs and its average length;</li>
<li>what happens afterwards: sending the prescription, the report, any sick note, and payment terms.</li>
</ol>
<p>Also explain what happens in case of a technical problem (number to call, rescheduling) and in which cases the doctor may decide that an in-person consultation is needed. This transparency avoids disappointment and negative reviews.</p>

<h2>The conditions treated — and those that are not</h2>
<p>Telemedicine is not suitable for every situation. A clear list of suitable reasons (prescription renewal, follow-up of a stable chronic condition, advice, interpretation of results, certain minor symptoms) and of situations that require an in-person consultation or an emergency call is essential. Place a clearly visible reminder: in a life-threatening emergency, call your country's emergency number. This notice protects both the patient and the practitioner.</p>
<h3>One page per specialty</h3>
<p>If the organisation brings together several specialties (dermatology, psychiatry, paediatrics, general medicine…), create one page per specialty. Each describes the teleconsultation reasons specific to the discipline, the practitioners involved and the available slots. These pages are also the ones that rank best in search engines for specific queries. To be found locally, complete them with a consistent business profile and local business markup, which you can produce with our <a href="{$r('tool', 'local-business-schema')}">LocalBusiness schema generator</a>.</p>

<h2>Information about the practitioners</h2>
<p>A patient wants to know who they will be seeing. For each practitioner: name, title, specialty, languages spoken, professional registration number where this is the rule, and a photo. Avoid promotional biographies: a factual presentation inspires more trust. Also state whether the practitioner sees patients in person too, and where.</p>

<h2>Appointment booking, integrated and frictionless</h2>
<p>The booking link must be present on every page, in the header, and remain accessible when scrolling on mobile. Whether you use an external tool or a solution built into your <a href="{$r('service', 'telemedicine-platform-development')}">telemedicine platform</a>, make sure the move from the website to the calendar does not break the experience: same visual identity, no surprising redirect, a clear message about what will be asked (account creation, insurance details).</p>
<p>Also provide an alternative for patients who are less comfortable with digital tools: a phone number with opening hours, and possibly a call-back form.</p>

<h2>Privacy and health data: a dedicated page, in plain language</h2>
<p>Health data is subject to strict protection rules: in Morocco, Law 09-08 overseen by the CNDP; in the European Union, the GDPR. Your website must explain, in accessible terms, what data is collected, where it is hosted, who has access to it, how long it is kept and how patients can exercise their rights. Name the video consultation tool used and the safeguards it provides. This page reassures patients as much as the professionals considering joining the organisation — the same levers that build <a href="{$r('blog.show', 'fintech-website-7-elements-that-reassure-visitors')}">trust on a fintech website</a>.</p>
<p>Do not forget the basics: a compliant cookie policy, no advertising trackers on sensitive pages (forms, appointment booking), and an encrypted connection across the whole website.</p>

<h2>Fees, reimbursement and payment methods</h2>
<p>Display the fees for each type of consultation, the conditions for reimbursement by public health insurance or private insurers depending on your country, and the payment methods accepted. If some consultations are not reimbursable, say so clearly. The "Fees" page is one of the most visited before booking; any vagueness there loses patients.</p>

<h2>An FAQ built from real questions</h2>
<p>Ask the front desk which questions come up most often on the phone: that is your FAQ. Common examples: "Can I book a consultation for my child?", "What if my connection drops?", "Is the prescription valid at the pharmacy?", "Can I get a sick note?". A precise FAQ reduces calls and improves the website's visibility for searches phrased as questions, including in AI search answers. Mark it up with an <a href="{$r('tool', 'faq-schema-generator')}">FAQ schema generator</a> so that each question is clearly identified.</p>

<h2>A website that is truly usable on mobile</h2>
<p>Most patients visit these websites from a phone, often at a moment when they feel unwell. Large enough buttons, text readable without zooming, simple forms, short loading times: these are requirements, not options. Test every key page with a <a href="{$r('tool', 'mobile-friendly-test')}">mobile-friendly test</a> and fix issues with content width, font size and tap targets that are too close together.</p>
<p>Also think about accessibility for people with visual impairments or reduced mobility: sufficient contrast, keyboard navigation, alternative text on images (an <a href="{$r('tool', 'image-alt-analyzer')}">image alt text analyzer</a> spots the missing ones). For a healthcare website, it is a matter of equal access to care.</p>

<h2>What the website does not need</h2>
<p>Finally, a few elements that are often seen and do not help: long texts about "our vision of the medicine of the future", stock photo galleries of smiling doctors, unverifiable "satisfied patients" counters. An effective telemedicine website is above all a useful website: it informs, guides and lets people act.</p>
<p>If you want to design or redesign the website of your practice or clinic, discover our <a href="{$r('service', 'telemedicine-website-development')}">telemedicine website development</a> offer. We also work on broader <a href="{$r('service', 'healthcare-website-development')}">websites for healthcare organisations</a>, when telemedicine is only part of the activity, and on sector-specific projects such as <a href="{$r('case-study', 'dental-pro')}">the Dental Pro platform for the dental sector</a>. For an estimate, <a href="{$r('get-quote')}">tell us about your practice</a>.</p>

<h2>Frequently asked questions</h2>
<h3>What pages should a telemedicine website have?</h3>
<p>At a minimum: a home page that answers the patient's three questions, a "how a teleconsultation works" page, the list of conditions treated, one page per specialty, the practitioners' profiles, appointment booking, a privacy page, the fees and an FAQ.</p>
<h3>What is the difference between a telemedicine website and a teleconsultation platform?</h3>
<p>The website informs, reassures and directs patients to booking. The platform handles the consultation itself: video call, patient record, prescriptions, payment. Many practices start with a website linked to an existing teleconsultation tool, then move to an integrated platform when the volume justifies it.</p>
<h3>How do you reassure patients about the privacy of their data?</h3>
<p>With a dedicated page, in plain language, stating the data collected, where it is hosted, who accesses it, how long it is kept and how to exercise one's rights (in Morocco, under Law 09-08). Also avoid any advertising tracker on form and booking pages.</p>
<h3>Is teleconsultation suitable for every condition?</h3>
<p>No. It is suitable for prescription renewals, follow-up of stable conditions, advice and interpretation of results. Emergencies and physical examinations require an in-person consultation: the website must say so clearly and display the emergency number.</p>
HTML,
            ],

            // ───────────────────────────────────────────── 5. E-LEARNING / EDTECH (EN)
            [
                'slug'             => 'custom-lms-vs-edtech-product-which-e-learning-platform',
                'language'         => 'en',
                'translation_of'   => 'lms-sur-mesure-ou-produit-edtech-quelle-plateforme-e-learning',
                'title'            => 'Custom LMS or EdTech product: which e-learning platform for your organisation?',
                'meta_title'       => 'Custom LMS vs EdTech Product: Which to Choose?',
                'meta_description' => 'Training your staff or selling courses? Off-the-shelf LMS, custom LMS or EdTech product: the criteria for choosing the right e-learning platform.',
                'excerpt'          => 'An LMS for training your teams does not have the same requirements as an EdTech product built for thousands of learners. Here is how to clarify your needs before choosing between an existing solution, a custom LMS and a product in its own right.',
                'featured_image_alt'         => 'Glowing path splitting between a training room and a digital lecture hall topped with a graduation cap',
                'featured_image_caption'     => 'Two paths: an LMS to train your own teams, or an EdTech product for thousands of learners.',
                'featured_image_description' => '3D illustration of a learner at a fork in the road: on the left, a small training room with a library (internal LMS), on the right a glowing virtual lecture hall, dashboards and a graduation cap (large-scale EdTech product), against a starry sky.',
                'tags'             => ['E-learning', 'LMS', 'EdTech', 'Training'],
                'content'          => <<<HTML
<blockquote><p><strong>In short:</strong> start by settling one question: is your platform an internal tool (training your employees or trainees) or a product (selling learning to customers)? For an internal tool with standard needs, an existing solution such as Moodle is often enough. A custom LMS is justified when your learning paths, assessments or integrations fall outside the box. An EdTech product is a project in its own right: learning experience, multiple organisations, billing and measurement.</p></blockquote>

<p>"We want an e-learning platform." That sentence covers very different projects: a training provider that wants to deliver its modules, a company that must train its employees in safety, a school that wants to offer blended courses alongside its <a href="{$r('service', 'education-website-development')}">school website</a>, or a start-up building a learning product it will sell to thousands of users. Before comparing solutions, you therefore need to answer a simple question: is the platform an internal tool or a product?</p>

<h2>Internal tool or product: the distinction that changes everything</h2>
<h3>The LMS as a tool</h3>
<p>A corporate or training-provider LMS (Learning Management System) is used to organise learning paths, host content, track progress and issue certificates. The users are known (employees, enrolled trainees), their number is predictable, and the platform does not need to "win people over": it must be reliable, easy to administer and compatible with existing content.</p>
<h3>The EdTech product</h3>
<p>An EdTech product is aimed at users who choose to use it, often by paying. The learning experience becomes a factor of commercial success: engagement, personalisation, community, mobile app, notifications. The product must also be designed to evolve, to scale, and often to fit into an ecosystem (schools, corporate customers, partners).</p>
<p>The same words, "e-learning platform", therefore describe two projects whose budget, team and technical trajectory have nothing in common.</p>

<h2>The questions to ask before any decision</h2>
<ul>
<li><strong>Who are the learners?</strong> How many are there today, and how many in two years? Is the training mandatory or voluntary?</li>
<li><strong>What content formats?</strong> Videos, quizzes, documents, virtual classrooms, practical exercises, assessments marked by a human?</li>
<li><strong>What compliance constraints?</strong> Quality certification of the training provider, traceability of training hours, protection of minors' data, accessibility.</li>
<li><strong>What integrations?</strong> HR information system, company directory, video conferencing tool, billing system, CRM.</li>
<li><strong>Who administers it?</strong> One part-time person or a dedicated learning team?</li>
<li><strong>What business model?</strong> None (internal tool), subscription, one-off sales, licence per customer organisation?</li>
</ul>
<p>The answers naturally point towards one of the three families of solutions below.</p>

<h2>The three options compared</h2>
<table>
<thead>
<tr><th>Criterion</th><th>Existing solution</th><th>Custom LMS</th><th>EdTech product</th></tr>
</thead>
<tbody>
<tr><td>Learners</td><td>Internal, standard needs</td><td>Internal or customers, specific learning paths</td><td>Voluntary customers, often paying</td></tr>
<tr><td>Customisation</td><td>Limited to the product and its plugins</td><td>Full control over the learning core</td><td>Full, driven by usage</td></tr>
<tr><td>Initial cost</td><td>Low</td><td>Medium, depending on scope</td><td>High, in stages</td></tr>
<tr><td>Ongoing effort</td><td>Hosting, updates, plugins</td><td>Maintenance and improvements</td><td>Continuous product team</td></tr>
<tr><td>Right choice if…</td><td>You do not yet know what you are missing</td><td>Your processes do not fit a product</td><td>You sell learning itself</td></tr>
</tbody>
</table>

<h2>Option 1: an existing solution (SaaS or open source)</h2>
<p>For internal use with standard needs, an existing solution is often the right choice. Open-source LMSs such as Moodle, or the SaaS LMSs on the market, cover course management, quizzes, tracking and reports. Their limits appear when you want a very specific experience, deep integration with your business tools or a strong brand: customisation remains constrained by the product, and every plugin adds maintenance complexity.</p>
<p>Watch out: the real cost of an open-source LMS is not zero. Hosting, security updates, plugin compatibility, administrator training — include these costs in the comparison.</p>

<h2>Option 2: a custom LMS</h2>
<p>A <a href="{$r('service', 'elearning-platform-development')}">custom-built LMS</a> is justified when your learning processes do not fit into the boxes of an existing product. A few typical situations:</p>
<ul>
<li>complex conditional learning paths (the next content depends on the learner's results, job or site);</li>
<li>specific practical assessments (simulators, exercises based on business cases, validation by a tutor);</li>
<li>native integration with an internal management system or business software;</li>
<li>very particular traceability or reporting requirements;</li>
<li>a wish to keep full control of data and hosting.</li>
</ul>
<p>Custom does not mean rewriting everything. A pragmatic approach is to build the core that sets you apart (learning paths, assessments, reporting) and rely on proven components for the rest: video playback, file storage, authentication, video conferencing. The project should start with a reduced scope put into production quickly, then grow based on feedback from learners and trainers. That is the logic followed for <a href="{$r('case-study', 'gls-sprachenzentrum')}">the GLS Sprachenzentrum language school</a>, whose management dashboard (enrolments, payroll, certificates) fits the school's processes instead of constraining them.</p>

<h2>Option 3: an EdTech product in its own right</h2>
<p>If your goal is to sell learning itself, to individuals, schools or companies, you are not building an LMS: you are building a product. If you mainly sell courses one by one, an <a href="{$r('service', 'online-course-platform-development')}">online course platform</a> may be enough. Beyond that, <a href="{$r('service', 'edtech-platform-development')}">EdTech platform development</a> involves additional challenges:</p>
<h3>The learning experience</h3>
<p>Voluntary learners quickly give up if the platform is tedious. You need to work on visible progress, reminders, session length, mobile adaptation and sometimes engagement mechanics (streaks, goals, community). These choices are as much a matter of pedagogy as of design.</p>
<h3>Multi-organisation management</h3>
<p>Selling to schools or companies means that each customer needs its own space, administrators, reports and often its own branding. This architecture (known as multi-tenant) must be planned from the start; adding it afterwards is expensive. We detail the possible models in our guide to <a href="{$r('blog.show', 'build-a-saas-platform-mvp-multi-tenancy-billing-where-to-start')}">designing a multi-tenant SaaS</a>.</p>
<h3>Billing and access</h3>
<p>Subscriptions, free trials, per-seat licences, one-off purchases, promo codes, compliant invoices: the commercial layer of an EdTech product is a project in itself, close to that of a classic <a href="{$r('service', 'saas-platform-development')}">SaaS platform project</a>.</p>
<h3>Measurement</h3>
<p>A product lives on its usage data: completion rates, drop-off points, assessment results, satisfaction. These metrics feed both learning improvements and sales arguments with customer organisations.</p>

<h2>Common mistakes, whatever the choice</h2>
<ul>
<li><strong>Starting with the technology rather than the learning paths.</strong> A content catalogue without a learning scenario produces a library, not a training course.</li>
<li><strong>Neglecting trainers and administrators.</strong> If creating a course is painful, the platform will be empty within a few months.</li>
<li><strong>Forgetting mobile.</strong> A large share of learners follow their modules on a phone, on public transport or between two tasks.</li>
<li><strong>Underestimating video.</strong> Hosting, transcoding, subtitles, bandwidth: it is often the largest technical cost item.</li>
<li><strong>Postponing accessibility.</strong> Subtitles, keyboard navigation, contrast: these requirements are easier to build in from the design stage.</li>
</ul>

<h2>How to decide</h2>
<p>A simple rule: if you cannot describe on one page what your platform will do differently from an LMS on the market, start with an existing solution. By using it, you will learn what you are really missing, and that finding will be a solid basis for a custom project. Conversely, if you already have an audience, proven content and a business model, a custom product becomes a coherent investment: every dirham or euro spent serves what makes you different.</p>
<p>In every case, plan a reduced first version, put into the hands of real learners within a short timeframe. An e-learning platform improves through iterations, never through an exhaustive specification written upfront. To scope this first version, <a href="{$r('get-quote')}">tell us about your learners</a>.</p>

<h2>Frequently asked questions</h2>
<h3>What is an LMS?</h3>
<p>An LMS (Learning Management System) is software that organises online training: content hosting, enrolments, quizzes, progress tracking and certificates. It is mainly used by companies, schools and training providers.</p>
<h3>Moodle or a custom LMS: how do you choose?</h3>
<p>Moodle or a SaaS LMS suits standard needs and tight budgets. Custom development is justified when your conditional learning paths, practical assessments or business integrations do not fit into the product, or when you want full control of your data.</p>
<h3>What is the difference between an LMS and an EdTech product?</h3>
<p>An LMS is a tool serving an organisation that trains its own learners. An EdTech product is sold to learners or customer organisations: it must win people over, manage several customers (multi-tenant), bill and measure usage.</p>
<h3>Does an e-learning platform need a mobile app?</h3>
<p>Not necessarily in the first version: a web interface well adapted to mobile covers most uses. A native app is justified for offline mode, notifications or exercises that make use of the phone.</p>
HTML,
            ],

            // ───────────────────────────────────────────── 6. REAL ESTATE (EN)
            [
                'slug'             => 'real-estate-website-structure-listings-for-seo-and-conversion',
                'language'         => 'en',
                'translation_of'   => 'site-immobilier-structurer-les-annonces-pour-le-seo-et-la-conversion',
                'title'            => 'Real estate website: how to structure property listings for SEO and conversion',
                'meta_title'       => 'Real Estate Listings: Structure for SEO & Conversion',
                'meta_description' => 'URLs, titles, content, structured data, photos, forms: how to build real estate listing pages that rank in search and turn visitors into enquiries.',
                'excerpt'          => 'A property listing is both a search page and a sales page. Here is how to structure URLs, titles, content, structured data and calls to action so that it gets found and converts.',
                'featured_image_alt'         => 'Lit-up modern villa on a smartphone, highlighted by a magnifying glass, with a golden key and a path to the door',
                'featured_image_caption'     => 'A well-structured listing stands out in search results and leads the visitor all the way to getting in touch.',
                'featured_image_description' => '3D illustration: among dark houses, a modern villa with a pool is lit up by a magnifying glass above a smartphone, symbolising a property listing that ranks well; a golden key and a glowing path lead to the open door, symbolising conversion.',
                'tags'             => ['Real estate', 'SEO', 'Structured data', 'Conversion'],
                'content'          => <<<HTML
<blockquote><p><strong>In short:</strong> a high-performing property listing has its own stable, readable URL, a factual title (property type, rooms, floor area, neighbourhood, transaction), a written description of at least fifteen lines or so, complete structured data, compressed photos with alt text, clear financial information and several calls to action. It is linked to an area page, and properly redirected once the property is sold.</p></blockquote>

<p>On the website of an estate agency, a property developer or a property manager, listing pages make up most of the potential traffic. They answer precise searches ("3-room apartment to rent in Casablanca Maarif") and they are where the visitor decides whether or not to contact you. Yet they are often generated automatically from business software, with generic titles, three-line descriptions and unoptimised photos. This article explains how to structure these pages so that they serve both search engine optimisation and enquiries.</p>

<h2>Think of the listing as a page in its own right</h2>
<p>The first decision is structural: each property must have its own stable, indexable URL, not a panel that opens inside a list or a page whose address changes with every visit. This seems obvious, but many real estate websites load their listings in a dynamic interface that search engines do not see, or that produces addresses with session identifiers.</p>
<h3>A readable URL</h3>
<p>An address such as <code>/sale/apartment/casablanca-maarif/3-rooms-85m2-ref-1234</code> is understood by a human and by a search engine. It contains the type of transaction, the type of property, the location and a unique identifier. Avoid URLs reduced to a reference number, and do not include the price in the URL: it changes. A <a href="{$r('tool', 'url-slug-generator')}">URL slug generator</a> helps you set a clean convention (lowercase, no accents, hyphens).</p>

<h2>The title: precise, complete, no superlatives</h2>
<p>The main page title (H1 tag) and the title shown in search results (title tag) must contain the information people actually type: property type, number of rooms, floor area, neighbourhood or city, transaction. "3-room apartment, 85 m², for sale — Casablanca Maarif" is far more effective than "Stunning bright apartment". Adjectives can go in a subtitle; they do not replace facts. Before locking your template, <a href="{$r('tool', 'serp-snippet-preview')}">preview how it looks in Google</a> to check that the title is not cut off.</p>

<h2>The description: what the specification sheet does not say</h2>
<p>The table of features (floor area, floor, lift, parking, year of construction, service charges) is essential, but it is not enough. A written description of at least fifteen lines or so provides what the table cannot express:</p>
<ul>
<li>the layout of the rooms and the orientation;</li>
<li>the immediate surroundings: shops, schools, transport, and how far away on foot;</li>
<li>the actual condition and any work needed, without hiding it;</li>
<li>who the property suits (family, investor, first-time buyer);</li>
<li>special conditions: availability, co-ownership, rental rules.</li>
</ul>
<p>This text must be written, not generated by concatenating fields. Identical descriptions from one listing to the next ("This agency is pleased to offer you…") are considered duplicate content and give visitors nothing.</p>

<h2>Structured data: making the listing understandable to search engines</h2>
<p>Search engines use structured data (JSON-LD format, Schema.org vocabulary) to understand what a page describes. For a property listing, you generally use an offer or listing type combined with a description of the property: address, geolocation, floor area, number of rooms, price and currency, availability, photos, and the agency in charge. This markup does not guarantee a rich result, but it reduces ambiguity and makes it easier to associate your page with a precise location.</p>
<p>To produce clean markup without writing the JSON by hand, you can use our <a href="{$r('tool', 'schema-generator')}">structured data generator</a>, then add it to the listing template so that it is filled in automatically from your property database.</p>
<h3>Do not forget the agency itself</h3>
<p>Each page should also identify the organisation (name, address, phone number, opening hours) with <a href="{$r('tool', 'local-business-schema')}">LocalBusiness markup for the agency</a>. This strengthens consistency between your website, your business profile and directories.</p>

<h2>Photos: the number one conversion factor</h2>
<p>A visitor looks at the photos before reading anything. A few rules:</p>
<ul>
<li>the first photo must be the best room or the facade, never a floor plan or a bathroom;</li>
<li>10 to 20 well-exposed photos are worth more than 40 blurry ones;</li>
<li>every image must have descriptive alt text ("Living room with picture window, Maarif apartment");</li>
<li>files must be compressed and served in a modern format (WebP), with dimensions suited to mobile; an unoptimised gallery can weigh several tens of megabytes and drive the user away before it even displays. An <a href="{$r('tool', 'image-compressor')}">image compressor</a> solves this in a few seconds.</li>
</ul>
<p>Add a floor plan whenever possible, and a virtual tour for high-value properties: these reduce unnecessary physical viewings and increase the quality of enquiries. The same care for images makes the difference on architecture websites, such as that of the <a href="{$r('case-study', 'akoubri')}">Akoubri practice in Marrakech</a>, built around optimised 3D renderings.</p>

<h2>Price and financial information</h2>
<p>Display the price clearly, with agency fees or service charges where regulations require it. For sales, an indicative monthly payment calculator helps the visitor picture themselves; for rentals, state the security deposit and the documents required. Vagueness on these points generates unnecessary calls and drop-offs.</p>

<h2>The call to action: several levels of commitment</h2>
<p>Not every visitor is ready to request a viewing. Offer several actions, in this order of priority:</p>
<ol>
<li>request a viewing (short form: name, phone number, preferred time slot);</li>
<li>ask a question about this property, with the reference pre-filled;</li>
<li>get alerts for similar properties;</li>
<li>save the listing to favourites or share it.</li>
</ol>
<p>The form must stay visible on desktop (fixed sidebar) and be reachable in one tap on mobile (button at the bottom of the screen). Show the name and photo of the agent in charge of the property: a named contact reassures and increases the enquiry rate. Finally, state your real response times.</p>

<h2>Internal linking between listings and area pages</h2>
<p>An isolated listing struggles to rank. Link it to intermediate pages: the city, neighbourhood and property type pages. These "area" pages ("Apartments for sale in Maarif") are the ones that rank for generic searches; they list active listings and present the neighbourhood. In turn, each listing links back to its area page and to similar properties. This internal linking distributes your website's authority to the pages that matter and guides visitors to other properties if they are not convinced by the first one. It fits into a broader <a href="{$r('service', 'seo-maroc')}">local SEO strategy in Morocco</a>, city by city.</p>

<h2>What to do with sold or rented listings?</h2>
<p>Deleting a listing page as soon as the property is gone loses the ranking it earned and creates 404 errors from search engines and property portals. There are three options depending on the case: keep the page with a "Sold" label and links to similar properties (useful for landmark properties), redirect to the corresponding area page (the general case), or genuinely delete the page if it never received any traffic. After each wave of redirects, run the old addresses through a <a href="{$r('tool', 'redirect-checker')}">redirect checker</a> to avoid chains and loops. Document this rule in your process, because it has a direct impact on the health of the website.</p>

<h2>In summary</h2>
<p>A good listing page combines a stable, readable URL, a factual title, a written description, complete structured data, optimised photos, clear financial information and graduated calls to action — all linked to area pages. If you start from business software that generates your pages automatically, there is usually a lot of room for improvement. Our team supports agencies and developers with <a href="{$r('service', 'real-estate-website-development')}">real estate website development</a> that applies these principles from the listing template onwards, with clean synchronisation with your existing tools, in particular from <a href="{$r('location', 'casablanca')}">our team in Casablanca</a>. For an estimate, <a href="{$r('get-quote')}">tell us about your agency</a>.</p>

<h2>Frequently asked questions</h2>
<h3>Should every property listing have its own URL?</h3>
<p>Yes. A stable, indexable and readable URL per property (transaction, type, location, reference) is the condition for the listing to appear in Google. Listings loaded in a pop-up or a dynamic list without their own address remain invisible to search engines.</p>
<h3>What structured data should a property listing use?</h3>
<p>A Schema.org offer or listing type combined with a description of the property: address, geolocation, floor area, number of rooms, price and currency, availability, photos and the agency in charge, in JSON-LD format and filled in automatically from the property database.</p>
<h3>What should you do with a sold or rented property listing?</h3>
<p>In most cases, redirect it with a 301 to the corresponding area page. For a landmark property, keep it with a "Sold" label and similar properties. Only genuinely delete pages that never received any traffic.</p>
<h3>How many photos should a property listing have?</h3>
<p>Between 10 and 20 well-exposed photos, with the best room or the facade first, each compressed and accompanied by descriptive alt text. A floor plan and a virtual tour usefully complement high-value properties.</p>
HTML,
            ],

            // ───────────────────────────────────────────── 7. SAAS (EN)
            [
                'slug'             => 'build-a-saas-platform-mvp-multi-tenancy-billing-where-to-start',
                'language'         => 'en',
                'translation_of'   => 'creer-une-plateforme-saas-mvp-multi-tenant-facturation-par-ou-commencer',
                'title'            => 'Building a SaaS platform: MVP, multi-tenancy, billing — where to start?',
                'meta_title'       => 'Build a SaaS Platform: MVP, Multi-Tenancy, Billing',
                'meta_description' => 'MVP scope, multi-tenant architecture, subscriptions, billing, security: the decisions to make, in order, to launch a SaaS product without costly rework.',
                'excerpt'          => 'Launching a SaaS means making a series of decisions that commit you for years: MVP scope, customer isolation, subscription model, billing. Here is the order in which to make them, and the pitfalls to avoid.',
                'featured_image_alt'         => 'Multicoloured glass building under construction on a floating island, one customer per floor, crane on the roof',
                'featured_image_caption'     => 'A SaaS is built floor by floor: a solid multi-tenant foundation, then features added through iterations.',
                'featured_image_description' => '3D illustration of a glass office building on a floating island in the clouds: each coloured floor hosts a different customer (multi-tenant architecture), a crane adds a new floor (iterations after the MVP), and a bank card and a renewal symbol evoke subscriptions and recurring billing.',
                'tags'             => ['SaaS', 'MVP', 'Multi-tenant', 'Billing'],
                'content'          => <<<HTML
<blockquote><p><strong>In short:</strong> to launch a SaaS, decide in this order: an MVP limited to solving a single problem, a multi-tenant model chosen according to your target customers (shared database, database per customer or hybrid), a data model that separates organisation, users and subscription, billing delegated to a payment provider, then security and performance fundamentals. A public API, a native app and white-labelling can wait for version 2.</p></blockquote>

<p>Software as a Service (SaaS) is accessible online, by subscription, and serves several customers from the same codebase. The model is attractive because it generates recurring revenue and simplifies deployment. But it also forces early technical decisions, some of which are very hard to reverse. Here, in order, are the ones that really matter when you are starting out.</p>

<h2>Step 1: reduce the MVP to a single problem solved</h2>
<p>The most common temptation is to launch a "complete" product. Yet an MVP (minimum viable product) is not a degraded version of the final product: it is the smallest thing a real customer would agree to pay for because it solves a specific problem. To define it:</p>
<ul>
<li>write down a user's journey, from sign-up to the moment they get value, in ten steps at most;</li>
<li>list everything that is not essential to this journey and postpone it, even if it is "easy";</li>
<li>identify what can be done manually at first (support by email, activating accounts yourself, exports done by hand).</li>
</ul>
<p>A well-scoped MVP is built in a few weeks, not a year. What takes time are the peripheral features: detailed roles and permissions, sophisticated dashboards, multiple integrations. They will come, but after the first feedback.</p>

<h2>Step 2: choose the multi-tenant model from day one</h2>
<p>In a SaaS, each customer ("tenant") must see only its own data, while sharing the infrastructure. There are three main approaches:</p>
<table>
<thead>
<tr><th>Model</th><th>Isolation</th><th>Cost and operations</th><th>Suited to</th></tr>
</thead>
<tbody>
<tr><td>Shared database, customer column</td><td>Logical, through an automatic filter</td><td>The simplest and cheapest</td><td>Many small customers</td></tr>
<tr><td>Database per customer</td><td>Strong, physical</td><td>Migrations and monitoring grow with the number of customers</td><td>A few customers with high requirements</td></tr>
<tr><td>Hybrid</td><td>Shared by default, dedicated on request</td><td>In between, requires code designed for it</td><td>SaaS products also targeting large accounts</td></tr>
</tbody>
</table>
<h3>Shared database, isolation by column</h3>
<p>All the data of all customers sits in the same tables, with a column identifying the customer. It is the simplest and cheapest model. The main risk is a filtering mistake: a query that forgets the customer criterion exposes data to someone else. This risk is controlled with a data access layer that applies the filter automatically, and with systematic tests.</p>
<h3>Database per customer</h3>
<p>Each customer has its own database. Isolation is strong and restoring a single customer is simple, but migrations, monitoring and cost increase with the number of customers. This model suits SaaS products that serve a few customers with high requirements (regulated sectors, large accounts).</p>
<h3>Hybrid model</h3>
<p>A shared database by default, with the option of isolating some customers in a dedicated database. It is often the best compromise in the medium term, provided the code is designed from the start not to depend on a single database. The same question arises for products sold to schools or companies, such as a <a href="{$r('blog.show', 'custom-lms-vs-edtech-product-which-e-learning-platform')}">multi-organisation e-learning platform</a>.</p>
<p>The key point: switching from one model to another after launch is a heavy operation. Choose according to your target customers, not your technical preferences. For <a href="{$r('case-study', 'hssabek')}">Hssabek, our multi-tenant invoicing SaaS</a> for very small businesses, SMEs and freelancers, the requirement was strict isolation per company: each company has its own subdomain, users and isolated data, managed from an admin console for tenants and subscriptions.</p>

<h2>Step 3: decide what "account" and "user" mean</h2>
<p>This question seems trivial, yet it causes costly rewrites. Can a user belong to several organisations? Who is the administrator? How do you invite a colleague? What happens when the person who created the account leaves the company? Define these rules on paper before writing the data model, and at the very least separate the organisation (which pays) from the users (who use it). On <a href="{$r('case-study', 'mon-asso')}">Mon Asso, an association management platform</a>, permissions are assigned by profile (board, committees, members) rather than to each person: a change of board then requires no rework of permissions.</p>

<h2>Step 4: subscriptions and billing — simple first, but done properly</h2>
<p>Billing is the second area where shortcuts come at a high price. Points to handle from the first version:</p>
<ul>
<li><strong>The pricing model</strong>: per user, per organisation, per usage, or mixed? A simple model is easier to sell and to code; you can make it more complex later.</li>
<li><strong>The subscription lifecycle</strong>: free trial, activation, plan change mid-period, failed payment, suspension, cancellation. Each state must have a defined behaviour in the application.</li>
<li><strong>Invoices</strong>: continuous numbering, legal mentions, VAT according to the customer's country, archiving. This is not a detail: it is an accounting obligation.</li>
<li><strong>The payment provider</strong>: delegate card and direct debit handling to a specialised provider rather than storing payment data yourself. Your code manages subscriptions and access rights; the provider manages the money.</li>
</ul>
<p>Also plan entitlement management tied to the subscription (which features are available in which plan), separate from user roles. Mixing the two produces unreadable code within a few months.</p>

<h2>Step 5: security and data, without waiting for the first incident</h2>
<p>A SaaS is a target by nature: a single vulnerability exposes every customer. The fundamentals to put in place before opening:</p>
<ul>
<li>robust authentication, with an option for two-factor authentication and, for business customers, sign-in through their company directory in time;</li>
<li>logging of sensitive actions (sign-in, export, change of permissions);</li>
<li>automatic backups tested with a real restore, not just scheduled;</li>
<li>secrets management (API keys, database passwords) outside the code;</li>
<li>correctly configured HTTP security headers, to check with a <a href="{$r('tool', 'security-headers-checker')}">security headers analyzer</a>;</li>
<li>a data retention and deletion policy, including when a customer cancels;</li>
<li>clear documentation for your customers: where the data is hosted, who accesses it, how to get it back.</li>
</ul>

<h2>Step 6: performance as a sales argument</h2>
<p>A slow SaaS translates directly into cancellations: users put up with it every day. Two aspects should be distinguished. First, the performance of the application itself (queries, pagination, background processing for long tasks, caching). Second, that of the public website — home page, pricing, sign-up — which determines how many visitors turn into trials. Measure this second aspect regularly with a <a href="{$r('tool', 'page-speed-analyzer')}">page speed analyzer</a> and deal with the issues it flags: images that are too heavy, blocking third-party scripts, missing caching.</p>
<p>Also build in monitoring from the start: response times, error rates, job queues. Without these measurements, you will discover problems through customer complaints.</p>

<h2>Step 7: what can wait for version 2</h2>
<p>Finally, a list of features too often seen in an MVP when they could wait: the public API (unless it is your product), the native mobile app, white-labelling, customisable reports, integrations with ten third-party tools, full internationalisation. Each is legitimate, but each delays the moment when real customers use your product and tell you what matters.</p>

<h2>Where to start, in practice</h2>
<p>In order: a written user journey, a choice of multi-tenant model driven by your target customers, a data model that separates organisation, users and subscription, a payment provider, the security fundamentals, then development of the functional core. Everything else is iterative. To estimate the budget for such a platform, our guide to <a href="{$r('blog.show', 'how-much-does-a-website-cost-in-morocco')}">what sets the price of a web project</a> details the logic of budgeting feature by feature.</p>
<p>If you would like support with these choices and with the build, discover our <a href="{$r('service', 'saas-platform-development')}">SaaS platform development</a> offer. Depending on the sector, we also apply these principles to more specific products, such as <a href="{$r('service', 'fintech-platform-development')}">fintech platforms</a> or <a href="{$r('service', 'edtech-platform-development')}">EdTech platforms</a>, where compliance and multi-organisation constraints are particularly strong. Already have a user journey in mind? <a href="{$r('get-quote')}">Get your MVP costed</a>.</p>

<h2>Frequently asked questions</h2>
<h3>What is a multi-tenant SaaS?</h3>
<p>It is online software that serves several customers (tenants) from a single application, with each customer seeing only its own data. Isolation can be achieved with a customer column in a shared database, a dedicated database for each customer, or a hybrid model.</p>
<h3>How long does it take to build a SaaS MVP?</h3>
<p>A well-scoped MVP, limited to the journey that delivers the main value, is built in a few weeks. It is the peripheral features (fine-grained permissions, advanced dashboards, multiple integrations) that extend timelines: they should wait for the first customer feedback.</p>
<h3>Should you build your own payment handling?</h3>
<p>No. Entrust cards and direct debits to a specialised payment provider. Your application manages subscriptions, access rights and invoices; the provider manages the money and the bank details.</p>
<h3>Can you change multi-tenant model after launch?</h3>
<p>It is possible but heavy: you have to migrate each customer's data and adapt all the data access code. It is better to choose from the start according to your target customers, or to design the code to support a hybrid model.</p>
HTML,
            ],
        ];
    }

    /**
     * Version française de l'article invité « vet-morocco-tour-companies » (créé en
     * anglais depuis l'admin, absent des seeders). Les 23 liens sont repris à
     * l'identique (mêmes URL, même ordre) ; image, catégorie, auteur et attribut
     * « liens sponsorisés » viennent de l'article d'origine.
     */
    private function vetMoroccoFr(): array
    {
        return [[
            'slug'             => 'comment-verifier-une-agence-de-circuits-au-maroc',
            'language'         => 'fr',
            'translation_of'   => 'vet-morocco-tour-companies',
            'title'            => "Comment vérifier une agence de circuits au Maroc à l'ère des voyages planifiés par l'IA",
            'meta_title'       => "Vérifier une agence de circuits au Maroc à l'ère de l'IA",
            'meta_description' => "L'IA planifie votre voyage au Maroc en quelques secondes, mais ne vérifie pas qui l'organise. Comment vérifier une agence de circuits avant de payer.",
            'excerpt'          => "L'IA peut esquisser un itinéraire au Maroc en quelques secondes, mais elle ne peut pas confirmer qui organisera réellement votre voyage. Voici comment vérifier une agence de circuits au Maroc grâce aux listes officielles du ministère du Tourisme, aux vrais temps de route, aux avis recoupés et à des conditions écrites claires, avant de verser un acompte.",
            'tags'             => ['Maroc', 'Voyage', 'Agence de voyage', 'Intelligence artificielle'],
            'content'          => <<<'HTML'
<p>Demandez à un assistant IA de planifier dix jours au Maroc et vous obtiendrez un itinéraire soigné en quelques secondes. Ce qu'il ne peut pas vous dire de façon fiable, c'est si l'agence qu'il cite détient une licence, si les temps de route sont réalistes ou si les avis élogieux sont authentiques.</p><p>Cet écart compte davantage chaque année. Le ministère du Tourisme du Maroc a annoncé 19,8 millions de touristes en 2025, soit 14 % de plus qu'en 2024. Dans le même temps, MMGY Travel Intelligence a constaté que la moitié des voyageurs de loisirs américains ont déjà utilisé des outils d'IA pour préparer un voyage, et que c'est désormais le cas de 52 % des voyageurs britanniques. Avec plus de visiteurs et plus de voyages préparés avec l'IA, savoir vérifier une agence de circuits au Maroc fait désormais partie de la préparation de base d'un séjour.</p><h2>Comment savoir si une agence de circuits au Maroc est fiable ?</h2><p><strong>Réponse courte :</strong> demandez la raison sociale de l'agence et les références de sa licence, et vérifiez-les auprès des sources officielles quand c'est possible ; demandez à voir le badge officiel de votre guide ; comparez les avis sur au moins deux plateformes ; obtenez l'itinéraire et les prestations incluses par écrit ; lisez les conditions d'annulation avant de verser un acompte. Utilisez l'IA pour établir une présélection. Utilisez les sources primaires pour décider.</p><h2>Que signifie « agréée » pour une agence de circuits au Maroc ?</h2><p>Au Maroc, une agence de voyages est une activité réglementée. Le ministère du Tourisme précise que son ouverture est subordonnée à l'obtention d'une licence d'agent de voyages, et il publie sur son site, mtaess.gov.ma, les annuaires des agences agréées au titre de la loi 11-16. Ces annuaires sont répartis en deux groupes : les Organisateurs-Distributeurs de Voyages et les Distributeurs de Voyages.</p><p>Les guides touristiques relèvent d'une autre loi, la loi 05-12 telle que modifiée, et le ministère publie une liste distincte des guides agréés. Un guide figure sur la liste des guides : un guide indépendant peut donc ne pas apparaître parmi les agences.</p><p>Une inscription dans l'annuaire est une confirmation utile. Une absence ne signifie pas à elle seule qu'une agence n'est pas agréée, car le nom commercial peut différer de la raison sociale et les pages n'indiquent aucune date de mise à jour.</p><h2>Pourquoi une recommandation de l'IA n'est pas une preuve de qualité</h2><p>Les réponses des moteurs de recherche IA renvoient souvent vers des pages du web ouvert. Google explique que pour pouvoir apparaître comme lien dans les AI Overviews ou le mode IA, une page doit être indexée et pouvoir s'afficher dans la recherche avec un extrait. Apparaître dans une réponse d'IA indique qu'une page peut être trouvée. Cela ne montre pas que l'entreprise qui se trouve derrière est agréée.</p><p>Les itinéraires produits par l'IA peuvent aussi être faux de manière convaincante. Lorsque l'agence marketing SEO Travel a testé 100 itinéraires ChatGPT en 2024, elle a relevé au moins une erreur dans 90 % d'entre eux, dont des visites programmées en dehors des heures d'ouverture. Ce test utilisait l'ancien modèle GPT-3.5 : prenez-le comme un avertissement, et non comme le taux d'erreur actuel. Le risque reste réel : l'AI Incidents Monitor de l'OCDE, qui recense les cas rapportés par la presse, mentionne des voyageurs envoyés au Pérou vers un « Canyon sacré de Humantay » qui n'existe pas.</p><h3>Un exemple marocain : la route du Sahara</h3><p>C'est sur les distances qu'un bel itinéraire au Maroc peut s'effondrer. <a href="https://www.local-morocco-tours.com/blog/marrakech-to-merzouga-route-guide.html">Marrakech–Merzouga</a> représente environ 560 km et 8 à 9 heures de route par le col du Tizi n'Tichka, avant même d'ajouter un seul arrêt. Zagora est plus proche, à environ 360 km, mais les <a href="https://www.local-morocco-tours.com/blog/zagora-vs-merzouga-which-desert.html">dunes y sont plus basses et plus dispersées</a> que celles de l'Erg Chebbi.</p><p>Si un itinéraire promet Aït Ben Haddou, les gorges du Todra et un coucher de soleil à Merzouga en une seule journée depuis Marrakech, interrogez-le, qu'il vienne d'un chatbot ou d'une page commerciale. Additionnez vous-même les heures de route de chaque journée. Un programme plus réaliste ressemble à ce <a href="https://www.local-morocco-tours.com/best-tours-from-marrakech/3-days-tour-from-marrakech-to-merzouga-desert/">circuit de 3 jours dans le désert de Marrakech à Merzouga</a> ou, si vous manquez de temps, à une <a href="https://www.local-morocco-tours.com/best-tours-from-marrakech/2-days-tour-from-marrakech-to-zagora/">excursion de 2 jours dans le désert de Zagora</a>.</p><p>La saison peut changer un programme autant que la distance. Confrontez tout itinéraire dans le désert au guide de Local Morocco Tours sur la <a href="https://www.local-morocco-tours.com/blog/best-time-to-visit-sahara.html">meilleure période pour visiter le Sahara</a>, et servez-vous de sa <a href="https://www.local-morocco-tours.com/blog/what-to-pack-sahara-desert-tour.html">liste d'affaires pour le Sahara</a> quand vous demandez ce que fournit le bivouac. Vous voyagez en décembre ? Comparez toute offre avec ce guide sur <a href="https://www.local-morocco-tours.com/blog/morocco-christmas-tours.html">Noël au Maroc</a>, qui couvre la météo et les destinations.</p><p>La même vérification vaut en ville. Les itinéraires générés par l'IA peuvent recommander des restaurants qui ont fermé : comparez-les avec une <a href="https://www.local-morocco-tours.com/blog/marrakech-food-guide.html">carte gourmande de Marrakech établie par un local</a>. Les mêmes questions s'appliquent aux <a href="https://www.local-morocco-tours.com/marrakech-activities/">activités à Marrakech</a> : que vous choisissiez une <a href="https://www.local-morocco-tours.com/marrakech-activities/marrakech-gastronomic-food-tour.html">visite gastronomique</a>, une <a href="https://www.local-morocco-tours.com/marrakech-activities/marrakech-medina-half-day-tour.html">balade d'une demi-journée dans la médina</a> ou un <a href="https://www.local-morocco-tours.com/marrakech-activities/marrakech-cooking-class.html">cours de cuisine</a>, demandez qui l'encadre, combien de temps elle dure et ce qui est inclus. Pour le nord, mettez tout programme chargé en regard de ce <a href="https://www.local-morocco-tours.com/blog/chefchaouen-slow-travel-guide.html">guide slow travel pour Chefchaouen en une journée</a>, ou comparez-le avec une <a href="https://www.local-morocco-tours.com/best-day-trips-from-fes/excursion-from-fes-to-chefchaouen/">excursion d'une journée de Fès à Chefchaouen</a>.</p><h2>Six vérifications avant de réserver</h2><ol><li><strong>Trouvez la raison sociale.</strong> Demandez le nom légal de l'agence, car il peut différer de la marque affichée sur le site, puis cherchez-le dans l'annuaire des agences du ministère, qui indique le nom, la ville et l'adresse. Si vous ne l'y trouvez pas, demandez à l'agence les références de sa licence.</li><li><strong>Vérifiez le guide.</strong> La liste des guides du ministère n'indique que la catégorie et le nom, sans numéro de licence : une correspondance de nom n'est donc qu'un point de départ. Pour les guides dans les médinas, le gouvernement britannique conseille de vérifier qu'ils disposent d'un badge officiel et d'une autorisation de l'autorité locale, et prévient qu'il est courant que de faux guides officiels harcèlent les touristes. Sur le site de Local Morocco Tours, par exemple, le <a href="https://www.local-morocco-tours.com/mohamed-chajia.html">profil de Mohamed Chajia</a> affiche un numéro de licence, et un guide de ce nom figure sur la liste du ministère. Demandez à tout guide de montrer son badge.</li><li><strong>Comparez les avis sur plusieurs plateformes.</strong> Tripadvisor indique que les voyageurs ont publié 31,1 millions d'avis en 2024 et qu'il les a protégés de 2,7 millions d'avis frauduleux cette année-là. Privilégiez les avis qui citent un guide, un itinéraire ou un problème et la façon dont il a été réglé.</li><li><strong>Obtenez l'itinéraire par écrit.</strong> Il doit préciser le temps de route quotidien, le type d'hébergement, si le véhicule est privé et ce qui est inclus. Comme le rappelle le <a href="https://www.local-morocco-tours.com/blog/morocco-desert-tour-cost.html">guide des prix des circuits dans le désert</a> de Local Morocco Tours, c'est dans l'écart entre « tous les repas » et « demi-pension » que se cachent les frais imprévus. Il en va de même pour un <a href="https://www.local-morocco-tours.com/personalised-tours/">circuit personnalisé</a> construit autour de vos dates.</li><li><strong>Lisez d'abord les conditions de paiement.</strong> <a href="https://www.local-morocco-tours.com/terms.html">Les conditions de cette agence</a> demandent un acompte, généralement de 20 à 30 %, et précisent son sort selon le délai de préavis : remboursé moins les frais bancaires au-delà de 30 jours, remboursé à moitié entre 15 et 30 jours, non remboursable en deçà de 15 jours. Ces conditions sont la politique d'un opérateur et non une norme légale, mais c'est le niveau de détail à attendre.</li><li><strong>Posez une question précise.</strong> Quand vous <a href="https://www.local-morocco-tours.com/request-a-quote.html">demandez un devis</a> à un opérateur, demandez où vous dormez la deuxième nuit, combien dure la route ce jour-là et ce qui se passe si la météo ferme le col. Un bon opérateur doit pouvoir répondre précisément.</li></ol><p>Redoublez de prudence pour les activités plus risquées. Les mêmes conseils britanniques recommandent de ne réserver les vols en montgolfière qu'auprès d'opérateurs agréés et de faire appel à un guide professionnel pour la randonnée dans l'Atlas, ce qui concerne les <a href="https://www.local-morocco-tours.com/best-atlas-trekkings/">treks du Toubkal</a>.</p><h2>Que doit montrer le site d'une agence de circuits digne de confiance ?</h2><p>Cette partie vient de l'autre côté de l'écran. Je suis Rochdi Karouali, contributeur invité du <a href="https://www.local-morocco-tours.com/blog/">journal de Local Morocco Tours</a>. Je suis un étudiant marocain en développement full-stack et un professionnel du numérique, et je travaille sur des projets web avec <a href="https://codesommet.com/">CodeSommet</a>, une agence digitale basée à Marrakech. Par souci de transparence : CodeSommet a développé le site de Local Morocco Tours et a travaillé sur son référencement, lisez donc cette partie en gardant ce lien à l'esprit.</p><p>À mon avis, le design en dit très peu, car un site soigné est aujourd'hui rapide et peu coûteux à produire. Photos de banque d'images, textes rédigés par l'IA et images de badges ne coûtent presque rien à ajouter. Ces signaux-là sont plus difficiles à imiter :</p><ul><li><strong>Une identité claire :</strong> un nom d'entreprise et une adresse physique que l'on retrouve sur une carte.</li><li><strong>Des personnes nommées :</strong> des guides dont on peut interroger les qualifications, plutôt qu'une « équipe » anonyme.</li><li><strong>Des conditions publiées :</strong> règles d'acompte, de solde et d'annulation lisibles avant toute demande.</li><li><strong>Des badges qui renvoient vers leur source :</strong> l'image d'une récompense doit mener à la page de la plateforme qui l'a décernée.</li><li><strong>Un contenu précis :</strong> vraies distances, vrais temps de route et compromis, y compris les raisons de ne pas réserver quelque chose.</li></ul><p>Les outils d'IA restent utiles pour comparer des itinéraires et préparer vos questions. Demandez-leur de citer leurs sources, ouvrez ces sources, et considérez tout ce qui n'en a pas comme non confirmé.</p><h2>À retenir</h2><ul><li>Être recommandé par l'IA montre qu'une agence peut être trouvée, pas qu'elle est agréée.</li><li>Le ministère du Tourisme du Maroc publie les annuaires des agences de voyages et des guides agréés.</li><li>Additionnez les heures de route quotidiennes, surtout sur les itinéraires vers le Sahara.</li><li>Lisez les avis sur plus d'une plateforme et cherchez des détails précis.</li><li>Obtenez les prestations incluses et les conditions d'annulation par écrit avant de verser un acompte.</li></ul><h2>Questions fréquentes</h2><h3>Comment trouver une agence de circuits agréée au Maroc ?</h3><p>Demandez par écrit la raison sociale de l'agence et les références de sa licence. Le ministère du Tourisme du Maroc publie des annuaires des agences de voyages agréées qui peuvent vous aider à les confirmer. Une absence n'est pas concluante, car la raison sociale peut différer du nom commercial et les listes n'indiquent aucune date de mise à jour.</p><h3>Les guides touristiques sont-ils réglementés au Maroc ?</h3><p>Oui. La loi 05-12, telle que modifiée, fixe les conditions d'accès et d'exercice de la profession, et le ministère du Tourisme publie une liste des guides agréés. Pour les guides dans les médinas, le gouvernement britannique conseille de vérifier la présence d'un badge officiel et d'une autorisation de l'autorité locale.</p><h3>Peut-on faire confiance à ChatGPT pour planifier un itinéraire au Maroc ?</h3><p>Utilisez-le pour trouver des idées et produire un premier jet. Vérifiez les temps de route, les horaires d'ouverture et chaque établissement cité auprès d'une source d'origine, car il a été démontré que des itinéraires générés par l'IA incluaient des lieux fermés, des programmes irréalistes et des endroits qui n'existent pas.</p><h3>Vaut-il mieux réserver un circuit au Maroc directement auprès d'une agence locale ?</h3><p>Réserver en direct vous permet d'interroger les personnes qui organisent votre voyage et peut éviter la marge d'un revendeur. Une agence de votre pays peut offrir des protections du consommateur prévues par la réglementation de ce pays : vérifiez ce qui s'applique. Dans tous les cas, cherchez à savoir qui opère réellement le circuit sur place.</p><h3>Les avis en ligne sur les agences de circuits au Maroc sont-ils fiables ?</h3><p>Ils sont utiles mais imparfaits. Tripadvisor indique avoir protégé les voyageurs de 2,7 millions d'avis frauduleux en 2024 : comparez plusieurs plateformes et accordez plus de poids aux avis datés et détaillés qui mentionnent des guides, des itinéraires et la façon dont les problèmes ont été résolus.</p><h3>Combien de jours faut-il pour un circuit dans le Sahara depuis Marrakech ?</h3><p>Les guides d'itinéraires de Local Morocco Tours recommandent trois jours pour Merzouga, compte tenu des 8 à 9 heures de route dans chaque sens, et considèrent deux jours comme un minimum pour Zagora. Consultez leur guide sur <a href="https://www.local-morocco-tours.com/blog/how-many-days-in-morocco.html">le nombre de jours à prévoir au Maroc</a> pour planifier l'ensemble du voyage.</p>
HTML,
        ]];
    }
}
