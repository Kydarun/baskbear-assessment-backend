<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;
use App\Helpers\ImageHelper;
use App\Traits\HasImage;

#[Fillable(['slug', 'image'])]
class Category extends Model implements TranslatableContract
{
    use Translatable, HasImage;

    public $translatedAttributes = ['name', 'description'];

    /**
     * Get the URL for the category image.
     */
    protected function imageUrl(): Attribute
    {
        return ImageHelper::mapToUrl($this, 'image');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_categories');
    }
}
