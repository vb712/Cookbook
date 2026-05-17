# PRD.md

# CookBook — AI Recipe Search & Meal Planner

# 1. Product Overview

CookBook is a premium doodle-style recipe and meal planning web application built using:

* Laravel (mandatory backend)
* Blade templates
* TailwindCSS
* Alpine.js
* Shadcn-inspired component styling
* Framer Motion-inspired interactions/animations
* MySQL database
* Gemini API
* Groq API

The platform helps users:

* Discover recipes
* Search recipes using ingredients they already have
* Save favorite recipes
* Create meal plans
* Generate shopping lists
* Get AI-generated recipe suggestions
* Get dietary-aware recommendations

The application should feel:

* Fun
* Creative
* Premium
* Cartoon/doodle inspired
* Interactive
* Smooth and modern

The UI should NOT look like:

* Bootstrap dashboard
* Traditional admin panel
* Corporate SaaS
* Generic college project

The product should look like a modern food-tech web app.

---

# 2. Core Product Goal

Allow users to:

1. Find recipes easily
2. Discover recipes from available ingredients
3. Plan meals visually
4. Save favorite recipes
5. Generate shopping lists automatically
6. Get AI recipe recommendations
7. Enjoy a visually engaging doodle/cartoon experience

---

# 3. Tech Stack

# Backend

* Laravel 12
* PHP 8+
* Laravel Blade
* Laravel Routing
* Laravel Eloquent ORM

# Frontend

* Blade templates
* TailwindCSS
* Alpine.js
* Custom animated UI components
* Framer Motion inspired animations

# Database

* MySQL (XAMPP)

# APIs

* Gemini API
* Groq API

# Authentication

* Laravel Breeze

---

# 4. User Roles

# Only One Role

## User

All users have the same permissions.

No:

* Admin panel
* Admin dashboard
* Multi-role system
* Vendor accounts
* Moderators

---

# 5. Features

# A. Authentication System

## Features

* Register
* Login
* Logout
* Forgot password
* Session management
* User profile

## Profile Data

* Name
* Email
* Dietary preference
* Favorite cuisines
* Allergies

---

# B. Recipe Search System

## Recipe Search

Users can:

* Search by recipe name
* Search by ingredients
* Search by cuisine
* Search by meal type

## Filters

* Vegetarian
* Vegan
* High protein
* Low calorie
* Gluten free
* Indian
* Italian
* Mexican
* Breakfast
* Lunch
* Dinner
* Snacks

## Ingredient-Based Search

Users enter ingredients they already have.

Example:

```txt
Paneer, Onion, Tomato
```

System returns:

* Matching recipes
* Missing ingredients
* Match percentage
* Cooking time
* Calories

---

# C. Favorite Recipes

Users can:

* Save recipes
* Remove favorites
* Create favorite collections
* Quickly revisit saved recipes

Favorites should appear in:

* Dashboard
* Profile
* Meal planner suggestions

---

# D. AI Recipe Recommendation System

Using Gemini API and Groq API.

## Features

* AI recipe suggestions
* Personalized meal ideas
* Ingredient substitutions
* Dietary-aware suggestions
* Smart cooking recommendations

## Example Prompts

```txt
Suggest a high-protein vegetarian dinner under 500 calories.
```

```txt
Generate recipes using potato, onion and cheese.
```

## AI Outputs

* Recipe title
* Ingredients
* Cooking instructions
* Nutrition estimates
* Serving size

---

# E. Meal Planner

## Weekly Meal Planner

Users can:

* Plan breakfast/lunch/dinner
* Add recipes to calendar
* Rearrange meals
* Duplicate meals
* Save weekly plans

## Planner Features

* Drag-and-drop interactions
* Smooth animated transitions
* AI meal generation
* Quick add recipes

## AI Meal Plan

Generate plans based on:

* Calories
* Diet type
* Fitness goal
* Available ingredients

---

# F. Shopping List Generator

Automatically generate shopping lists from meal plans.

## Features

* Ingredient grouping
* Quantity calculation
* Checklist interactions
* Auto-update list
* Pantry-aware suggestions

## Categories

* Vegetables
* Dairy
* Protein
* Spices
* Grains
* Snacks

---

# G. Nutrition Dashboard

Track:

* Calories
* Protein
* Carbs
* Fat
* Weekly meal consistency

## Dashboard Features

* Animated stat cards
* Interactive charts
* Daily summaries
* Weekly summaries

---

# H. Recipe Details Page

Each recipe page contains:

* Recipe hero image
* Cooking time
* Ingredients
* Instructions
* Nutrition information
* Favorite button
* Similar recipes
* AI suggestions

