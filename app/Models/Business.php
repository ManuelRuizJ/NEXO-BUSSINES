<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Business extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'iva_rate',
        'tracks_inventory',
        'cancellations_enabled',
        'cashier_can_cancel_same_day',
    ];

    protected $attributes = [
        'iva_rate' => '0.1600',
        'tracks_inventory' => true,
        'cancellations_enabled' => true,
        'cashier_can_cancel_same_day' => false,
    ];

    protected function casts(): array
    {
        return [
            'iva_rate' => 'decimal:4',
            'tracks_inventory' => 'boolean',
            'cancellations_enabled' => 'boolean',
            'cashier_can_cancel_same_day' => 'boolean',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function roles(): HasMany
    {
        return $this->hasMany(Role::class);
    }
}
