<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Helpers\ImageHelper;
use App\Traits\HasImage;

#[Fillable(['product_id', 'path', 'is_primary', 'sort_order'])]
class ProductImage extends Model
{
    use HasImage, SoftDeletes;

    /**
     * Get the URL for the product image.
     */
    protected function url(): Attribute
    {
        return ImageHelper::mapToUrl($this, 'path');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
