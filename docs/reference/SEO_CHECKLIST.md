# SEO and launch checklist

## Built in (verify, don't rebuild)
- Fully server-rendered HTML, one `<h1>` per page (a test enforces it), semantic landmarks (`header`, `nav`, `main`, `footer`), skip link, descriptive link text.
- Unique `<title>` and meta description per page (edit in Admin), canonical URL, Open Graph + Twitter cards, per-page `noindex` toggle.
- JSON-LD: `TravelAgency` (all pages), `BreadcrumbList`, `FAQPage` (tour type pages, `/faqs` and packages with FAQs; the home page shows no FAQs so it has none), `TouristTrip` (packages; **no price Offer is emitted while a package is flagged Sample**), `Article` (guides).
- `/sitemap.xml` auto-generated (excludes drafts, noindex, thank-you, admin); `/robots.txt` blocks `/admin`, `/thank-you`, `/enquiry` and lists the sitemap. Filtered package listings (`?type=`/`?destination=`) are `noindex`.
- Images: WebP, `srcset`, width/height set (no layout shift), lazy below the fold, hero preloaded, alt text mandatory in admin. Fonts self-hosted, `font-display: swap`, preloaded. About 30 KB gzipped JS; the public CSS (91 KB, 16 KB gzipped) is inlined in each page. reCAPTCHA loads only when a form is used.
- Security headers, HTTPS HSTS header when served over HTTPS, `.htaccess` compression and long caching for `/build`.

## Lighthouse (latest run 2026-12-09 on Go Italia Trips, Chrome headless; the runs below this block are the older Germany-era history)
**2026-12-09 run (Go Italia Trips, local copy through `scripts/lighthouse-proxy.mjs`).** Pages: `/` and `/packages/chauffeured-rome-amalfi-coast`, each at mobile and desktop. **Nothing is below 90 after the fixes below.**

| Page | Size | Perf | A11y | Best practices | SEO | LCP |
|---|---|---|---|---|---|---|
| `/` | Mobile | 96 | 100 | 100 | 100 | 1.1 s |
| `/` | Desktop | 100 | 96 | 100 | 100 | 0.4 s |
| `/packages/chauffeured-rome-amalfi-coast` | Mobile | 95 | 100 | 100 | 100 | 2.8 s |
| `/packages/chauffeured-rome-amalfi-coast` | Desktop | 98 | 100 | 100 | 100 | 1.2 s |

**Before the fixes:** package mobile performance **88** (LCP 3.7 s; also 88-91 on repeat runs), home accessibility/best practices/SEO 93/92/92, package best practices 96.
**What was fixed:**
- Package page mobile LCP: the itinerary's day photos (about 500 KB) were fetched at page load next to the hero photo, because they sit within Chrome's lazy-load distance. Each day row now has `content-visibility: auto` (+ `contain-intrinsic-size`), so only the rows near the screen load their photo (LCP 3.5 s to 2.8 s, score 88 to 95). Blocking those photos in a test gave the same result, which is how it was traced. Rule: a long list of photos below the hero needs `content-visibility: auto`, or it competes with the hero photo on slow connections.
- Header logo: `logo-color.png` (117 KB) replaced by `logo-color.webp` (31 KB, 780x205); `.site-logo` carries `aspect-ratio: 975 / 256` (clears Lighthouse's "image aspect ratio" check).
- Contrast: gold "Ask Us A Question" buttons now use dark text (white on gold was 1.7:1); struck-through "was" prices are `text-black/60` (was 2.8:1).
- Link text: the home tour cards said "More Info" (3 links); they now read "Explore <tour type>". The "Our team of Italian locals" link in the intro is underlined (a link inside text needs more than colour).
- Test proxy: `scripts/lighthouse-proxy.mjs` now forwards the visitor's Host header, so asset links stay on :8001 and Chrome no longer logs CORS errors (best practices reads 100, not the old 92-96).
**Still open (not a score problem):** home desktop accessibility is 96 because of one `color-contrast` item: the active "Home" menu link is gold (#efc16d) while the header is transparent over the photo. Lighthouse reads the background as white; over the dark photo it is readable, but this was not verified in a browser. If it should be fixed, make the active link white with a gold underline on the transparent header (`resources/css/app.css`, `.main-nav [aria-current='page']`). Home mobile TBT is 170-250 ms (green, score 96-98).
**How to run it for Italia:** MySQL running (XAMPP), then `APP_URL=http://127.0.0.1:8001 php artisan serve --host=127.0.0.1 --port=8000` and `node scripts/lighthouse-proxy.mjs`, then `npx lighthouse http://127.0.0.1:8001/ --preset=desktop` (omit `--preset` for mobile). Mobile package scores move by about 3 points between runs; run it three times. The live temporary host was not audited (the host answers Lighthouse with 403 on the Germany site; check PageSpeed Insights on the live URL instead).

### Older runs (Go Germany Tours, 2026-11)
**2026-11-25 run (after the Königssee hero photo + video swap, the package-row carousels, the white About partners strip and the per-country phone check): nothing below 90, no fixes needed.** Home mobile 100 (LCP 1.2 s, TBT 30 ms, CLS 0.012, Speed Index 1.5 s), home desktop 100 (CLS 0.018), package mobile 98 (LCP 2.5 s, CLS 0.001), package desktop 100; accessibility 100 and SEO 100 on all four; best practices 96 (proxy artefact, see below).

### 2026-12-04 run (Lighthouse 13.7, Chrome headless)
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
