<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;

#[Fillable(['name'])]
#[WithoutTimestamps]
class ModifierGroupTranslation extends Model
{
}