## Additional Features

* Step-by-step cooking mode
* Animated instruction cards
* Ingredient highlighting
* Servings adjustment

---

# 6. UI/UX Direction

# Design Style

The application should use:

* Doodle-style illustrations
* Hand-drawn elements
* Cartoon-inspired UI
* Soft rounded cards
* Floating UI blocks
* Large playful typography
* Smooth animations
* Sticker-like labels
* Bento layouts
* Interactive hover effects

---

# Visual Feel

Combine inspiration from:

* Duolingo
* Headspace
* Notion illustrations
* Pinterest recipe cards
* Cartoon cookbooks
* Modern food apps

---

# UI Characteristics

## Components

* Rounded recipe cards
* Floating navigation
* Sticky doodle notes
* Animated buttons
* Paper-cut shadows
* Interactive ingredient tags

## Animations

* Hover bounce
* Card expansion
* Smooth fade transitions
* Floating background objects
* Animated loading states

---

# Color Palette

## Primary Colors

```txt
Cream White
Warm Orange
Tomato Red
Leaf Green
Soft Yellow
Chocolate Brown
```

## Background Style

* Paper texture inspired
* Soft gradients
* Light doodle patterns

---

# Typography

Use:

* Large rounded headings
* Friendly readable body text
* Bold playful section titles

---

# 7. Pages

# Public Pages

## Landing Page

Sections:

* Hero
* Recipe showcase
* AI meal planning section
* Features section
* Testimonials
* CTA section

---

## Explore Recipes

Features:

* Recipe grid
* Search bar
* Filters
* Trending recipes

---

## Recipe Details

Detailed recipe information.

---

# Protected Pages

## Dashboard

Contains:

* Recommended recipes
* Favorites
* Meal planner preview
* Nutrition summary
* AI suggestions

---

## Meal Planner

Calendar-based planner.

---

## Favorites

Saved recipes collection.

---

## Shopping List

Interactive checklist UI.

---

## Profile

Dietary settings and saved preferences.

---

# 8. Database Structure

# users

```txt
id
name
email
password
dietary_preference
favorite_cuisine
allergies
created_at
```

---

# recipes

```txt
id
title
description
image
cook_time
calories
protein
carbs
fat
instructions
meal_type
cuisine
created_at
```

---

# ingredients

```txt
id
name
unit
```

---

# recipe_ingredients

```txt
recipe_id
ingredient_id
quantity
```

---

# favorites

```txt
id
user_id
recipe_id
```

---

# meal_plans

```txt
id
user_id
week_start
```

---

# meal_plan_items

```txt
id
meal_plan_id
recipe_id
meal_time
day
```

---

# shopping_lists

```txt
id
user_id
meal_plan_id
```

---

# shopping_list_items

```txt
id
shopping_list_id
ingredient_name
quantity
is_completed
```

---

# 9. Functional Requirements

# Authentication

* Users must authenticate before saving recipes or creating meal plans.

---

# Recipe Search

* Search results should update dynamically.
* Ingredient tags should be clickable.
* Recipe cards should support animations.

---

# Meal Planner

* Users can drag recipes into planner slots.
* Planner should support weekly layout.
* Changes should save automatically.

---

# Shopping List

* Shopping list updates automatically.
* Items can be checked/unchecked.

---

# AI Integration

* Gemini API handles recipe generation.
* Groq API handles fast recommendation responses.
* AI outputs should be formatted cleanly.

---

# 10. Non-Functional Requirements

# Performance

* Fast page loads
* Optimized images
* Responsive interactions

---

# Responsiveness

Application must work on:

* Desktop
* Tablet
* Mobile

---

# Accessibility

* Readable typography
* Keyboard navigation
* Proper spacing
* High contrast where needed

---

# Security

* CSRF protection
* Form validation
* Secure password hashing
* API rate limiting

---

# 11. Landing Page Content

# Hero Section

Example:

```txt
Cook Better.
Plan Smarter.
Eat Happier.
```

CTA Buttons:

```txt
Explore Recipes
Generate Meal Plan
```

---

# Feature Sections

* Ingredient recipe search
* AI meal planner
* Smart shopping lists
* Favorite collections
* Nutrition tracking

---

# 12. Final Product Vision

CookBook should feel like:

* A premium interactive cookbook
* A modern doodle-style food app
* A fun AI-powered kitchen assistant
* A polished portfolio-level web application

The final project should prioritize:

* Visual creativity
* Smooth UX
* Interactive animations
* Fun browsing experience
* AI-assisted cooking workflows
* Clean Laravel architecture
