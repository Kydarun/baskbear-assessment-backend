<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['type', 'value', 'min_spend', 'starts_at', 'expires_at', 'is_active'])]
class Discount extends Model implements TranslatableContract
{
    use Translatable;

    public $translatedAttributes = ['name'];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
