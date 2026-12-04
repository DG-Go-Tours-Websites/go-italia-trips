# SEO and launch checklist

## Built in (verify, don't rebuild)
- Fully server-rendered HTML, one `<h1>` per page (a test enforces it), semantic landmarks (`header`, `nav`, `main`, `footer`), skip link, descriptive link text.
- Unique `<title>` and meta description per page (edit in Admin), canonical URL, Open Graph + Twitter cards, per-page `noindex` toggle.
- JSON-LD: `TravelAgency` (all pages), `BreadcrumbList`, `FAQPage` (tour type pages, `/faqs` and packages with FAQs; the home page shows no FAQs so it has none), `TouristTrip` (packages; **no price Offer is emitted while a package is flagged Sample**), `Article` (guides).
- `/sitemap.xml` auto-generated (excludes drafts, noindex, thank-you, admin); `/robots.txt` blocks `/admin`, `/thank-you`, `/enquiry` and lists the sitemap. Filtered package listings (`?type=`/`?destination=`) are `noindex`.
- Images: WebP, `srcset`, width/height set (no layout shift), lazy below the fold, hero preloaded, alt text mandatory in admin. Fonts self-hosted, `font-display: swap`, preloaded. About 30 KB gzipped JS; the public CSS (91 KB, 16 KB gzipped) is inlined in each page. reCAPTCHA loads only when a form is used.
- Security headers, HTTPS HSTS header when served over HTTPS, `.htaccess` compression and long caching for `/build`.

## Lighthouse (latest run 2026-12-04, Lighthouse 13.7, Chrome headless)
Pages: the home page `/` and one package page `/packages/grand-sicily`, each at **mobile** (412x823, simulated slow 4G, 4x CPU) and **desktop**.
Run after the second goitaliatrips.com copy pass (urgency badges, landing pages, reviews). **Nothing is below 90 after the fixes below.**

| Page | Size | Perf | A11y | Best practices | SEO | Agentic | LCP | TBT |
|---|---|---|---|---|---|---|---|---|
| `/` | Mobile | 96 (93-98 over 6 runs) | 100 | 100 | 100 | 100 | 1.2 s | 170-240 ms |
| `/` | Desktop | 100 | 100 | 100 | 100 | 100 | 0.5 s | 30 ms |
| `/packages/grand-sicily` | Mobile | 97 | 100 | 100 | 100 | 100 | 2.3 s | 150 ms |
| `/packages/grand-sicily` | Desktop | 99 | 100 | 100 | 100 | 100 | 0.9 s | 10 ms |

CLS 0 everywhere. Before the fixes: home accessibility **89**, home SEO 92, home "Agentic browsing" **50**, best practices 96, home mobile performance 88-94 (TBT up to 470 ms); package accessibility 97.
The only audit still under 0.9 is home mobile **Total Blocking Time** (0.87, 220 ms): about 230 ms is Alpine starting on a ~2,100-element page
(the header mega menus alone are ~450 elements / 100 KB of HTML). Next step if it matters: render the mega menu panels on first open.

**What was fixed (2026-12-04):**
- Agentic browsing 50 + accessibility: the Google rating badge put `aria-label` on a plain `<div>` (prohibited). `<x-google-rating>` now adds `role="img"` when it is not a link.
- Contrast (all WCAG AA now): white on gold "Ask us a question" buttons -> dark text `#001C25`; crossed-out prices `black/40` -> `black/60`;
  "See it on Google" `#4285f4` -> `#1765cc`; coral "N people booked today" bar `#EF725E` -> `#BA5949` (4.55:1, was 2.9:1).
  The gold active menu link over the hero was measured against the white page body (the header is fixed and transparent): the transparent
  header now has a faint `from-black/35` gradient, so axe sees a photo background (and white menu text reads better on light photos).
