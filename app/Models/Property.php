<?php

namespace App\Models;

use Database\Factories\PropertyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'owner_id', 'title', 'description', 'image_path', 'type', 'transaction_type', 'price', 'surface',
    'address', 'city', 'postal_code', 'latitude', 'longitude', 'bedrooms', 'bathrooms', 'status', 'views',
])]
class Property extends Model
{
    /** @use HasFactory<PropertyFactory> */
    use HasFactory;

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when(! empty($filters['city']), fn (Builder $query): Builder => $query->where('city', 'like', '%'.$filters['city'].'%'))
            ->when(! empty($filters['type']), fn (Builder $query): Builder => $query->where('type', $filters['type']))
            ->when(! empty($filters['transaction_type']), fn (Builder $query): Builder => $query->where('transaction_type', $filters['transaction_type']))
            ->when(isset($filters['min_price']) && $filters['min_price'] !== '', fn (Builder $query): Builder => $query->where('price', '>=', $filters['min_price']))
            ->when(isset($filters['max_price']) && $filters['max_price'] !== '', fn (Builder $query): Builder => $query->where('price', '<=', $filters['max_price']))
            ->when(isset($filters['min_surface']) && $filters['min_surface'] !== '', fn (Builder $query): Builder => $query->where('surface', '>=', $filters['min_surface']))
            ->when(isset($filters['max_surface']) && $filters['max_surface'] !== '', fn (Builder $query): Builder => $query->where('surface', '<=', $filters['max_surface']))
            ->when(isset($filters['bedrooms']) && $filters['bedrooms'] !== '', fn (Builder $query): Builder => $query->where('bedrooms', '>=', $filters['bedrooms']));
    }

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'surface' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
            'views' => 'integer',
        ];
    }
}
