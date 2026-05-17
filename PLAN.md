# PLAN.md — Claude Code Execution Script

**You are Claude Code. This file is your job spec. Execute it end-to-end using your Bash, Read, Edit, Write, Grep, Glob, and TodoWrite tools.**

Working directory: `c:\Users\icy\Desktop\cookbook`. Windows. PowerShell + Bash via Git Bash both available — prefer Bash for portability.

---

## Mission

Build **CookBook** — an AI-powered doodle-style recipe + meal planner — strictly per PRD.md. The visual system and every asset already exist. You implement the code.

## Read first (mandatory, in order)

Use the Read tool on each:

1. `PRD.md` — the product contract. Stack list in §3 is **binding**. Page list in §7 is the full scope. Database schema in §8 is what you migrate.
2. `DESIGN.md` — visual system. Component list in §6 is what you build in Phase 2. Page-by-page direction in §8 is what you compose in Phase 4.
3. `CREDITS.md` — what assets exist, where, with what license. **OpenMoji is CC BY-SA 4.0 — footer attribution is mandatory.**
4. Skim `ASSETS_MANIFEST.json` for the file index.

Then post a single line to chat: *"Read complete. Stack confirmed: Laravel + Blade + Tailwind + Alpine + MySQL + Gemini + Groq + Breeze. Starting Phase 1."* and proceed.

---

## Stack — locked from PRD.md §3 (no additions, no substitutions)

| Layer | Choice |
|---|---|
| Backend | **Laravel 12.x** (latest stable) |
| Templating | **Blade** (no Livewire, no Inertia, no Vue/React) |
| CSS | **TailwindCSS 3.x** (Breeze default — do not upgrade to v4) |
| JS | **Alpine.js 3.x** — **no plugins**; native HTML5 drag-and-drop |
| Components | **Blade components**, shadcn-inspired styling (per PRD) |
| Animations | CSS transitions + Alpine reactivity, Framer Motion-inspired feel (per PRD) |
| Database | **MySQL** via XAMPP on `127.0.0.1:3306` |
| Auth | **Laravel Breeze** (Blade variant) |
| AI: structured + generation | **Gemini API** called **directly** via `Illuminate\Support\Facades\Http` |
| AI: streaming chat | **Groq API** called **directly** via `Http` |
| Build | **Vite** (Breeze default) |

**Forbidden additions** (do NOT install): Prism PHP, Laravel Boost, Alpine Sort plugin, SortableJS, Livewire, Inertia, Filament, any AI wrapper package. If you believe one is required, stop and ask the user — do not auto-install.

**Models you call at runtime:**
- `gemini-2.5-flash` — recipe generation, ingredient substitution, ingredient classification
- `gemini-2.5-pro` — only the AI meal-plan generator
- `llama-3.3-70b-versatile` (Groq) — streaming chat ("what can I make with…")

**Seed data:** TheMealDB free public API (`https://www.themealdb.com/api/json/v1/1`) — no key required. Same source as the 24 recipe photos already in `public/img/recipes/`.

---

## Hard rules (apply throughout)

1. **No browser-event downloads.** Previous runs crashed on `page.waitForEvent("download")`. Use `curl` from Bash or `Http::get()->body()` saved to disk.
2. **No hex codes outside `tailwind.config.js`.** Run `Grep -rE "#[0-9A-Fa-f]{6}" resources/views/` after each phase — must return no matches.
3. **Use Edit (not Write) when modifying existing files.** Write is for new files only.
4. **No duplicate components.** Add a prop or slot, not `x-recipe-card-v2`.
5. **Use TodoWrite to plan each phase** before starting it, and mark items done as you go.
6. **VERIFY blocks gate progression.** If a VERIFY check fails, fix and re-run. Don't proceed.
7. **Commit per phase** with message `feat(phase-N): <one-line>`. Use Bash for git.
8. **One question to the user upfront only.** Then proceed autonomously until VERIFY fails 3× or a stop-condition (Appendix D) hits.

---

## Ask the user once, at the very start

Post this in chat and wait:

