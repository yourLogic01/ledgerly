<?php

namespace App\Models;

use App\Models\Concerns\ResolvesNumericRouteKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChartOfAccount extends Model
{
    use HasFactory, ResolvesNumericRouteKey, SoftDeletes;

    protected $fillable = ['code', 'name', 'coa_category_id'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(CoaCategory::class, 'coa_category_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'coa_id');
    }
}
