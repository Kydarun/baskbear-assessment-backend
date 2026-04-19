<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

use Illuminate\Database\Eloquent\SoftDeletes;
use App\Helpers\ImageHelper;
use App\Traits\HasImage;

#[Fillable(['code', 'locale', 'name', 'currency_code', 'flag', 'tax_percentage'])]
class Country extends Model
{
    use HasImage, SoftDeletes;

    /**
     * Get the URL for the country's flag.
     */
    protected function flagUrl(): Attribute
    {
        return ImageHelper::mapToUrl($this, 'flag');
    }

    /**
     * Update the country flag image.
     */
    public function updateFlag(UploadedFile $file): void
    {
        $this->updateImage($file, 'flag', 'flags');
    }

    public function outlets(): HasMany
    {
        return $this->hasMany(Outlet::class);
    }
    public function productPrices(): HasMany
    {
        return $this->hasMany(ProductPrice::class);
    }
}
