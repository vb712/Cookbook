# DESIGN.md

# CookBook — Visual Design System

> Reference direction: Ghia Recipes (LAIN UI/UX, Dribbble).
> Aesthetic in one line: **"1970s editorial cookbook zine + modern doodle stickers + paper-cut illustration."**
>
> This document is the single source of truth for visual decisions. Everything in the PRD (Landing, Explore, Recipe Details, Dashboard, Meal Planner, Favorites, Shopping List, Profile) follows the tokens, components, and motion rules below.

---

## 1. Design Concept

The product PRD asks for *"premium doodle/cartoon, fun, cartoon cookbooks, Pinterest recipe cards."* The Ghia reference shows *"retro editorial, bold display serifs, sticker labels, paper textures, wavy dividers."*

We fuse the two into one identity:

| Layer | Direction |
|---|---|
| Base canvas | Warm cream paper + grain texture, rich saturated accents |
| Typography | Big retro display serif headlines + handwritten doodle accent + clean readable body |
| Illustration | Paper-cut/cut-out cookbook art, hand-drawn doodles, squiggle paths, sticker badges |
| Layout | Editorial / magazine grids with wavy section dividers, tilted "scrapbook" cards |
| Motion | Subtle bounce, parallax stickers, scroll-triggered reveal, ingredient float |

The result: a recipe app that feels like a **handmade modern zine** — not a SaaS dashboard, not a generic doodle template.

---

## 2. Color Palette

All tokens defined as Tailwind theme extensions. Use HEX in `tailwind.config.js`.

### 2.1 Core canvas
```
Cream Paper      #F5EBD8   bg base, primary surface
Warm Ivory       #FAF3E3   cards on cream
Charcoal Ink     #1F1A14   primary text
Soft Espresso    #3C2A1E   secondary text, deep accents
```

### 2.2 Brand accents (matched to Ghia reference)
```
Maroon Wine      #6A1B1A   hero blocks, dark sections, sticker fills
Tomato Red       #D14B3D   primary CTA, "spicy" tags
Burnt Orange     #E27849   warm highlights, hover states
Mustard Sun      #E8B53B   yellow stickers, badges, ratings
Sage Green       #7B8E5C   vegetarian tags, success, plant labels
Forest Olive     #3F4A2A   secondary dark, "leafy" sections
Dusty Rose       #D8A28A   soft accent, "sweet" tags
Cocoa Brown      #4A2C1A   chocolate/dessert tags, footer
```

### 2.3 Functional
```
Success          #5E7A3C   (variant of sage)
Warning          #E8B53B   (mustard)
Error            #B83227   (deep tomato)
Info             #6A1B1A   (wine — reuse)
```

### 2.4 Section pairings (use these together — never invent new pairs)
- **Hero / Landing top**: Maroon Wine bg + Cream text + Mustard accent
- **Recipe grid**: Cream Paper bg + Charcoal text + Tomato CTAs
- **AI / Meal Planner**: Forest Olive bg + Cream text + Burnt Orange CTAs
- **Shopping List**: Warm Ivory + Sage tags + Cocoa checkmarks
- **Footer**: Cocoa Brown + Cream + Mustard links

---

## 3. Typography

Three font roles. All free via Google Fonts.

### 3.1 Display (headlines, "GHIA RECIPES"-scale moments)
**`Fraunces`** — weight 900, optical size 144, slant 0, soft variant. Use for H1/H2 only. Ultra-tight tracking (-0.02em). Optional alternates: **`Boldonse`**, **`Stint Ultra Expanded`**, **`Recoleta`** (paid), or **`DM Serif Display`** as fallback.

```html
<h1 class="font-display text-[12vw] leading-[0.85] tracking-tight">
  COOK<br/>BOOK
</h1>
```

### 3.2 Doodle accent (sticker labels, hand-written notes, "MELON-IAL"-style chips)
**`Caveat`** weight 700 — for handwritten quotes and sticker callouts. Pair with **`Shadows Into Light Two`** for variation.

