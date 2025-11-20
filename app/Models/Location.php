<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'building',
        'floor',
        'area',
        'address',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }

    public function movementsFrom()
    {
        return $this->hasMany(AssetMovement::class, 'from_location_id');
    }

    public function movementsTo()
    {
        return $this->hasMany(AssetMovement::class, 'to_location_id');
    }
}