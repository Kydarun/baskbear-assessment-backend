<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class ImageHelper
{
    public static function mapToUrl(Model $model, string $column): Attribute
    {
        return Attribute::make(
            get: fn() => $model->{$column} ? url("api/v1/media/" . $model->{$column}) : null,
        );
    }
}