For the chunky retro sticker chip label (the "MELON-IAL" cream-on-green chip in the reference): use **`Familjen Grotesk`** or **`Archivo`** all-caps, weight 700, tracking 0.08em — set inside a rounded rectangle.

### 3.3 Body
**`Inter`** weight 400/500/600. Line height 1.6. Size 16/18 base.

### 3.4 Type scale (`rem`)
```
display-xl   8.0   (hero, desktop only)
display-lg   5.0
display-md   3.5
h1           2.75
h2           2.25
h3           1.75
h4           1.375
body-lg      1.125
body         1.0
body-sm      0.875
caption      0.75   uppercase, tracking 0.08em
```

### 3.5 Tailwind setup
```js
fontFamily: {
  display: ['Fraunces', 'serif'],
  doodle:  ['Caveat', 'cursive'],
  sans:    ['Inter', 'system-ui', 'sans-serif'],
  chip:    ['Archivo', 'sans-serif'],
}
```

---

## 4. Texture, Pattern & Backgrounds

These layers are what turn a flat doodle UI into an award-winning editorial feel.

1. **Paper grain** — global overlay, 4–6% opacity, `mix-blend-multiply`. Apply once on `<body>`. Source: see §10.
2. **Hand-drawn squiggle paths** — SVG, used as section accents and around stickers (the curly "CLARITY IN EVERY SIP" path in the reference).
3. **Wavy section dividers** — cream-on-maroon and maroon-on-cream organic wave SVGs at the top/bottom of dark hero sections.
4. **Subtle doodle pattern** — single-color repeating dot/squiggle on hero block backgrounds, ~6% opacity.
5. **Halftone / risograph fleck** — optional, 8% opacity layer on dark hero blocks for printed-zine feel.

Layer order (back to front):
```
[solid color]
[doodle pattern @ 6%]
[risograph fleck @ 8%]
[content]
[paper grain @ 5%]   ← global, position: fixed
```

---

## 5. Layout System

### 5.1 Grid
- **12-column** desktop grid, gutters `24px`, max-width `1280px`.
- **8-column** tablet grid.
- **4-column** mobile.
- Recipe cards on Explore use a **"scrapbook" grid**: mostly aligned but with intentional small rotations (`-2deg` to `+2deg`) and offset heights to break the grid.

### 5.2 Wavy section transitions
Every full-bleed colored section ends in an SVG wave (not a clean rectangle). This is the single most "Ghia"-defining layout pattern.

```html
<section class="bg-wine text-cream pb-0">
  ...
  <svg viewBox="0 0 1440 120" class="block w-full">
    <path d="M0,80 C240,20 480,140 720,80 C960,20 1200,140 1440,80 L1440,120 L0,120 Z" fill="#F5EBD8"/>
  </svg>
</section>
```

### 5.3 Bento blocks
Dashboard and Landing feature-grid use **asymmetric bento**: one large card + 2–3 small cards, mixed background colors from the palette.

### 5.4 Tilted scrapbook elements
Sticker labels, polaroid recipe thumbnails, sticky notes — all use `rotate(-3deg ... +5deg)` for a hand-pinned feel. Hover state straightens them: `rotate(0)`.

---

## 6. Components

Every component is a Blade partial. List below is the visual spec — Alpine.js handles interactions.

### 6.1 Sticker label (the "MELON-IAL" chip)
- Rounded rectangle, 8px radius
- 2px solid outline matching fill color but darker by 20%
- All caps, `Archivo` 700, tracking 0.08em, size 0.875rem
- Padding `8px 14px`
- Rotated `-2deg`, hover `0deg` with 200ms ease-out
- Use for: filter chips, dietary tags, "30 MIN", "VEGETARIAN", "AI PICK"

