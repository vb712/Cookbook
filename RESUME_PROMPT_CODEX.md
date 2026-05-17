# Resume Prompt — CookBook Asset Sourcing (Phase 4 cont. → Phase 10)

Copy everything below the divider into Codex / Copilot Chat with **Playwright MCP** enabled.
The earlier run crashed at Phase 4 on `page.waitForEvent("download")` timeout — this prompt fixes that by switching to direct URL interception, and skips work already completed by Claude.

---

You are continuing an in-progress asset sourcing job at `c:\Users\icy\Desktop\cookbook`.

## What is already done — DO NOT REDO THESE

- ✅ Phase 0 (read PRD.md, DESIGN.md)
- ✅ Phase 1 (folder tree, CREDITS.md, ASSETS_MANIFEST.json)
- ✅ Phase 2 (5 fonts self-hosted)
- ✅ Phase 3 (5 paper textures)
- ✅ Phase 4a (Open Doodles full pack — extracted to `public/img/doodles/opendoodles/`)
- ✅ Phase 6 (11 wave + blob dividers — hand-coded SVGs)
- ✅ Phase 7b (5 squiggle SVGs)
- ✅ Phase 9 (To-Generate section added to CREDITS.md)

Read `CREDITS.md` and `ASSETS_MANIFEST.json` to confirm before proceeding.

## What you must do

Run the phases below **in order**. After each phase, append entries to `CREDITS.md` and `ASSETS_MANIFEST.json`. Verify each file is `> 1KB` before logging.

### Rules (re-stated)

- **Do not use `page.waitForEvent("download")` with default timeout** — that's what crashed the previous run. Instead:
  - Find the actual download URL by inspecting the link's `href` or watching network requests with `page.on("request")`.
  - Download via Playwright's APIRequestContext: `const buf = await request.get(url).then(r => r.body())`, then write to disk with Node `fs.writeFileSync`.
  - For sites that redirect to a CDN before serving the file, follow the redirect (`maxRedirects: 5`) before requesting the body.
- No account creation. If login is required, pause and ask the user to log in in the open browser window, then say "continue."
- 1–2 second wait between same-domain requests.
- Lowercase kebab-case filenames, no spaces, no unicode.
- Do not edit any code files (`tailwind.config.js`, Blade templates, etc.). Asset folders + `CREDITS.md` + `ASSETS_MANIFEST.json` only.

---

### Phase 4b — OpenMoji food SVGs (direct download, no browser needed)

The full OpenMoji SVG color pack is on GitHub releases. Skip the website's interactive page entirely.

1. Make a direct HTTPS GET to:
   `https://github.com/hfg-gmuend/openmoji/releases/download/15.1.0/openmoji-svg-color.zip`
   (If 15.1.0 returns 404, fetch `https://api.github.com/repos/hfg-gmuend/openmoji/releases/latest`, parse the JSON, find the asset named `openmoji-svg-color.zip`, and use that URL.)
2. Save to `public/img/doodles/openmoji-svg-color.zip`.
3. Extract to `public/img/doodles/openmoji-all/`.
4. Filter to food-only by Unicode codepoint. Keep only files whose hex codepoint (the filename before `.svg`) falls in any of these ranges:
   - `1F32D` to `1F37F` (food & drink)
   - `1F950` to `1F96F` (more food)
   - `1F9C0` to `1F9CB` (cheese, takeout, beverage extras)
   - `2615` (hot beverage)
5. Move only the matching files into `public/img/doodles/openmoji-food/`.
6. Delete `public/img/doodles/openmoji-all/` and the zip file to reclaim space.
7. Count the surviving files; log: `OpenMoji food subset (N SVGs) | https://openmoji.org/ | CC BY-SA 4.0 | y (attribution required)`.
8. Append CC BY-SA 4.0 attribution line to `CREDITS.md`: `Emojis designed by OpenMoji — the open-source emoji and icon project. License: CC BY-SA 4.0`.

### Phase 4c — unDraw illustrations (8 SVGs, browser needed for color)

1. Navigate to `https://undraw.co/illustrations`.
2. Set the brand color (top-left swatch) to `#D14B3D`. This recolors every illustration before download.
3. Search each term below, click the result, click the SVG download button. If a search returns no good match, skip and note in CREDITS as "skipped: no match."

   | Search term | Filename |
   |---|---|
   | `cooking` | `undraw-cooking.svg` |
   | `chef` | `undraw-chef.svg` |
   | `salad` | `undraw-salad.svg` |
   | `groceries` | `undraw-groceries.svg` |
   | `breakfast` | `undraw-breakfast.svg` |
   | `meal` | `undraw-meal.svg` |
   | `recipe` | `undraw-recipe.svg` |
   | `coffee` | `undraw-coffee.svg` |

