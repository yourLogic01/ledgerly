<?php

namespace App\Models;

use App\Models\Concerns\ResolvesNumericRouteKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CoaCategory extends Model
{
    use HasFactory, ResolvesNumericRouteKey, SoftDeletes;

    protected $fillable = [
        'name',
        'type',
    ];

    public function accounts(): HasMany
    {
        return $this->hasMany(ChartOfAccount::class);
    }
}