### 6.2 Recipe card (scrapbook polaroid)
```
[ thumbnail with rounded-2xl corners ]
[ overlay sticker: cuisine tag, top-left, rotated -3deg ]
[ overlay sticker: time / calories, top-right ]
[ title in display font, max 2 lines ]
[ short caveat-script tagline below title ]
[ row: 3 ingredient pill tags ]
[ bottom row: favorite heart + match% badge ]
```
- Background: `Warm Ivory`
- Shadow: paper-cut style — solid offset shadow `4px 6px 0 #1F1A14` (no blur), not soft
- Border: 1.5px solid `Charcoal Ink`
- Hover: lift `translate(-2px, -2px)`, shadow grows to `8px 10px 0`, ingredient pills bounce in sequence

### 6.3 Primary CTA button
- Tomato Red fill, Cream text
- Display font, all caps, weight 700, tracking 0.04em
- Padding `14px 28px`, radius `999px` (full pill)
- Hard offset shadow `4px 4px 0 #1F1A14`
- Hover: shadow collapses to `2px 2px 0`, button shifts `+2px +2px`
- Optional doodle squiggle SVG underline on important CTAs

### 6.4 Secondary "ghost" CTA
- Transparent fill, 2px Charcoal border, Charcoal text
- Same pill radius
- Hover: fills with Mustard Sun

### 6.5 Floating navbar
- Cream pill-shaped bar floating at top `top-6 left-1/2 -translate-x-1/2`
- 2px Charcoal border, hard offset shadow
- Logo (doodle-style wordmark) left, nav links center, profile/cart right
- Becomes sticky-compact on scroll (Alpine.js scroll listener — shrinks padding from `py-4` to `py-2`)

### 6.6 Wavy section banner
- Used for "POUR WITHOUT REGRET / SIP WITH INTENTION" equivalent
- Two-tone sticker (sage outer, cream inner) with display-serif text inside
- Rotated `-1deg`
- Use for tagline moments on Landing and Recipe Details

### 6.7 Ingredient pill (interactive, draggable)
- Soft rounded pill, sage or mustard fill based on category
- Small doodle icon on the left (vegetable/spice/dairy doodle SVG)
- On Meal Planner: draggable using Alpine `x-on:dragstart`
- Hover: gentle wiggle animation (rotate keyframe -2 / +2 / 0)

### 6.8 Sticky doodle note
- Yellow square `Mustard Sun` bg, rotated `+3deg`, hard shadow
- Caveat-script handwritten text
- Use for: AI tips, "Did you know?" callouts, empty-state messages
- Has a small SVG "tape" element at the top center

### 6.9 Squiggly underline accent
- Use under section headings for the "hand-drawn" feel
- 2 variants: thick mustard, thin tomato
- SVG path, animated draw on scroll-in (1.2s ease-out, `stroke-dasharray`)

### 6.10 Wave / curl text path
- Used like the "FROM THE GHIA COMMUNITY" curl in the reference
- SVG `<textPath>` along a curved `<path>`
- Used on Landing community section and Recipe Detail "similar recipes" header

### 6.11 Meal Planner day card
- 7 day cards in a row, each is a "polaroid sheet" stacked vertically
- 3 drop zones inside: Breakfast / Lunch / Dinner with doodle icons
- Empty zone: dashed Charcoal border + Caveat-script placeholder "drop a recipe here"
- Filled zone: mini recipe card

### 6.12 Shopping list item
- Checkbox is a custom doodle-style hand-drawn check (SVG), not native
- On check: line strikes through with a wobbly hand-drawn SVG line, text fades to 40%
- Items grouped under sticker-style category headers (Vegetables / Dairy / etc.)

### 6.13 Nutrition stat card
- Animated number counter (Alpine counter directive)
- Big display-serif number, small Caveat-script label below
- Mini doodle illustration on the right (carrot for veg, dumbbell for protein, etc.)
- Optional: small SVG progress arc with hand-drawn stroke

