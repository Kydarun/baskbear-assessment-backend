<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['sku', 'is_active'])]
class Product extends Model implements TranslatableContract
{
    use Translatable;

    public $translatedAttributes = ['name', 'description'];

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }
    public function prices(): HasMany
    {
        return $this->hasMany(ProductPrice::class);
    }
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'product_categories');
    }
    public function modifierGroups(): BelongsToMany
    {
        return $this->belongsToMany(ModifierGroup::class, 'product_modifier_groups');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'product_tag');
    }

    public function outletAvailability(): HasMany
    {
        return $this->hasMany(OutletProductAvailability::class);
    }

    /**
     * Scope a query to only include active products.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to filter products by a specific locale's country.
     */
    public function scopeForLocale($query, $locale)
    {
        $country = Country::where('locale', $locale)->first();

        if ($country) {
            return $this->scopeForCountry($query, $country->id);
        }

        return $query->with('prices');
    }

    /**
     * Scope a query to filter products by country availability and restrict pricing records in response.
     */
    public function scopeForCountry($query, $countryId)
    {
        return $query->whereHas('prices', function ($q) use ($countryId) {
            $q->where('country_id', $countryId)
                ->where('is_available', true);
        })->with(['prices' => function ($q) use ($countryId) {
            $q->where('country_id', $countryId)
                ->where('is_available', true);
        }]);
    }
}
