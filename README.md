# CookBook

AI-powered doodle-style recipe + meal planner web app.
**Laravel 12 · Blade · Tailwind 3 · Alpine.js · MySQL · Gemini · Groq.**

Per [PRD.md](PRD.md) · designed per [DESIGN.md](DESIGN.md) · built per [PLAN.md](PLAN.md) · assets in [CREDITS.md](CREDITS.md).

## Features

- **145 seeded recipes** from TheMealDB across 14 cuisines, with 423 AI-categorized ingredients
- **AI recipe generation** via Gemini Flash structured output — name, ingredients, instructions, nutrition
- **AI streaming chat** via Groq Llama 3.3 70B — sub-second token-by-token replies
- **AI ingredient substitution** — alternatives with reasoning, ranked by similarity
- **AI 7-day meal planner** — calorie + diet-aware, drops directly into the planner
- **Native HTML5 drag-and-drop** meal planner (no plugins, no SortableJS)
- **Auto-generated shopping list** from any meal plan, grouped by category
- **Polaroid scrapbook UI** — paper grain, wave dividers, sticker labels, doodle icons, hand-drawn squiggles
- 1970s editorial cookbook aesthetic + modern doodle stickers

## Quickstart

### Prerequisites
- PHP 8.2+ · Composer 2 · Node 22 · npm 10
- MySQL via XAMPP (port 3306, user `root`, no password)
- [Gemini API key](https://aistudio.google.com/apikey) (free tier works)
- [Groq API key](https://console.groq.com/keys) (free tier works)

### Setup
```bash
# 1. Install dependencies
composer install
npm install
npm run build

# 2. Configure environment
cp .env.example .env
# Edit .env — add GEMINI_API_KEY and GROQ_API_KEY
php artisan key:generate

# 3. Start MySQL in XAMPP, then create + seed the database
mysql -u root -e "CREATE DATABASE cookbook"
php artisan migrate:fresh --seed       # seeds 145 recipes from TheMealDB (~2 min)
php artisan ingredients:categorize     # AI-categorize ingredients (~1 min)

# 4. Run
php artisan serve
# Visit http://localhost:8000
```

### Demo login
- Email: `demo@cookbook.test`
- Password: `password`

## Routes

### Public
| Route | Purpose |
|---|---|
| `/` | Landing — hero, featured recipes, AI showcase, community wall |
| `/explore` | Browse all recipes with cuisine + meal-type filters and ingredient search |
| `/recipes/{slug}` | Recipe details — polaroid hero, ingredient checklist, numbered steps |
| `/login`, `/register`, `/forgot-password` | Auth (Breeze, restyled) |
| `/styleguide` | Live design system reference (palette, components, icons) |

### Authenticated
| Route | Purpose |
|---|---|
| `/dashboard` | Bento grid — AI recipe of the day, weekly meal plan, favorites count, nutrition snapshot, AI chat |
| `/planner` | 7-day meal planner with native HTML5 drag-and-drop + recipe library sidebar |
| `/favorites` | Pinterest-style masonry of saved recipes |
| `/shopping-list` | Auto-grouped shopping list by category (vegetables, dairy, protein, etc.) |
| `/profile` | Dietary preferences, favorite cuisine, allergies |

### AI (POST, JSON)
| Endpoint | Model | Returns |
|---|---|---|
| `/ai/generate-recipe` | Gemini 2.5 Flash | Structured recipe (title, ingredients, instructions, nutrition) |
| `/ai/substitute` | Gemini 2.5 Flash | 3 ranked alternatives with reasoning |
| `/ai/meal-plan` | Gemini 2.5 Flash | N-day plan with breakfast/lunch/dinner per day |
| `/ai/chat` | Groq Llama 3.3 70B | Server-Sent Events stream |

## Architecture

```
app/
  Http/Controllers/   — LandingController, ExploreController, RecipeController,
                        DashboardController, MealPlannerController, FavoritesController,
                        ShoppingListController, ProfileController, AiController
  Models/             — User, Recipe, Ingredient, MealPlan, MealPlanItem,
                        ShoppingList, ShoppingListItem
  Services/           — GeminiService (structured), GroqService (streaming)
  Console/Commands/   — CategorizeIngredients
database/
  migrations/         — Users (extended), recipes, ingredients, ingredient_recipe pivot,
                        favorites, meal_plans, meal_plan_items, shopping_lists, shopping_list_items
  seeders/            — TheMealDBSeeder (145 recipes), DemoUserSeeder
resources/
  views/components/   — 10 design-system components (sticker-label, paper-cta, ghost-cta,
                        floating-nav, banner-sticker, recipe-card, ingredient-pill,
                        sticky-note, wave-divider, squiggle-underline)
  views/              — landing, explore, recipe-detail, dashboard, planner,
                        favorites, shopping-list, profile, styleguide
  css/                — app.css + fonts.css (5 self-hosted families)
public/
  fonts/              — Fraunces, Caveat, Inter, Archivo, Shadows Into Light Two
  img/                — 197+ assets (icons, dividers, doodles, recipes, illustrations)
```

## Visual system

| Token | Value | Use |
|---|---|---|
| `cream` | `#F5EBD8` | Background base |
| `wine` | `#6A1B1A` | Hero blocks, dark sections |
| `tomato` | `#D14B3D` | Primary CTAs |
| `mustard` | `#E8B53B` | Sticker labels, highlights |
| `sage` | `#7B8E5C` | Vegetarian / success |
| `cocoa` | `#4A2C1A` | Footer |

Fonts: **Fraunces** display, **Caveat** doodle accent, **Inter** body, **Archivo** sticker chip.

Shadows are hard-offset paper-cut style (no blur): `shadow-paper-sm`, `shadow-paper`, `shadow-paper-lg`.

Every dark section transitions to the next via SVG wave dividers from `public/img/dividers/`.

See [DESIGN.md](DESIGN.md) for the full system or visit `/styleguide` live.

## Attribution (mandatory)

- **Food emoji** by [OpenMoji](https://openmoji.org) — licensed under [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- **Recipe data** from [TheMealDB](https://themealdb.com) — free public API
- **Fonts** from [Google Fonts](https://fonts.google.com) — SIL Open Font License
- **Open Doodles** illustrations — MIT License
- **unDraw** illustrations — unDraw License (no attribution required, included for completeness)

Full credits in [CREDITS.md](CREDITS.md).

## License

Code: MIT. Assets: see CREDITS.md per-asset.
