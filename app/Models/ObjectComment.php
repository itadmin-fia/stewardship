<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ObjectComment extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'id');
    }

    protected $fillable = [
        'object_type',
        'object_id',
        'staff_id',
        'comment',
    ];

    protected $casts = [
        'date' => 'datetime:m/d/Y',
    ];
}