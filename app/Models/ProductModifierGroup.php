<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['product_id', 'modifier_group_id'])]
class ProductModifierGroup extends Model
{
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
    public function group(): BelongsTo
    {
        return $this->belongsTo(ModifierGroup::class, 'modifier_group_id');
    }
}
