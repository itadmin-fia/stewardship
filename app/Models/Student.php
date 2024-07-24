<?php

namespace App\Models;

use App\Traits\HasFamily;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    use HasFactory, HasFamily;

    protected $guarded = [];

    protected $casts = [
        'disabled_meats' => 'array',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // public function guardians(): BelongsToMany
    // {
    //     return $this->belongsToMany(User::class, 'student_guardians', 'student_id', 'guardian_id' );
    // }
}
