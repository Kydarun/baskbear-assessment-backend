<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;

#[Fillable(['country_id', 'phone', 'coordinates', 'timezone'])]
class Outlet extends Model implements TranslatableContract
{
    use Translatable;
    public $translatedAttributes = ['name', 'address'];

    protected $hidden = ['coordinates'];
    protected $appends = ['latitude', 'longitude'];

    /**
     * Get latitude from coordinates (Parses MySQL binary Point)
     */
    public function getLatitudeAttribute()
    {
        $raw = $this->attributes['coordinates'] ?? null;
        if (is_null($raw)) return null;

        // MySQL Point format: 4 bytes SRID + 1 byte Order + 4 bytes Type + 8 bytes X + 8 bytes Y
        $data = unpack('LSRID/Corder/Ltype/dx/dy', $raw);
        return (float) $data['y'];
    }

    /**
     * Get longitude from coordinates (Parses MySQL binary Point)
     */
    public function getLongitudeAttribute()
    {
        $raw = $this->attributes['coordinates'] ?? null;
        if (is_null($raw)) return null;

        $data = unpack('LSRID/Corder/Ltype/dx/dy', $raw);
        return (float) $data['x'];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