- "Our team of Italian locals" link in body text was colour-only: now underlined.
- SEO link text: the three home "More Info" tour-type links read "More Info about X tours" for screen readers (`sr-only`; these cards are not in a carousel, see the gotcha below).
- Best practices: the colour logo had `width/height` of the white logo (975x256 vs the file's 923x236): wrong aspect ratio. `<x-logo-mark>` now sets each file's size.
- Package page: the trust-row faces image is 44x20 on the source too (low resolution on phones): served from a 2x copy, `public/images/it/trust-faces@2x.png`.
- Performance (home mobile TBT 290-470 ms -> 170-240 ms):
  - **Public CSS 134 KB -> 91 KB** (it is inlined in every page). Tailwind used to scan the admin views and the compiled-view cache, so every public page
    carried the admin's classes. Now `resources/css/base.css` holds fonts, tokens and all styles; `app.css` (public) = Tailwind + base, minus the admin
    views and the unused old home designs; `admin.css` (admin + login layouts) = Tailwind + base with everything. **Edit styles in `base.css`.**
  - Home sections below the fold are wrapped in `.cv-auto` (`content-visibility: auto`): A/B over 3 runs each, TBT 230-330 -> 170-210 ms, Speed Index 2.7 -> 2.2 s.
    Do not put `position: fixed` / parallax backgrounds inside a `.cv-auto` block (paint containment breaks them).
  - Carousels (`data-carousel`) measure their cards only when the row comes within 400px of the screen (IntersectionObserver), not on page load (forced layout).

**How it was measured.** The live host (Hostinger CDN) answers Lighthouse with `403`, so audit a local copy behind `scripts/lighthouse-proxy.mjs`,
which serves `public/` files directly with brotli and the production cache headers. The proxy now **keeps the browser's Host header**, so
`asset()`/`url()` links point at the proxy too (before, they went to :8000, bypassing it; best practices read 96 because of that).
```
APP_URL=http://127.0.0.1:8001 APP_DEBUG=false PHP_CLI_SERVER_WORKERS=4 php artisan serve --port=8000   # terminal 1
node scripts/lighthouse-proxy.mjs                                                                    # terminal 2 (project root)
curl -s -o /dev/null http://127.0.0.1:8001/                     # warm-up: the first request after a Blade edit / view:clear recompiles views
npx lighthouse http://127.0.0.1:8001/ --preset=desktop --view    # or omit --preset for mobile
```
MySQL must be running (XAMPP). Run each mobile test 2-3 times: a run straight after `view:clear` showed TTFB 7.3 s, LCP 6.8 s and a score of 63
(the server compiling templates), which never happens after a deploy (`php artisan optimize` caches views).

**Rules carried over from Go Germany Tours (still apply):**
- Any `x-video-bg` that is `position: fixed` needs `data-video-root` on its section, or its video loads at page load (home fell to 63 once).
- Do **not** put `sr-only` (absolutely positioned) text inside the home page carousels: Chrome then reports an off-screen card photo as the LCP element.

**Not covered:** other pages (landing pages, tour types, cities, contact) were not audited this time.

## Before launch
- [ ] Replace every `[CONFIRM: ...]`, SAMPLE and PLACEHOLDER item (CONTENT_TO_CONFIRM.md).
- [ ] Real **reCAPTCHA keys** (domain registered), test keys removed.
- [x] Legal company name set ("Go German Tours"; it appears in the consent text).
- [ ] Terms and Privacy **reviewed by a lawyer**; bump the terms version.
- [ ] Phone/email/address set; notification emails set and a real enquiry email received.
- [ ] GTM ID set; conversion fires once on `/thank-you` (Tag Assistant). GHL: `ghl:setup`, `ghl:test`, one live enquiry appears with UTMs.
- [ ] `APP_ENV=production`, `APP_DEBUG=false`, HTTPS forced, `www`/non-www redirect chosen, canonical host matches.
- [ ] Search Console: verify domain, submit `sitemap.xml`; check Coverage/Enhancements for structured data.
- [ ] Rich Results Test on `/faqs` (FAQ) and one package.
- [ ] Titles <= 60-70 chars, descriptions 120-160 chars, unique; share image set; favicon set.
- [ ] Every image has meaningful alt text; photo credits page still linked (CC BY).
- [ ] Mobile check at 360, 768, 1280: no horizontal scroll, tap targets, sticky header, modal, quiz.
- [ ] Keyboard-only pass through the quiz and forms (focus visible); contrast AA (palette is checked: tangerine is never used for small text on white).
- [ ] Google Ads: message match (H1/sub-heading edited per campaign in Admin > Pages > Home), click-to-call number shown, final URL with UTM suffix, auto-tagging on.
- [ ] 404 page, `/robots.txt`, `/sitemap.xml` open on the live domain.
- [ ] Cookie/consent banner needs for your target markets reviewed (US ads only is lighter; EU/UK visitors need more). Not built.