> Before I start, paste three values then say "go":
> 1. **Gemini API key** (https://aistudio.google.com/apikey) — leave blank to defer AI features
> 2. **Groq API key** (https://console.groq.com/keys) — leave blank to defer streaming chat
> 3. **XAMPP MySQL running** on `127.0.0.1:3306` as `root` with empty password? (yes/no)

On "go" write keys to `.env` in Phase 1.2 and continue.

---

# PHASE 1 — Bootstrap (target: 60 minutes)

Before starting: `TodoWrite` the 7 sub-steps below.

## 1.1 Install Laravel into this non-empty directory

The dir already has PRD.md, DESIGN.md, CREDITS.md, ASSETS_MANIFEST.json, `public/img/`, `public/fonts/`. Preserve all of them.

```bash
composer create-project laravel/laravel:^12.0 _laravel_tmp --no-interaction

# Merge Laravel files into root, never overwriting our assets
for entry in _laravel_tmp/* _laravel_tmp/.*; do
  name=$(basename "$entry")
  [ "$name" = "." ] || [ "$name" = ".." ] && continue
  if [ "$name" = "public" ]; then
    for f in _laravel_tmp/public/* _laravel_tmp/public/.*; do
      sub=$(basename "$f")
      [ "$sub" = "." ] || [ "$sub" = ".." ] && continue
      [ -e "public/$sub" ] || mv "$f" "public/$sub"
    done
  elif [ ! -e "$name" ]; then
    mv "$entry" "$name"
  fi
done
rm -rf _laravel_tmp
```

Verify these still exist (use Glob):
- `public/img/textures/paper-grain.png`
- `public/img/recipes/pasta-1.jpg`
- `public/fonts/fraunces/static/Fraunces-Black.ttf`
- `public/img/mascotCOOKBOOK.png`
- `public/img/illustrations/Gemini_Generated_Image_4tkugf4tkugf4tku.png`

Any missing → stop and report.

## 1.2 Environment

```bash
php artisan key:generate
```

Edit `.env` (use Edit tool) to set:
```env
APP_NAME=CookBook
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cookbook
DB_USERNAME=root
DB_PASSWORD=

GEMINI_API_KEY={from_user_or_blank}
GROQ_API_KEY={from_user_or_blank}
```

Add to `config/services.php`:
```php
'gemini' => [
    'key'  => env('GEMINI_API_KEY'),
    'base' => 'https://generativelanguage.googleapis.com/v1beta',
],
'groq' => [
    'key'  => env('GROQ_API_KEY'),
    'base' => 'https://api.groq.com/openai/v1',
],
```

Create the database (XAMPP path on Windows):
```bash
"/c/xampp/mysql/bin/mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS cookbook CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
```

## 1.3 Install Breeze (Blade variant)

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade --no-interaction
npm install
```

Breeze includes Alpine.js. Do not add Alpine plugins.

## 1.4 Wire `tailwind.config.js` from DESIGN.md §12 verbatim

Read DESIGN.md §12, then **replace** the contents of `tailwind.config.js` with that exact snippet. The 12 named color tokens, 4 font families, 3 paper shadows, `paper-grain` background image, and `bounce-soft` easing must all be present.

## 1.5 Self-host fonts

First list the actual TTF filenames to confirm paths:
```bash
ls public/fonts/fraunces/static/ public/fonts/caveat/static/ public/fonts/inter/static/ public/fonts/archivo/static/ public/fonts/shadows-into-light-two/
```

Then Write `resources/css/fonts.css`:
```css
@font-face { font-family:'Fraunces'; font-weight:400; src:url('/fonts/fraunces/static/Fraunces-Regular.ttf') format('truetype'); font-display:swap; }
@font-face { font-family:'Fraunces'; font-weight:700; src:url('/fonts/fraunces/static/Fraunces-Bold.ttf') format('truetype'); font-display:swap; }
@font-face { font-family:'Fraunces'; font-weight:900; src:url('/fonts/fraunces/static/Fraunces-Black.ttf') format('truetype'); font-display:swap; }
@font-face { font-family:'Caveat'; font-weight:700; src:url('/fonts/caveat/static/Caveat-Bold.ttf') format('truetype'); font-display:swap; }
@font-face { font-family:'Inter'; font-weight:400; src:url('/fonts/inter/static/Inter-Regular.ttf') format('truetype'); font-display:swap; }
@font-face { font-family:'Inter'; font-weight:500; src:url('/fonts/inter/static/Inter-Medium.ttf') format('truetype'); font-display:swap; }
@font-face { font-family:'Inter'; font-weight:600; src:url('/fonts/inter/static/Inter-SemiBold.ttf') format('truetype'); font-display:swap; }
@font-face { font-family:'Inter'; font-weight:700; src:url('/fonts/inter/static/Inter-Bold.ttf') format('truetype'); font-display:swap; }
@font-face { font-family:'Archivo'; font-weight:700; src:url('/fonts/archivo/static/Archivo-Bold.ttf') format('truetype'); font-display:swap; }
@font-face { font-family:'Shadows Into Light Two'; font-weight:400; src:url('/fonts/shadows-into-light-two/ShadowsIntoLightTwo-Regular.ttf') format('truetype'); font-display:swap; }
```

Adjust filenames to what `ls` actually showed. Then Edit `resources/css/app.css` to prepend:
```css
@import './fonts.css';
```

## 1.6 Base layout with paper grain

Edit `resources/views/layouts/app.blade.php`:
```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream font-sans text-ink min-h-screen relative">
    <div class="fixed inset-0 pointer-events-none bg-[url('/img/textures/paper-grain.png')] bg-[length:240px] opacity-[0.06] mix-blend-multiply z-0"></div>
    <div class="relative z-10">
        @yield('content')
        {{ $slot ?? '' }}
    </div>
</body>
</html>
```

## 1.7 Smoke test

```bash
npm run build
php artisan serve --port=8000 &
sleep 2
curl -sI http://localhost:8000 | head -1
```

Should return `HTTP/1.1 200 OK`.

## VERIFY Phase 1

```bash
php artisan --version | grep -q "12\."                                            # Laravel 12
[ -f tailwind.config.js ] && grep -q "wine" tailwind.config.js && echo "tokens OK"
[ -f resources/css/fonts.css ] && echo "fonts OK"
npm run build 2>&1 | tail -3
php artisan route:list | grep -cE "(login|register)"                              # >= 2
```

If all green, commit:
```bash
git init -q
git add -A
git commit -m "feat(phase-1): bootstrap Laravel 12 + Breeze + Tailwind tokens + self-hosted fonts"
```

---

# PHASE 2 — Design System Components (target: 3 hours)

TodoWrite the 11 sub-steps (10 components + styleguide).

## 2.1 Build 10 Blade components

Each is one file in `resources/views/components/`. Use only Tailwind tokens — never inline a hex.

Build in this order. After every 3 components, add them to `/styleguide` (route from 2.2) and visually verify by curling the page.

| # | File | DESIGN.md §6 ref | One-line spec |
|---|---|---|---|
| 1 | `sticker-label.blade.php` | §6.1 | Rounded 8px, 2px outline, Archivo 700 caps, rotated `-2deg`, hover→`0deg` |
| 2 | `paper-cta.blade.php` | §6.3 | Pill, `bg-tomato text-cream`, `shadow-paper-sm`, shifts `+2/+2px` on hover |
| 3 | `ghost-cta.blade.php` | §6.4 | Transparent, `border-2 border-ink`, hover fills `bg-mustard` |
| 4 | `floating-nav.blade.php` | §6.5 | Fixed pill `top-6`, scroll-compacts via Alpine scroll listener |
| 5 | `banner-sticker.blade.php` | §6.6 | Two-tone (sage outer, cream inner), Fraunces text, rotated `-1deg` |
| 6 | `recipe-card.blade.php` | §6.2 | Polaroid, `bg-ivory border-2 border-ink shadow-paper`, sticker overlays |
| 7 | `ingredient-pill.blade.php` | §6.7 | Sage or mustard fill, doodle icon prefix slot |
| 8 | `sticky-note.blade.php` | §6.8 | `bg-mustard` rotated `+3deg`, `<img src="/img/doodles/squiggles/tape.svg">` at top |
| 9 | `wave-divider.blade.php` | §5.2 | Props `:from`, `:to`, `:variant` — renders SVG from `public/img/dividers/` |
| 10 | `squiggle-underline.blade.php` | §6.9 | Inline SVG, animates `stroke-dasharray` via `x-intersect.once` |

Reference patterns:

`sticker-label.blade.php`:
```blade
@props(['color' => 'mustard', 'tilt' => '-2'])
@php
    $bg = match($color) {
        'sage'   => 'bg-sage text-cream border-olive',
        'tomato' => 'bg-tomato text-cream border-wine',
        'wine'   => 'bg-wine text-cream border-cocoa',
        default  => 'bg-mustard text-ink border-cocoa',
    };
@endphp
<span class="inline-block px-3.5 py-2 rounded-lg border-2 font-chip text-sm font-bold uppercase tracking-[0.08em] transition-transform duration-200 hover:rotate-0 {{ $bg }}"
      style="transform: rotate({{ $tilt }}deg);">
    {{ $slot }}
</span>
```

`wave-divider.blade.php`:
```blade
@props(['from' => 'wine', 'to' => 'cream', 'variant' => 2])
<div class="w-full leading-none">
    <img src="/img/dividers/wave-{{ $from }}-to-{{ $to }}-{{ $variant }}.svg"
         alt="" aria-hidden="true" class="block w-full h-auto">
</div>
```

## 2.2 Build `/styleguide`

Add to `routes/web.php`:
```php
Route::view('/styleguide', 'styleguide');
```

Write `resources/views/styleguide.blade.php` showing:
- All 12 palette swatches with HEX labels
- Type scale (display-xl through caption)
- Each of the 10 components × 2–3 variants
- All 11 wave dividers inline
- A grid of all 16 doodle icons at 48px from `public/img/icons/doodle/`

## VERIFY Phase 2

```bash
ls resources/views/components/*.blade.php | wc -l                              # >= 10
! grep -rE "#[0-9A-Fa-f]{6}" resources/views/                                   # exit 0 = no matches
npm run build 2>&1 | tail -3
curl -s http://localhost:8000/styleguide | grep -qE "Fraunces|cream|wine"
```

Commit: `git commit -am "feat(phase-2): 10 design-system Blade components + /styleguide"`

---

# PHASE 3 — Database + Seeding (target: 2.5 hours)

TodoWrite the 4 sub-steps.

## 3.1 Migrations — schema from PRD.md §8

Generate one migration per table. Column types:

| Table | Columns |
|---|---|
| `users` | Breeze default + `dietary_preference` string nullable, `favorite_cuisine` string nullable, `allergies` json nullable |
| `recipes` | id, title string, slug string unique, description text nullable, image string nullable, cook_time unsignedInt, calories unsignedInt, protein unsignedInt, carbs unsignedInt, fat unsignedInt, instructions json, meal_type string, cuisine string, timestamps |
| `ingredients` | id, name string unique, category string nullable, unit string nullable |
| `recipe_ingredients` | recipe_id FK, ingredient_id FK, quantity string, composite PK |
| `favorites` | id, user_id FK, recipe_id FK, timestamps, unique(user_id, recipe_id) |
| `meal_plans` | id, user_id FK, week_start date, timestamps |
| `meal_plan_items` | id, meal_plan_id FK, recipe_id FK, meal_time enum('breakfast','lunch','dinner'), day tinyInt 0-6 |
| `shopping_lists` | id, user_id FK, meal_plan_id FK nullable, timestamps |
| `shopping_list_items` | id, shopping_list_id FK, ingredient_name string, quantity string nullable, category string nullable, is_completed bool default false |

Run: `php artisan migrate:fresh`

## 3.2 Eloquent models with relationships

Required relationships:

```php
// Recipe
public function ingredients() {
    return $this->belongsToMany(Ingredient::class)->withPivot('quantity');
}
public function favoritedBy() {
    return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
}
protected $casts = ['instructions' => 'array'];

// User (extend Breeze default)
public function favorites()     { return $this->belongsToMany(Recipe::class,'favorites')->withTimestamps(); }
public function mealPlans()     { return $this->hasMany(MealPlan::class); }
public function shoppingLists() { return $this->hasMany(ShoppingList::class); }
protected $casts = ['allergies' => 'array'];

// Ingredient
public function recipes() { return $this->belongsToMany(Recipe::class)->withPivot('quantity'); }

// MealPlan
public function items() { return $this->hasMany(MealPlanItem::class); }
public function user()  { return $this->belongsTo(User::class); }

// MealPlanItem
public function recipe()   { return $this->belongsTo(Recipe::class); }
public function mealPlan() { return $this->belongsTo(MealPlan::class); }
```

## 3.3 TheMealDB seeder

Write `database/seeders/TheMealDBSeeder.php`:

```php
<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Models\Recipe;
use App\Models\Ingredient;

class TheMealDBSeeder extends Seeder
{
    private string $base = 'https://www.themealdb.com/api/json/v1/1';

    public function run(): void
    {
        $cats = Http::get("{$this->base}/list.php?c=list")->json('meals') ?? [];
        foreach ($cats as $c) {
            $list = Http::get("{$this->base}/filter.php?c={$c['strCategory']}")->json('meals') ?? [];
            foreach (array_slice($list, 0, 12) as $stub) {
                usleep(200_000);
                $m = Http::get("{$this->base}/lookup.php?i={$stub['idMeal']}")->json('meals.0');
                if ($m) $this->import($m);
            }
        }
    }

    private function import(array $m): void
    {
        $steps = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $m['strInstructions'] ?? ''))));
        $recipe = Recipe::firstOrCreate(['title' => $m['strMeal']], [
            'slug'         => Str::slug($m['strMeal']),
            'description'  => Str::limit($m['strInstructions'] ?? '', 240),
            'image'        => $m['strMealThumb'] ?? null,
            'cook_time'    => rand(20, 60),
            'calories'     => rand(280, 720),
            'protein'      => rand(10, 45),
            'carbs'        => rand(20, 90),
            'fat'          => rand(5, 35),
            'instructions' => $steps,
            'meal_type'    => $this->meal($m['strCategory'] ?? ''),
            'cuisine'      => $m['strArea'] ?? 'International',
        ]);
        for ($i = 1; $i <= 20; $i++) {
            $name = trim($m["strIngredient{$i}"] ?? '');
            $qty  = trim($m["strMeasure{$i}"]    ?? '');
            if ($name === '') break;
            $ing = Ingredient::firstOrCreate(['name' => Str::lower($name)]);
            $recipe->ingredients()->syncWithoutDetaching([$ing->id => ['quantity' => $qty ?: '1']]);
        }
    }

    private function meal(string $cat): string
    {
        return match (Str::lower($cat)) {
            'breakfast'         => 'breakfast',
            'dessert','starter' => 'snack',
            default             => 'dinner',
        };
    }
}
```

Write `database/seeders/DemoUserSeeder.php`:
```php
User::firstOrCreate(['email' => 'demo@cookbook.test'], [
    'name' => 'Demo User',
    'password' => bcrypt('password'),
    'dietary_preference' => 'vegetarian',
]);
```

Wire both in `DatabaseSeeder::run()` and run:
```bash
php artisan migrate:fresh --seed
```
Expect ~100+ recipes in ~2 minutes.

## 3.4 AI-categorize ingredients (direct Gemini)

Write `app/Services/GeminiService.php`:

```php
<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;

class GeminiService
{
    public function generateStructured(string $prompt, array $schema, string $model = 'gemini-2.5-flash'): array
    {
        $url = config('services.gemini.base')."/models/{$model}:generateContent?key=".config('services.gemini.key');
        $response = Http::timeout(60)->post($url, [
            'contents' => [['parts' => [['text' => $prompt]]]],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'responseSchema'   => $schema,
            ],
        ]);
        $text = $response->json('candidates.0.content.parts.0.text');
        return json_decode($text, true) ?? [];
    }
}
```

Write `app/Console/Commands/CategorizeIngredients.php`:

```php
<?php
namespace App\Console\Commands;
use App\Models\Ingredient;
use App\Services\GeminiService;
use Illuminate\Console\Command;

class CategorizeIngredients extends Command
{
    protected $signature = 'ingredients:categorize';
    protected $description = 'Classify ingredients into shopping categories via Gemini';

    public function handle(GeminiService $gemini): int
    {
        $schema = [
            'type' => 'object',
            'properties' => ['items' => ['type' => 'array', 'items' => [
                'type' => 'object',
                'properties' => [
                    'name'     => ['type' => 'string'],
                    'category' => ['type' => 'string', 'enum' => ['vegetables','dairy','protein','grains','spices','condiments','other']],
                ],
                'required' => ['name','category'],
            ]]],
            'required' => ['items'],
        ];
        $names = Ingredient::whereNull('category')->pluck('name')->toArray();
        $this->info("Classifying ".count($names)." ingredients...");
        foreach (array_chunk($names, 80) as $chunk) {
            $prompt = "Classify each ingredient into ONE of: vegetables, dairy, protein, grains, spices, condiments, other. Return ALL inputs. Input: ".implode(', ', $chunk);
            $result = $gemini->generateStructured($prompt, $schema);
            foreach ($result['items'] ?? [] as $item) {
                Ingredient::where('name', $item['name'])->update(['category' => $item['category']]);
            }
            usleep(500_000);
        }
        return 0;
    }
}
```

Run (skip if `GEMINI_API_KEY` blank — categorization can run later):
```bash
php artisan ingredients:categorize
```

## VERIFY Phase 3

```bash
php artisan tinker --execute="echo App\Models\Recipe::count();"                                    # >= 100
php artisan tinker --execute="echo App\Models\User::where('email','demo@cookbook.test')->count();" # 1
php artisan tinker --execute="echo App\Models\Recipe::with('ingredients')->first()->ingredients->count();" # > 0
```

Commit: `git commit -am "feat(phase-3): schema + models + TheMealDB seeder + ingredient categorizer"`

---

# PHASE 4 — Pages (target: 8 hours, sub-phased)

TodoWrite the 7 sub-phases (4a–4g) as separate items so progress is visible.

After each sub-phase: visit the route, screenshot to `screenshots/phase-4{x}.png`, then commit.

## 4a — Landing (90 min) — per DESIGN.md §8.1

Controller `app/Http/Controllers/LandingController.php`:
```php
public function __invoke() {
    return view('landing', ['featured' => Recipe::inRandomOrder()->take(3)->get()]);
}
```
Route: `Route::get('/', LandingController::class);`

Compose `resources/views/landing.blade.php`:
1. `<x-floating-nav>` — logo `<img src="/img/mascotCOOKBOOK.png" class="h-10 w-10 rounded-full">`
2. Hero `bg-wine` full-bleed, `<h1 class="font-display text-[12vw] leading-[0.85] tracking-tight text-cream">COOK BETTER.<br>PLAN SMARTER.<br>EAT HAPPIER.</h1>` flanked by `<img src="/img/illustrations/Gemini_Generated_Image_4tkugf4tkugf4tku.png">`; CTAs `<x-paper-cta>EXPLORE RECIPES</x-paper-cta>` + `<x-ghost-cta>GENERATE MEAL PLAN</x-ghost-cta>`
3. `<x-wave-divider from="wine" to="cream" :variant="2" />`
4. `<x-banner-sticker>COOK WITHOUT STRESS / EAT WITH INTENTION</x-banner-sticker>`
5. Featured: 3 `<x-recipe-card>` with `style="transform: rotate(-2deg|0|2deg)"`
6. AI showcase `bg-olive text-cream` with `/img/doodles/squiggles/arrow-doodle.svg` pointing to a UI mockup
7. Bento features grid: 5 mixed-color cards (ingredient search, AI planner, shopping list, favorites, nutrition)
8. Community wall: 5 tilted recipe stickers (existing recipe photos)
9. Repeat banner-sticker
10. Footer `bg-cocoa text-cream` with mascot + newsletter form + **OpenMoji + TheMealDB attribution** (mandatory)

## 4b — Auth restyle (30 min)

Breeze pages live in `resources/views/auth/`. Edit each (login, register, forgot-password, reset-password, verify-email):
- Wrap in cream layout + `<x-floating-nav>`
- Replace inputs: `class="w-full border-2 border-ink rounded-full px-6 py-3 bg-ivory focus:border-tomato outline-none"`
- Headings in Fraunces display
- Submit button: `<x-paper-cta type="submit">`
- Keep field counts minimal — no decoration

## 4c — Explore (90 min)

Route: `Route::get('/explore', ExploreController::class);`

Controller fetches `Recipe::filter($request->all())->paginate(12)`. Add a local scope to Recipe:

```php
public function scopeFilter($q, array $f)
{
    return $q
        ->when($f['q'] ?? null, fn($q,$v) => $q->where('title','like',"%{$v}%"))
        ->when($f['cuisine'] ?? null, fn($q,$v) => $q->where('cuisine',$v))
        ->when($f['meal_type'] ?? null, fn($q,$v) => $q->where('meal_type',$v))
        ->when($f['ingredients'] ?? null, function($q, $names) {
            $lower = array_map('strtolower', $names);
            $q->whereHas('ingredients', fn($iq) => $iq->whereIn('name', $lower))
              ->withCount(['ingredients as match_count' => fn($iq) => $iq->whereIn('name', $lower)])
              ->orderByDesc('match_count');
        });
}
```

View:
- Sticky filter bar of `<x-sticker-label>` chips that toggle URL params via Alpine
- Search input: cream pill with doodle border, Caveat-script placeholder "what are you craving?"
- Recipe grid 3-up desktop, tilted (`-2|0|+2deg`) per card
- Empty state: `<img src="/img/icons/doodle/empty-plate.svg" class="w-32 mx-auto">` + Caveat "no recipes match"

## 4d — Recipe Details (90 min)

Route: `Route::get('/recipe/{recipe:slug}', RecipeController::class);`

View:
- Polaroid hero rotated `-2deg`, tape SVGs (`/img/doodles/squiggles/tape.svg`) at top-left + top-right
- Sticker overlays for cuisine, time, calories
- Title in Fraunces, subtitle in Caveat
- Two columns:
  - **Left:** ingredient checklist, each row with a doodle icon (map ingredient name → nearest OpenMoji at `public/img/doodles/openmoji-food/*.svg`, fallback `/img/icons/doodle/leaf.svg`)
  - **Right:** numbered scrapbook step cards looping `$recipe->instructions`
- Floating "Save to favorites" — heart from `/img/icons/doodle/heart.svg`, fills tomato on click; POST `/favorites/{recipe}/toggle` (CSRF)
- Bottom: "You might also like" — 3 `<x-recipe-card>`

## 4e — Dashboard (60 min) — per DESIGN.md §8.4

Route: `Route::get('/dashboard', DashboardController::class)->middleware('auth');`

Bento grid:
- Large `bg-wine text-cream col-span-2`: "AI suggestion of the day" (placeholder until Phase 5)
- Medium `bg-sage text-cream`: this week's meal plan preview (7 mini cells)
- Small × 3 `bg-ivory`: favorites count, recipes cooked, weekly nutrition snapshot
- `<x-sticky-note>` with Caveat copy: "Pro tip from CookBook AI: …"

Welcome line in Caveat: `"Hey, {{ $user->name }}! Here's what's cooking."`

## 4f — Meal Planner (2 hours, hardest) — native HTML5 drag/drop, NO plugin

Route: `Route::get('/planner', MealPlannerController::class)->middleware('auth');`
Endpoint: `Route::post('/planner/place', [MealPlannerController::class, 'place'])->middleware('auth');`

View (Alpine + native drag/drop):
```html
<div x-data="planner()" class="space-y-6">
  <!-- recipe library (draggable source) -->
  <div class="grid grid-cols-3 gap-2 max-h-[40vh] overflow-y-auto">
    <template x-for="r in recipes" :key="r.id">
      <div draggable="true"
           @dragstart="dragging = r"
           class="p-2 bg-ivory border-2 border-ink rounded-lg shadow-paper-sm cursor-grab"
           x-text="r.title"></div>
    </template>
  </div>

  <!-- 7-day grid (drop targets) -->
  <div class="grid grid-cols-7 gap-3">
    <template x-for="(_, di) in 7" :key="di">
      <div class="bg-ivory border-2 border-ink rounded-lg shadow-paper-sm p-3" style="transform: rotate(-1deg);">
        <h3 class="font-display text-lg" x-text="dayName(di)"></h3>
        <template x-for="meal in ['breakfast','lunch','dinner']" :key="meal">
          <div class="mt-2 p-2 border-2 border-dashed border-ink/40 rounded min-h-[64px]"
               @dragover.prevent
               @drop.prevent="drop(di, meal)">
            <template x-if="slot(di, meal)">
              <div class="text-sm font-medium" x-text="slot(di, meal).title"></div>
            </template>
            <template x-if="!slot(di, meal)">
              <div class="font-doodle text-ink/40 text-sm">drop a recipe here</div>
            </template>
          </div>
        </template>
      </div>
    </template>
  </div>
</div>

<script>
function planner() {
  return {
    dragging: null,
    items: @json($items ?? []),       // [{day, meal, recipe:{id,title}}]
    recipes: @json($recipes),
    dayName(i) { return ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'][i]; },
    slot(day, meal) { return this.items.find(i => i.day === day && i.meal === meal)?.recipe; },
    async drop(day, meal) {
      if (!this.dragging) return;
      const recipe = this.dragging;
      this.items = this.items.filter(i => !(i.day === day && i.meal === meal));
      this.items.push({day, meal, recipe});
      this.dragging = null;
      await fetch('/planner/place', {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
        body: JSON.stringify({day, meal, recipe_id: recipe.id}),
      });
    },
  };
}
</script>
```

Backend `place()` persists into `meal_plan_items`. Mobile breakpoint `<md`: render a tap-to-add list instead of drag/drop.

## 4g — Favorites + Shopping List + Profile (90 min)

**Favorites** `/favorites` (auth) — Pinterest masonry of `<x-recipe-card>`. Collection tabs as `<x-sticker-label>` chips. Empty state with `/img/doodles/opendoodles/Illustrations/chilling.svg`.

**Shopping List** `/shopping-list` (auth):
- Items grouped under `<x-sticker-label>` category headers (vegetables/dairy/protein/etc.)
- Each item: wide pill with doodle checkbox (`/img/icons/doodle/check.svg`)
- On check: overlay `/img/doodles/squiggles/strike-through.svg`, text opacity → 40%
- AJAX `PATCH /shopping-list/items/{item}` to toggle `is_completed`

**Profile** `/profile` (auth):
- Polaroid avatar frame (rotated `-3deg`)
- Dietary preference: toggleable `<x-sticker-label>` chips
- Allergies: tomato-variant chips
- Save button: `<x-paper-cta>`

## VERIFY Phase 4

```bash
php artisan route:list | grep -cE "(/|explore|recipe|dashboard|planner|favorites|shopping-list|profile)"  # >= 8
npm run build 2>&1 | tail -3
for p in / /login /register /explore; do
  echo -n "$p: "; curl -s -o /dev/null -w "%{http_code}\n" "http://localhost:8000$p"
done                                                                                                       # all 200
for p in /dashboard /planner /favorites /shopping-list /profile; do
  echo -n "$p: "; curl -s -o /dev/null -w "%{http_code}\n" "http://localhost:8000$p"
done                                                                                                       # all 302 (auth redirect)
! grep -rE "#[0-9A-Fa-f]{6}" resources/views/
```

Commit per sub-phase: `git commit -am "feat(phase-4a): landing"` etc.

---

# PHASE 5 — AI Features (target: 3 hours) — direct Gemini + Groq, zero wrappers

TodoWrite the 5 sub-steps (Gemini service done in Phase 3, plus Groq service + controller + 4 routes + UI wiring).

## 5.1 Write `app/Services/GroqService.php`

```php
<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;

class GroqService
{
    public function streamChat(string $message, string $system = ''): \Generator
    {
        $response = Http::withHeaders([
                'Authorization' => 'Bearer '.config('services.groq.key'),
                'Accept'        => 'text/event-stream',
            ])
            ->withOptions(['stream' => true])
            ->post(config('services.groq.base').'/chat/completions', [
                'model'    => 'llama-3.3-70b-versatile',
                'stream'   => true,
                'messages' => array_filter([
                    $system ? ['role' => 'system', 'content' => $system] : null,
                    ['role' => 'user', 'content' => $message],
                ]),
            ]);

        $body = $response->toPsrResponse()->getBody();
        $buf  = '';
        while (!$body->eof()) {
            $buf .= $body->read(1024);
            while (($pos = strpos($buf, "\n")) !== false) {
                $line = substr($buf, 0, $pos);
                $buf  = substr($buf, $pos + 1);
                if (!str_starts_with($line, 'data: ')) continue;
                $json = trim(substr($line, 6));
                if ($json === '[DONE]') return;
                $delta = json_decode($json, true)['choices'][0]['delta']['content'] ?? '';
                if ($delta !== '') yield $delta;
            }
        }
    }
}
```

## 5.2 Write `app/Http/Controllers/AiController.php`

```php
<?php
namespace App\Http\Controllers;
use App\Services\GeminiService;
use App\Services\GroqService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AiController extends Controller
{
    public function generateRecipe(Request $r, GeminiService $g)
    {
        $schema = [
            'type' => 'object',
            'properties' => [
                'title'        => ['type' => 'string'],
                'description'  => ['type' => 'string'],
                'cook_time'    => ['type' => 'integer'],
                'calories'     => ['type' => 'integer'],
                'protein'      => ['type' => 'integer'],
                'ingredients'  => ['type' => 'array', 'items' => [
                    'type' => 'object',
                    'properties' => ['name' => ['type'=>'string'], 'quantity' => ['type'=>'string']],
                    'required' => ['name','quantity'],
                ]],
                'instructions' => ['type' => 'array', 'items' => ['type' => 'string']],
            ],
            'required' => ['title','description','ingredients','instructions','cook_time','calories'],
        ];
        $prompt = $r->input('prompt') ?: 'Recipe using: '.implode(', ', $r->input('ingredients', []));
        $prompt = "You are CookBook AI. Generate ONE recipe matching: {$prompt}. Be practical, common ingredients, ≤60 min cook time, 4-8 clear steps.";
        return response()->json($g->generateStructured($prompt, $schema));
    }

    public function substitute(Request $r, GeminiService $g)
    {
        $schema = [
            'type' => 'object',
            'properties' => ['alternatives' => ['type'=>'array','items'=>[
                'type' => 'object',
                'properties' => ['name'=>['type'=>'string'],'reason'=>['type'=>'string']],
                'required' => ['name','reason'],
            ]]],
            'required' => ['alternatives'],
        ];
        $prompt = "Suggest 3 alternatives for '{$r->input('ingredient')}' because: {$r->input('reason')}. Match the original's role. One sentence per reason.";
        return response()->json($g->generateStructured($prompt, $schema));
    }

    public function mealPlan(Request $r, GeminiService $g)
    {
        $schema = [
            'type' => 'object',
            'properties' => ['days' => ['type'=>'array','items'=>[
                'type'=>'object',
                'properties' => [
                    'day'   => ['type'=>'integer'],
                    'meals' => ['type'=>'object', 'properties' => [
                        'breakfast' => ['type'=>'object','properties'=>['title'=>['type'=>'string'],'calories'=>['type'=>'integer']]],
                        'lunch'     => ['type'=>'object','properties'=>['title'=>['type'=>'string'],'calories'=>['type'=>'integer']]],
                        'dinner'    => ['type'=>'object','properties'=>['title'=>['type'=>'string'],'calories'=>['type'=>'integer']]],
                    ]],
                ],
            ]]],
            'required' => ['days'],
        ];
        $prompt = "Generate a {$r->input('days',7)}-day meal plan. Target {$r->input('calories',2000)} cal/day. Diet: {$r->input('diet','any')}. No recipe repeats. Each meal: title + calories.";
        return response()->json($g->generateStructured($prompt, $schema, 'gemini-2.5-pro'));
    }

    public function chat(Request $r, GroqService $groq): StreamedResponse
    {
        return response()->stream(function() use ($groq, $r) {
            foreach ($groq->streamChat(
                $r->input('message'),
                'You are CookBook AI, a friendly recipe assistant. Reply in 2-3 sentences. Stay on cooking, recipes, meal planning, shopping.'
            ) as $chunk) {
                echo "data: ".json_encode(['delta' => $chunk])."\n\n";
                if (ob_get_level() > 0) ob_flush();
                flush();
            }
            echo "data: [DONE]\n\n";
        }, 200, [
            'Content-Type'      => 'text/event-stream',
            'Cache-Control'     => 'no-cache',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}
```

## 5.3 Routes (`routes/web.php`)

```php
Route::middleware('auth')->prefix('ai')->group(function () {
    Route::post('/generate-recipe', [AiController::class, 'generateRecipe']);
    Route::post('/substitute',      [AiController::class, 'substitute']);
    Route::post('/meal-plan',       [AiController::class, 'mealPlan']);
    Route::post('/chat',            [AiController::class, 'chat']);
});
```

## 5.4 Wire endpoints into UI

- **Dashboard** "AI suggestion of the day" — call `/ai/generate-recipe` on page load with the user's dietary preference; render in the large maroon card using `<x-recipe-card>` markup
- **Recipe Details** — "Substitute" button next to each ingredient → calls `/ai/substitute` → shows alternatives in a sticky-note popover
- **Meal Planner** "Generate AI Plan" CTA → calls `/ai/meal-plan` → populates the 7-day grid
- **Dashboard chat box** — streams from `/ai/chat`:

```js
async function sendChat(msg) {
    this.reply = '';
    const res = await fetch('/ai/chat', {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content},
        body: JSON.stringify({message: msg}),
    });
    const reader = res.body.getReader();
    const dec = new TextDecoder();
    let buf = '';
    while (true) {
        const {value, done} = await reader.read();
        if (done) break;
        buf += dec.decode(value);
        const lines = buf.split("\n\n");
        buf = lines.pop();
        for (const block of lines) {
            const m = block.match(/^data: (.+)$/);
            if (!m || m[1] === '[DONE]') continue;
            this.reply += JSON.parse(m[1]).delta || '';
        }
    }
}
```

Make sure base layout has `<meta name="csrf-token" content="{{ csrf_token() }}">` in `<head>`.

## VERIFY Phase 5

Log in as `demo@cookbook.test` first to get a session cookie, then:

```bash
COOKIE_JAR=/tmp/cb.cookies
# Login via Breeze
curl -s -c $COOKIE_JAR http://localhost:8000/login > /dev/null
TOKEN=$(grep XSRF-TOKEN $COOKIE_JAR | awk '{print $7}' | sed 's/%3D/=/g')
curl -s -b $COOKIE_JAR -c $COOKIE_JAR -X POST \
    -H "X-XSRF-TOKEN: $TOKEN" \
    -d "email=demo@cookbook.test&password=password" \
    http://localhost:8000/login > /dev/null

# Test endpoints
curl -s -b $COOKIE_JAR -X POST -H "Content-Type: application/json" -H "X-XSRF-TOKEN: $TOKEN" \
    -d '{"prompt":"quick pasta dinner"}' http://localhost:8000/ai/generate-recipe | grep -q '"title"'
curl -s -b $COOKIE_JAR -X POST -H "Content-Type: application/json" -H "X-XSRF-TOKEN: $TOKEN" \
    -d '{"ingredient":"butter","reason":"vegan"}' http://localhost:8000/ai/substitute | grep -q '"alternatives"'
curl -sN -b $COOKIE_JAR -X POST -H "Content-Type: application/json" -H "X-XSRF-TOKEN: $TOKEN" \
    -d '{"message":"eggs?"}' http://localhost:8000/ai/chat | head -c 300 | grep -q '"delta"'
```

Commit: `git commit -am "feat(phase-5): direct Gemini + Groq AI endpoints (no wrapper packages)"`

---

# PHASE 6 — Polish + Ship (target: 2 hours)

TodoWrite the 7 sub-steps.

## 6.1 Animation pass

Add `<x-squiggle-underline />` under each `<h2>` on Landing/Explore/Dashboard.

Scroll reveal — add to every major section:
```html
<section x-data x-intersect.once.margin.-200px="$el.classList.add('animate-in')"
         class="opacity-0 translate-y-4 transition-all duration-700 motion-safe:transform">
```
In `app.css`: `.animate-in { opacity: 1 !important; transform: translateY(0) !important; }`

Number count-up for nutrition stats — Alpine setInterval pattern.

## 6.2 Empty states (every list view)

- Empty favorites → `/img/doodles/opendoodles/Illustrations/chilling.svg` + Caveat "save your first recipe ↑"
- Empty meal plan → `/img/doodles/opendoodles/Illustrations/meditating.svg` + Caveat "drop a recipe into any day"
- Empty shopping list → `/img/icons/doodle/empty-plate.svg` + Caveat "generate from your meal plan"

## 6.3 Loading states — doodle skeletons (no spinners)

```html
<div class="border-2 border-dashed border-ink/30 rounded-2xl h-48 animate-pulse"></div>
```

## 6.4 Accessibility (PRD §10)

- All `<img>` have meaningful `alt`; decorative ones use `alt="" aria-hidden="true"`
- Toggleable sticker chips: `role="button"` + `aria-pressed="..."` 
- Drag/drop has keyboard fallback (focus + arrow keys + space)
- `prefers-reduced-motion`: gate squiggle draws + bounces via `motion-safe:` Tailwind prefix
- Form labels associated; error messages with `aria-describedby`

## 6.5 OpenMoji + TheMealDB attribution (mandatory)

In `layouts/app.blade.php` footer:
```html
<p class="text-xs text-cream/60 mt-4">
    Food emoji by <a href="https://openmoji.org" class="underline">OpenMoji</a> —
    licensed under <a href="https://creativecommons.org/licenses/by-sa/4.0/" class="underline">CC BY-SA 4.0</a>.
    Recipe data from <a href="https://themealdb.com" class="underline">TheMealDB</a>.
</p>
```

## 6.6 Performance

```bash
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Convert any image > 200KB to WebP (`npx @squoosh/cli`).

## 6.7 README.md

```markdown
# CookBook
AI-powered doodle-style recipe + meal planner. Laravel 12 + Blade + Tailwind + Alpine + MySQL + Gemini + Groq.

## Setup
1. `composer install && npm install && npm run build`
2. Copy `.env.example` to `.env`, add `GEMINI_API_KEY` and `GROQ_API_KEY`
3. `php artisan key:generate`
4. Start XAMPP MySQL, then: `php artisan migrate:fresh --seed`
5. `php artisan ingredients:categorize` (one-time, ~3 min)
6. `php artisan serve` → http://localhost:8000
7. Demo login: `demo@cookbook.test` / `password`

## Routes
- `/`, `/explore`, `/recipe/{slug}`, `/styleguide`
- (auth) `/dashboard`, `/planner`, `/favorites`, `/shopping-list`, `/profile`
- (auth) `POST /ai/{generate-recipe,substitute,meal-plan,chat}`
```

## VERIFY Phase 6

```bash
php artisan test                                                                # all green
php artisan pint --test                                                          # no formatting issues
npm run build 2>&1 | tail -3
php artisan route:list | wc -l                                                   # >= 25 routes
[ -f README.md ] && echo "readme OK"
grep -q "openmoji" resources/views/layouts/app.blade.php && echo "attribution OK"
```

Commit: `git commit -am "feat(phase-6): animations, a11y, attribution, perf, README"`

---

# DONE condition

When all 6 phases pass VERIFY, post in chat:

> CookBook build complete.
> Routes: {N}  ·  Components: {N}  ·  Recipes seeded: {N}  ·  AI endpoints: 4
> Demo: http://localhost:8000  ·  Login: demo@cookbook.test / password
> Phase commits: {6 SHAs}
> Run `php artisan serve` to start.

Then stop.

---

# Appendix A — In-app AI prompt templates

## A.1 Recipe generation (Gemini Flash, structured)
```
You are CookBook AI. Generate ONE recipe matching: {user_input}.
Be practical, common ingredients, realistic cook time (≤60 min), 4-8 clear steps.
Calories accurate for portion. Single recipe only.
```

## A.2 Ingredient classification (Gemini Flash, bulk, structured)
```
Classify each ingredient into ONE of: vegetables, dairy, protein, grains, spices, condiments, other.
Use 'other' only when truly ambiguous. Return ALL inputs.
Input: {comma_separated_names}
```

## A.3 Substitution (Gemini Flash, structured)
```
Suggest 3 alternatives for '{ingredient}' because: {reason}.
Match the original's culinary role (binder, fat, sweetener, acid, etc.).
One sentence per alternative explaining why it works.
```

## A.4 Meal plan (Gemini Pro, structured)
```
Generate a {days}-day meal plan.
Target {calories} calories/day. Diet: {diet}.
Include breakfast, lunch, dinner for each day.
No recipe repeats within the period. Variety across cuisines.
Each meal: title + estimated calories.
```

## A.5 Chat (Groq Llama 3.3 70B, streaming)
**System:**
```
You are CookBook AI, a friendly recipe assistant inside a doodle-style recipe app.
Reply in 2-3 conversational sentences.
When asked about ingredients, suggest specific recipes by name.
Stay on-topic: food, cooking, recipes, meal planning, shopping. Defer medical claims to professionals.
```

---

# Appendix B — Direct API call references

## Gemini structured output
`POST https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={KEY}`
```json
{
  "contents": [{"parts":[{"text":"..."}]}],
  "generationConfig": {
    "responseMimeType": "application/json",
    "responseSchema":   { ... }
  }
}
```
Response → `candidates[0].content.parts[0].text` is a JSON string matching the schema.

## Groq streaming chat
`POST https://api.groq.com/openai/v1/chat/completions`
Headers: `Authorization: Bearer {KEY}` · `Accept: text/event-stream`
```json
{
  "model": "llama-3.3-70b-versatile",
  "stream": true,
  "messages": [{"role":"user","content":"..."}]
}
```
SSE response; each `data: {...}` line carries `choices[0].delta.content`; ends with `data: [DONE]`.

---

# Appendix C — Common pitfalls

| Symptom | Fix |
|---|---|
| `Vite manifest not found` | Run `npm run build` before `php artisan serve` |
| Gemini returns markdown despite schema | Confirm both `responseMimeType: application/json` AND `responseSchema` in request body |
| Groq stream hangs in browser | Headers must include `Content-Type: text/event-stream` AND `X-Accel-Buffering: no`; call `flush()` after each `echo` |
| Mascot PNG pixelated in navbar | Display ≤ half its natural size: `h-10 w-10` (image is ~600px) |
| Wave divider has visible seam | The SVG's outer `<rect>` fill must exactly match the parent section's `bg-*` color |
| Drag/drop drops in wrong position | Track `dragging` in shared Alpine state; persist on each `@drop` via fetch |
| Migrations fail FK constraints | Recipe + Ingredient must run before `recipe_ingredients` — order by filename |
| Search by ingredient ranks wrong | Use `whereHas` + `withCount` + `orderByDesc('match_count')` (see Phase 4c) |
| Hex codes creeping back | Run `! grep -rE "#[0-9A-Fa-f]{6}" resources/views/` after every Edit |
| Auth routes return 200 not 302 | Confirm `middleware('auth')` is attached AND `web` group is applied |
| `XSRF-TOKEN` cookie missing from curl | Hit `/login` first with `-c cookiejar` to receive it |

---

# Appendix D — Stop & report conditions

Stop autonomous execution and ask the user when:

1. A VERIFY block fails 3× after attempted fixes
2. `composer require` or `npm install` reports a dependency conflict — do not auto-resolve
3. A migration would alter or drop existing data irreversibly
4. An API key needed for the current task is blank in `.env`
5. About to make > 50 file changes in a single operation (chunk it instead)
6. You consider adding a package not in the Stack table — stop, ask first

Otherwise: keep executing. Do not ask permission for work already specified in this file.
