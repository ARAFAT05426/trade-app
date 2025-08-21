<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // Add this import

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        // Admin controls
        'sort_order',
        'status',

        // Core package info
        'program_type',
        'label',
        'starting_balance',

        // Default leverage / discount
        'leverage',
        'reset_discount_percent',

        // Flexible rules
        'rules',
    ];

    // Cast JSON & numeric columns
    protected $casts = [
        'rules'               => 'array',
        'starting_balance'       => 'integer',
        'reset_discount_percent' => 'decimal:2',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeProgramType($query, string $type)
    {
        return $query->where('program_type', $type);
    }

    // Add this relationship method
    public function phases(): HasMany
    {
        return $this->hasMany(PackagePhase::class);
    }
}
