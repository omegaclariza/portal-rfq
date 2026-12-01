<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'rfq_number',
        'company_name',
        'shipping_address',
        'notes',
        'status',
        'sph_number',
        'sph_issued_at',
        'sph_valid_until',
        'total_price',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'sph_issued_at'   => 'date',
            'sph_valid_until' => 'date',
            'total_price'     => 'decimal:2',
            'responded_at'    => 'datetime',
        ];
    }

    // ─── Relasi ───────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class);
    }

    public function quotationItems(): HasMany
    {
        return $this->hasMany(QuotationItem::class);
    }
}