### 6.14 Hero illustration block
- Layered paper-cut composition: bottle/jar in center, doodle ingredients orbiting, squiggle paths, tilted stickers
- Subtle parallax on mouse move (Alpine + JS — `mousemove` shifts layers by `translate(x*0.02, y*0.02)`)

---

## 7. Motion & Interaction

Framer-Motion-inspired, implemented with **Alpine.js + CSS transitions** (or `motion.dev` if you want JS-driven).

### 7.1 Global rules
- Default easing: `cubic-bezier(0.34, 1.56, 0.64, 1)` (slight overshoot / bounce)
- Default duration: 220ms for hovers, 600ms for entrances, 1200ms for hero reveal
- Respect `prefers-reduced-motion` — gate all non-essential motion

### 7.2 Patterns
| Pattern | Where | Implementation |
|---|---|---|
| Sticker straighten on hover | All rotated chips, cards | `transition-transform`, `hover:rotate-0` |
| Paper-cut shadow grow | CTAs, cards | shadow offset increases on hover |
| Sequential pill bounce | Recipe card hover | Alpine `x-init` with staggered `setTimeout` |
| Squiggle draw-in | Section headings | `stroke-dasharray` animated on `IntersectionObserver` |
| Sticky note tape sway | Doodle notes | CSS keyframe `rotate` ±1deg, 4s infinite |
| Number count-up | Nutrition stats | Alpine `x-data` counter incrementing on `intersect` |
| Recipe drag | Meal Planner | Native HTML5 drag + Alpine state |
| Floating ingredients | Hero | CSS keyframes, 6–10s float loops, varied delays |
| Scroll-triggered reveal | All sections | Alpine `x-intersect` + opacity/translate |
| Page transition | Route change | Cream paper "wipe" overlay slides up |

