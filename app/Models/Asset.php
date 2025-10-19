<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Asset extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $table = 'assets';

    public function asset_type(): BelongsTo
    {
        return $this->belongsTo(AssetType::class);
    }

    public function owner_user(): BelongsTo
    {
        return $this->belongsTo(OwnerUser::class);
    }

    public function asset_unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function asset_currency(): BelongsTo
    {
       return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function asset_availability(): HasOne
    {
        return $this->hasOne(AssetAvailability::class);
    }

    public function property(): HasOne
    {
        return $this->hasOne(Property::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function scopeOwnerUser($query)
    {
        return $query->where('owner_id', Auth::user()->owner_id);
    }
}