4. Save all to `public/img/doodles/undraw/`.
5. Log each: `... | https://undraw.co | unDraw License (free, no attribution required) | n`.

### Phase 5 — Food photos (24 photos, Unsplash primary, Pexels fallback)

Critical: previous run timed out waiting for the download event. Use the URL-intercept approach instead.

For each cuisine slug:

| Slug | Search query | Filenames |
|---|---|---|
| `pasta` | `italian pasta rustic` | `pasta-1.jpg`, `pasta-2.jpg`, `pasta-3.jpg` |
| `salad` | `fresh salad bowl overhead` | `salad-1.jpg` ... `salad-3.jpg` |
| `curry` | `indian curry bowl warm` | `curry-1.jpg` ... `curry-3.jpg` |
| `breakfast` | `breakfast pancakes coffee` | `breakfast-1.jpg` ... `breakfast-3.jpg` |
| `dessert` | `chocolate dessert rustic` | `dessert-1.jpg` ... `dessert-3.jpg` |
| `soup` | `soup bowl moody warm` | `soup-1.jpg` ... `soup-3.jpg` |
| `pizza` | `pizza wooden board` | `pizza-1.jpg` ... `pizza-3.jpg` |
| `mexican` | `tacos mexican food overhead` | `mexican-1.jpg` ... `mexican-3.jpg` |

Process per slug:

1. Navigate to `https://unsplash.com/s/photos/{url-encoded-query}`.
2. Wait for image grid to load (`page.waitForSelector('figure')`).
3. Pick the top 3 thumbnails whose visual tone matches DESIGN.md §10.3 (warm, cream/wood backgrounds — reject stark white, neon, cold blue, or graphic flat).
4. For each chosen image, get its full download URL by either:
   - Clicking the photo to open the detail page, then reading the `href` of the "Download free" button (it's a direct `images.unsplash.com/...` URL), OR
   - Reading the `srcset` of the figure's `<img>` and picking the largest `?w=` variant.
5. Download the URL using `context.request.get(url).body()` — **NOT** by clicking and waiting for a download event.
6. Save as `public/img/recipes/{slug}-{n}.jpg`.
7. Record photographer name (from the page) and source URL in CREDITS.md.
8. If fewer than 3 acceptable matches on Unsplash, supplement from Pexels: `https://www.pexels.com/search/{query}/`, same URL-intercept approach.

Pace: 2 seconds between requests to the same domain.

### Phase 7a — Doodle icon pack (one pack only, choose best available)

1. Navigate to `https://www.svgrepo.com/collection/doodle-icons/`.
2. Look for a "Download all" button at the top of the collection. If present, click it, capture the download URL via network log, fetch with APIRequestContext, save to `public/img/icons/svgrepo-doodle.zip`, extract to `public/img/icons/svgrepo-doodle/`.
3. If no bulk download, manually grab the first 30 icons (1 per page interaction is too slow — open each in a tab and read the SVG source from the textarea on the icon detail page, write to a local file).
4. Log: `public/img/icons/svgrepo-doodle/** | https://www.svgrepo.com/collection/doodle-icons/ | CC0 (verify per icon) | n`.
5. If SVGRepo fails, fall back to `https://www.streamlinehq.com/icons/freebies` — but only download the truly free subset, no account creation.

### Phase 8 — Lottie animations (3 files, login required)

1. Navigate to `https://lottiefiles.com/search?q=cooking+doodle&category=animations`.
2. Pick 3 animations matching:
   - (a) doodle-style cooking pot with steam loop
   - (b) ingredients floating loop
   - (c) hand-drawn checkmark for shopping list completion
3. Each download requires a free LottieFiles account. If not signed in, pause and say to the user: **"LottieFiles needs a login — please log in in the open browser window, then say 'continue.'"** Do not create an account yourself.
4. Once logged in, download each as `.json`. Save to:
   - `public/img/lottie/cooking.json`
   - `public/img/lottie/ingredients.json`
   - `public/img/lottie/checkmark.json`
5. Log each: `... | https://lottiefiles.com | Lottie License (verify per file — most are free for commercial use) | varies`.

### Phase 10 — Final report

After all phases run, print a single summary table:

| Category | Files added this run | Total in folder | Total size | Sources used | Manual follow-ups |
|---|---|---|---|---|---|

Then print the new lines added to `CREDITS.md` so the user can review attribution.

Then write one line to chat:
`Resume complete. All sourceable assets gathered. Manual: hero illustrations via Gemini/Midjourney (see CREDITS.md To-Generate section).`

Do not start editing Blade templates, Tailwind config, or any code. Stop here.
