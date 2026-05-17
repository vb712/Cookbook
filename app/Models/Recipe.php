<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'description', 'image',
        'cook_time', 'calories', 'protein', 'carbs', 'fat',
        'instructions', 'meal_type', 'cuisine', 'is_ai_generated',
    ];

    protected $casts = [
        'instructions'    => 'array',
        'is_ai_generated' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Recipe $recipe) {
            if (empty($recipe->slug)) {
                $base = Str::slug($recipe->title);
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->exists()) {
                    $slug = "{$base}-{$i}";
                    $i++;
                }
                $recipe->slug = $slug;
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class)->withPivot('quantity');
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['q'] ?? null, fn($q, $v) => $q->where('title', 'like', "%{$v}%"))
            ->when($f['cuisine'] ?? null, fn($q, $v) => $q->where('cuisine', $v))
            ->when($f['meal_type'] ?? null, fn($q, $v) => $q->where('meal_type', $v))
            ->when($f['ingredients'] ?? null, function ($q, $names) {
                $lower = array_map('strtolower', (array) $names);
                $q->whereHas('ingredients', fn($iq) => $iq->whereIn('name', $lower))
                  ->withCount(['ingredients as match_count' => fn($iq) => $iq->whereIn('name', $lower)])
                  ->orderByDesc('match_count');
            });
    }
}
