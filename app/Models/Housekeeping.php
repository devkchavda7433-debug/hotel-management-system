<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Housekeeping extends Model
{
    use HasFactory;

    protected $table = 'housekeeping';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    // Relationships
    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }
}