### 7.3 What NOT to do
- No flashy particle explosions
- No video backgrounds
- No skeuomorphic 3D
- No drop-shadow blur on cards (always hard offset shadow — that's the look)

---

## 8. Page-by-Page Visual Direction

### 8.1 Landing
1. **Floating navbar** (cream pill, top center)
2. **Hero** — Maroon Wine full-bleed, giant Fraunces "COOK BETTER. PLAN SMARTER. EAT HAPPIER." (mimics "GHIA RECIPES" scale). Two paper-cut bottle/jar illustrations flanking. Squiggle path snaking from one side. Two CTAs: Tomato "Explore Recipes" + ghost "Generate Meal Plan." Ends in cream wave.
3. **Tagline banner** — Sage/cream sticker on cream bg: "COOK WITHOUT STRESS / EAT WITH INTENTION" (rotated -1deg).
4. **Featured recipes** — 3 scrapbook polaroid cards, slightly rotated.
5. **AI meal planner showcase** — Forest Olive section, hand-drawn arrow doodles pointing to UI mockup, sticker labels around it. Ends in cream wave going back to cream.
6. **Features bento grid** — 5 mixed-color cards (ingredient search / AI planner / shopping list / favorites / nutrition).
7. **Community section** — Curved "FROM THE COOKBOOK KITCHEN" wave text, 5 community recipe stickers laid out like the reference's community wall.
8. **Pour-without-regret-style banner** — repeat the tagline sticker for visual rhythm.
9. **Footer** — Cocoa Brown, Cream wordmark, doodle illustrations of bottles/utensils, newsletter signup with doodle button.

### 8.2 Explore Recipes
- Sticky filter bar of sticker-style chips
- Search input as a doodle-bordered cream pill, Caveat-script placeholder "what are you craving?"
- Recipe grid in scrapbook layout (cards 3-up desktop, slightly tilted)
- "Trending" pinned at top with mustard sticker badges
- Empty state: doodle illustration of empty plate + Caveat "no recipes match — try a different ingredient"

### 8.3 Recipe Details
- Top: huge polaroid-framed hero image, rotated -2deg, with tape SVG at corners
- Sticker overlays: cuisine, cook time, calories, dietary tags
- Title: Fraunces display, "italian" subtitle in Caveat-script
- Two-column body: left = ingredient checklist (each ingredient with doodle icon), right = step-by-step instructions in numbered scrapbook cards
- Floating "Save to favorites" button — heart doodle, becomes filled tomato on click
- Bottom: "You might also like" with curl text path heading + 3 similar recipe cards
- "Cook Mode" CTA opens fullscreen step view with big serif step numbers and Caveat-script tips

### 8.4 Dashboard
- Welcome message in Caveat-script: "Hey, Sudhanshu! Here's what's cooking."
- Bento grid:
  - Large card: AI suggestion of the day (Maroon bg)
  - Medium: This week's meal plan preview (Sage bg)
  - Small: Favorites count, recipes cooked, nutrition snapshot
- Sticky doodle note: "Pro tip from CookBook AI: …"
- Recent activity feed as scrapbook timeline

### 8.5 Meal Planner
- 7-day horizontal scroll of day cards (polaroid sheets)
- Side drawer: ingredient/recipe library, draggable pills
- Top right: "Generate AI Plan" CTA in tomato
- Bottom: doodle illustration of a calendar with ingredients floating
- Drag feedback: dragged item gets a tilt + scale + shadow boost

### 8.6 Favorites
- Pinterest-style masonry of scrapbook cards
- Collection tabs at top as sticker chips (all caps, sage/mustard variants)
- "Create new collection" tile is dashed-border placeholder with a "+" doodle

### 8.7 Shopping List
- Header in display serif: "Your Shopping List"
- Subtitle in Caveat-script: "Pantry-aware, AI-generated, ready to roll"
- Items grouped under category sticker headers (Vegetables, Dairy, etc.)
- Each item is a wide pill with a doodle checkbox left, ingredient name, quantity right
- Completed items wobble-strikethrough, fade to 40%
- Sticky "Export / Share" button bottom right (mustard)

### 8.8 Profile
- Polaroid-style avatar frame (rotated)
- Dietary preference: row of sticker chips (toggleable)
- Allergies: tomato-red chips, prefix doodle icon
- Save button: tomato CTA with hard offset shadow

---

## 9. Iconography

Avoid Heroicons/Lucide (too clean for this style). Use:
- **Streamline Doodle / Streamline Hand-drawn** (free tier on streamlinehq.com)
- **Iconscout Hand-drawn pack** (free with attribution)
- **OpenMoji** for food emoji as SVG (openmoji.org — free, CC license)
- **Custom hand-drawn SVGs** for hero/illustration moments — easiest source: trace from Procreate or use `vectorizer.io` on hand-drawn sketches

Icon spec: 1.5px stroke, rounded line caps, slight imperfection — no clinical geometric icons.

---

## 10. Where to Get Assets

### 10.1 Paper textures & grain (free, commercial use)
- **Lost & Taken** — lostandtaken.com (paper, grain, kraft)
- **Transparent Textures** — transparenttextures.com (looping patterns)
- **Subtle Patterns** — toptal.com/designers/subtlepatterns
- **Unsplash** — search "kraft paper", "cream paper", "old paper texture"
- **Texture Labs** — texturelabs.org (free hi-res textures with email)
- **Free Stock Textures** — freestocktextures.com

### 10.2 Doodle / hand-drawn illustrations (free)
- **Open Doodles** — opendoodles.com (free, MIT license — perfect base set)
- **Doodle Ipsum** — doodleipsum.com (placeholder doodle imagery)
- **unDraw** — undraw.co (recolorable SVGs — change colors to palette)
- **Storyset** — storyset.com (free customizable illustrations, Freepik license)
- **Blush.design** — blush.design (free + paid customizable scenes)
- **DrawKit** — drawkit.com (free hand-drawn icon/illustration packs)
- **Humaaans by Pablo Stanley** — humaaans.com (free SCSS-customizable people)

### 10.3 Food/recipe photography (free, commercial use)
- **Unsplash** — unsplash.com/s/photos/food (best quality, free)
- **Pexels** — pexels.com/search/food
- **Pixabay** — pixabay.com/images/search/food
- **Foodiesfeed** — foodiesfeed.com (food-specific stock)
- **StockSnap** — stocksnap.io/search/food
- **Burst by Shopify** — burst.shopify.com (commercial-friendly)

Post-process every photo with a slight warm/desaturated filter so it matches the cream-paper palette. Suggested LUT: -10 saturation, +5 warmth, +3 contrast, light grain.

### 10.4 Paper-cut / collage / risograph illustration sources
- **Freepik** — search "risograph illustration", "paper cut food", "vintage kitchen illustration" (attribution required on free)
- **Vecteezy** — vecteezy.com — similar pool
- **Creative Market** — paid, very high quality vintage kitchen packs
- **Etsy** — search "retro cookbook clipart" (paid, $5–15 per pack, commercial license)
- **The Noun Project** — thenounproject.com (icons, $40/yr unlimited)

For the **bottle/jar paper-cut illustrations** like Ghia uses: generate with Gemini image generation or Midjourney using prompt:
```
"vintage 1970s paper-cut illustration of a glass jar/bottle of marinara, warm
maroon and cream tones, risograph print texture, soft shadow, isolated on cream
paper background, editorial cookbook style"
```

### 10.5 Wavy SVG divider generators
- **Haikei** — haikei.app (free, exports SVG — best wave generator)
- **Get Waves** — getwaves.io
- **Shape Divider App** — shapedivider.app

### 10.6 Squiggle / hand-drawn SVG generators
- **Squigglevision** style: draw in Excalidraw (excalidraw.com), export SVG
- **Rough.js** — roughjs.com (programmatic hand-drawn shapes — useful for borders that look hand-drawn)
- **Rough Notation** — roughnotation.com (animated hand-drawn annotations on text — drop-in JS)

### 10.7 Lottie animations (subtle scene loops)
- **LottieFiles** — lottiefiles.com — search "food doodle", "cooking", "ingredients"
- Use sparingly — 2–3 across the app max

### 10.8 Fonts (all free, Google Fonts unless noted)
- **Fraunces** — fonts.google.com/specimen/Fraunces
- **Caveat** — fonts.google.com/specimen/Caveat
- **Inter** — fonts.google.com/specimen/Inter
- **Archivo** — fonts.google.com/specimen/Archivo
- **Boldonse** — fonts.google.com/specimen/Boldonse (newer, retro display)
- **Shadows Into Light Two** — fonts.google.com/specimen/Shadows+Into+Light+Two
- Premium alternatives if budget allows: **Recoleta**, **GT Sectra**, **Tobias** (display) — Pangram, Klim, etc.

### 10.9 Color tools (to derive consistent variants)
- **Coolors** — coolors.co (test palette harmony)
- **Realtime Colors** — realtimecolors.com (preview palette across UI)
- **Tints & Shades Generator** — tintsandshades.com (generate Tailwind scale steps from a base HEX)

### 10.10 Icons (hand-drawn / doodle style)
- **Streamline Doodle** — streamlinehq.com/icons/freebies
- **Hugeicons** — hugeicons.com (some hand-drawn variants)
- **Iconjar** + **Phosphor Icons** (cleaner but flexible) — phosphoricons.com

### 10.11 Inspiration archive (browse for visual references)
- **Awwwards** — awwwards.com (filter "food & drink", "illustration")
- **Siteinspire** — siteinspire.com
- **Dribbble** — dribbble.com (search "food app retro", "editorial cookbook")
- **Land-book** — land-book.com
- **Mobbin** — mobbin.com (for mobile food app patterns)
- **SaaSPages** — saaspages.xyz
- Reference brands worth studying: **Ghia**, **Oatly**, **Recess**, **Liquid Death**, **Olipop**, **Magic Spoon**, **Omsom**

---

## 11. Asset Pipeline (Laravel + Vite)

1. Store all illustrations in `public/img/` organized by section: `hero/`, `recipes/`, `doodles/`, `textures/`, `dividers/`.
2. Inline critical SVGs (waves, squiggles, doodle borders) directly into Blade partials — they're tiny and let CSS color them.
3. Compress raster images: `public/img/recipes/*.webp` (Squoosh.app or `cwebp` CLI). Target ≤ 80KB per recipe thumbnail.
4. Paper grain texture: single `bg-grain.png` ~50KB, served via `<body class="bg-grain">` with `background-attachment: fixed`.
5. Use Vite for Tailwind compile + Alpine bundle. Defer Lottie scripts.

---

## 12. Tailwind Config Snippet (drop in)

```js
// tailwind.config.js
export default {
  content: ['./resources/**/*.blade.php', './resources/**/*.js'],
  theme: {
    extend: {
      colors: {
        cream:    '#F5EBD8',
        ivory:    '#FAF3E3',
        ink:      '#1F1A14',
        espresso: '#3C2A1E',
        wine:     '#6A1B1A',
        tomato:   '#D14B3D',
        burnt:    '#E27849',
        mustard:  '#E8B53B',
        sage:     '#7B8E5C',
        olive:    '#3F4A2A',
        rose:     '#D8A28A',
        cocoa:    '#4A2C1A',
      },
      fontFamily: {
        display: ['Fraunces', 'serif'],
        doodle:  ['Caveat', 'cursive'],
        sans:    ['Inter', 'system-ui', 'sans-serif'],
        chip:    ['Archivo', 'sans-serif'],
      },
      boxShadow: {
        'paper-sm': '4px 4px 0 #1F1A14',
        'paper':    '6px 6px 0 #1F1A14',
        'paper-lg': '10px 10px 0 #1F1A14',
      },
      backgroundImage: {
        'grain': "url('/img/textures/paper-grain.png')",
      },
      transitionTimingFunction: {
        'bounce-soft': 'cubic-bezier(0.34, 1.56, 0.64, 1)',
      },
    },
  },
  plugins: [require('@tailwindcss/typography'), require('@tailwindcss/forms')],
};
```

---

## 13. Accessibility Guardrails

The retro palette has high-contrast risk on light combos. Enforced contrast pairs:
- Cream bg → use Ink or Espresso for body text (AAA)
- Maroon bg → use Cream or Ivory text only (AAA)
- Sage bg → use Ink for text (AA)
- Mustard bg → use Ink only (AA — never use Cream on Mustard)
- Tomato bg → use Cream (AA Large only — limit to short CTA copy)

Other:
- All sticker labels carry semantic role / aria-label when used as interactive filter chips
- Drag-and-drop in Meal Planner must have keyboard alternative (focus + arrow keys + space to drop)
- Reduced motion: replace bounce/tilt with simple opacity fade

---

## 14. Build Order (suggested)

1. Tailwind config + base layout + paper grain + fonts loaded
2. Floating navbar component
3. Recipe card + sticker label primitives
4. Landing page (sets the bar visually)
5. Explore + Recipe Details
6. Auth pages (reuse navbar + simple cream layout, keep them charming but quiet)
7. Dashboard
8. Meal Planner (drag/drop is the hardest — leave for after visual system is locked)
9. Shopping list + Favorites + Profile
10. Animation polish pass — squiggle draws, sticker straighten hovers, count-ups, page transitions
11. Empty states, loading skeletons (doodle-style), error states
12. Final accessibility + reduced-motion pass

---

## 15. North Star

If a screen looks like it could appear in a **1970s glossy cookbook reprinted by a modern design studio**, you're on track. If it looks like a Tailwind dashboard template, stop and add: paper grain, a wave divider, a Fraunces headline, a tilted sticker, and a Caveat-script accent line.
