<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackagePhase extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_id',
        'phase_number',
        'phase_label',

        // Limits / rules
        'time_limit_unlimited',
        'time_limit_days',
        'max_daily_loss_percent',
        'max_overall_loss_percent',
        'profit_target_percent',
        'profit_share_percent',

        // Leverage / discount
        'leverage',
        'reset_discount_percent',

        // Fee
        'one_time_fee_type',
        'one_time_fee_cents',

        // Flexible JSON
        'attributes',
    ];

    protected $casts = [
        'attributes'              => 'array',
        'time_limit_unlimited'  => 'boolean',
        'time_limit_days'       => 'integer',
        'max_daily_loss_percent'   => 'decimal:2',
        'max_overall_loss_percent' => 'decimal:2',
        'profit_target_percent'    => 'decimal:2',
        'profit_share_percent'     => 'decimal:2',
        'reset_discount_percent'   => 'decimal:2',
        'one_time_fee_cents'       => 'integer',
    ];

    /** 🔎 Scopes */
    public function scopeOfPackage($query, int $packageId)
    {
        return $query->where('package_id', $packageId);
    }

    public function scopePhase($query, int $number)
    {
        return $query->where('phase_number', $number);
    }

    /** 🔗 Relationships */
    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
