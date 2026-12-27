<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'discount_type',
        'discount_value',
        'max_uses',
        'used_count',
        'starts_at',
        'ends_at',
        'active',
        'usage_limit',
    ];

    protected $casts = [
        'active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function isUsable(): bool
    {
        $limits = array_filter([$this->usage_limit, $this->max_uses], fn($v) => $v !== null);
        $limit = $limits ? min($limits) : null;
        return $this->active
            && (!$this->starts_at || $this->starts_at <= now())
            && (!$this->ends_at || $this->ends_at >= now())
            && ($limit === null || $this->used_count < $limit);
    }

    public function applyTo(float $subtotal): float
    {
        $discount = $this->discount_type === 'percent'
            ? $subtotal * (float) $this->discount_value / 100
            : (float) $this->discount_value;
        return round(max(0, $subtotal - $discount), 2);
    }
}
