<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Staff extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = 'staff';

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }
}
