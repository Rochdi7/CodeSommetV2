// @ts-check
/**
 * Analyseur de site → bloc lead (site-report.js) :
 *   - formulaire visible sans défilement (390×844 et desktop) ;
 *   - après le score : titre « Votre score « … » : N/100 — … », e-mail + WhatsApp facultatif
 *     envoyés pour de vrai (POST /tools/report-email → 200, lead stocké) ;
 *   - lien WhatsApp avec URL + score pré-remplis ;
 *   - barre mobile fixe refermable ;
 *   - clics suivis par /api/track (cs_vid / cs_sid).
 *
 * Analyse réelle : le serveur local doit pouvoir joindre ANALYZE_URL.
 *   BASE_URL=http://127.0.0.1:8123 npx playwright test tests/browser/tools/analyzer-leads.spec.cjs
 */
const { test, expect } = require('@playwright/test');
const fs = require('fs');
const path = require('path');

const ANALYZE_URL = process.env.ANALYZE_URL || 'https://example.com';
const SHOTS = path.join(__dirname, '..', '..', '..', 'docs', 'seo', '2026', 'screenshots');
fs.mkdirSync(SHOTS, { recursive: true });

async function quiet(page) {
    await page.addInitScript(() => {
        try {
            sessionStorage.setItem('cs_promo_modal_closed', '1');
            sessionStorage.setItem('cs_promo_modal_pages', '0');
            localStorage.setItem('cs_promo_bar_dismissed_until', String(Date.now() + 864e5));
            localStorage.setItem('cs_cookie_consent', 'accepted');
        } catch (e) { /* ignore */ }
    });
    // Aucun appel réel vers WhatsApp / Cal pendant le test.
    await page.context().route(/api\.whatsapp\.com|app\.cal\.eu|cal\.com/, (r) => r.abort());
}

for (const [lang, path_] of [['fr', '/outils/analyseur-site-web'], ['en', '/en/tools/website-analyzer']]) {
    test(`analyzer lead block works (${lang})`, async ({ page }, info) => {
        test.setTimeout(180_000);
        await quiet(page);

        const tracked = [];
        page.on('request', (req) => {
            if (req.url().includes('/api/track') && req.method() === 'POST') tracked.push(req.postData() || '');
        });

        await page.goto(path_, { waitUntil: 'domcontentloaded' });
        const input = page.locator('#wa-url');
        const button = page.locator('#tool-action-btn');
        await expect(button).toBeAttached();

        // Formulaire au-dessus de la ligne de flottaison.
        const vh = page.viewportSize().height;
        const box = await button.boundingBox();
        expect(box, 'analyze button has a box').not.toBeNull();
        expect(box.y + box.height, 'analyze button visible without scrolling').toBeLessThanOrEqual(vh);
        if (lang === 'fr') await page.screenshot({ path: path.join(SHOTS, `analyzer-hero-${info.project.name}.png`) });

        await input.fill(ANALYZE_URL);
        await button.click();

        const lead = page.locator('#srp-lead');
        await expect(lead).toBeVisible({ timeout: 150_000 });
        await expect(page.locator('#srp-lead-t')).toContainText('/100');

        // WhatsApp : URL analysée + score dans le texte (URL-encodé).
        const wa = lead.locator('a.srp-lead-wa');
        const href = await wa.getAttribute('href');
        expect(href).toMatch(/^https:\/\/api\.whatsapp\.com\/send\?phone=212632582096&text=/);
        const text = decodeURIComponent(href.split('&text=')[1]);
        expect(text).toContain(ANALYZE_URL.replace(/\/$/, ''));
        expect(text).toMatch(/\d+\/100/);

        // Capture d'écran : score + bloc lead.
        await lead.scrollIntoViewIfNeeded();
        await page.evaluate(() => {
            const s = document.querySelector('.srp-summary');
            if (s) s.scrollIntoView({ block: 'start' });
            window.scrollBy(0, -90);
        });
        await page.waitForTimeout(400);
        if (lang === 'fr') await page.screenshot({ path: path.join(SHOTS, `analyzer-lead-${info.project.name}.png`) });

        // Clic WhatsApp suivi (le lien s'ouvre dans un nouvel onglet, bloqué par route()).
        const popup = page.waitForEvent('popup').catch(() => null);
        await wa.click();
        const p = await popup;
        if (p) await p.close().catch(() => {});

        // Barre mobile : visible une fois le bloc lead dépassé, puis refermable.
        if (info.project.name === 'mobile') {
            await page.evaluate(() => {
                const l = document.getElementById('srp-lead');
                window.scrollTo(0, l.getBoundingClientRect().bottom + window.scrollY + 600);
            });
            const bar = page.locator('[data-srp-sticky]');
            await expect(bar).toBeVisible();
            await expect(bar.locator('.srp-sticky-wa')).toHaveAttribute('href', href);
            if (lang === 'fr') await page.screenshot({ path: path.join(SHOTS, 'analyzer-sticky-mobile.png') });
            await bar.locator('.srp-sticky-x').click();
            await expect(bar).toHaveCount(0);
            expect(await page.evaluate(() => sessionStorage.getItem('cs_srp_sticky_off'))).toBe('1');
        } else {
            await expect(page.locator('[data-srp-sticky]')).toBeHidden();
        }

        // E-mail + WhatsApp facultatif : envoi réel et lead stocké.
        const email = `pw-${lang}-${info.project.name}-${Date.now()}@example.com`;
        await lead.locator('input[type="email"]').fill(email);
        await lead.locator('input[name="phone"]').fill('+212 600 000 000');
        const submit = async () => {
            const resP = page.waitForResponse((r) => r.url().endsWith('/tools/report-email') && r.request().method() === 'POST');
            await lead.locator('button.rcap-btn').click();
            return resP;
        };
        let res = await submit();
        if (res.status() === 429) {
            // throttle:tool-report = 3/min par IP (anti-spam) : la suite enchaîne 4 envois.
            await page.waitForTimeout(61_000);
            res = await submit();
        }
        const body = JSON.parse(res.request().postData() || '{}');
        expect(res.status(), await res.text()).toBe(200);
        expect(body.phone).toBe('+212 600 000 000');
        expect(body.cs_vid, 'lead linked to visitor').toBeTruthy();
        expect(body.cs_sid, 'lead linked to session').toBeTruthy();
        await expect(lead.locator('.rcap-msg--ok')).toBeVisible();

        // PDF : bouton de téléchargement (lien signé) → vrai PDF.
        const dl = lead.locator('.rcap-dl a');
        await expect(dl).toBeVisible();
        const pdfUrl = await dl.getAttribute('href');
        expect(pdfUrl).toContain('/tools/report-pdf/');
        const pdf = await page.request.get(pdfUrl);
        expect(pdf.status()).toBe(200);
        expect(pdf.headers()['content-type']).toContain('application/pdf');

        // Fin du rapport : le bouton principal ouvre WhatsApp (message pré-rempli).
        const endWa = page.locator('.srp-cta-btn--wa');
        await expect(endWa).toHaveAttribute('href', href);
        fs.appendFileSync(path.join(__dirname, '.results', 'analyzer-leads-emails.txt'), email + '\n');

        // Suivi : les clics CTA partent vers /api/track.
        await page.evaluate(() => window.csAnalytics && window.csAnalytics.flush());
        await page.waitForTimeout(800);
        const all = tracked.join('\n');
        expect(all).toContain('Analyseur : corriger avec un expert (WhatsApp)');
        expect(all).toContain('Analyseur : rapport complet par e-mail');
    });
}
