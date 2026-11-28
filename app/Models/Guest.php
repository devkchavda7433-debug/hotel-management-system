<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Guest extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function activeReservations(): HasMany
    {
        return $this->reservations()
            ->whereIn('status', ['confirmed', 'checked_in']);
    }

    public function getFullDocumentAttribute(): ?string
    {
        if (!$this->document_type || !$this->document_number) {
            return null;
        }
        return strtoupper($this->document_type) . ': ' . $this->document_number;
    }

    public static function findByEmailOrPhone(string $value): ?self
    {
        return static::where('email', $value)
            ->orWhere('phone', $value)
            ->first();
    }
}
