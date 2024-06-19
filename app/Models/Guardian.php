<?php

namespace App\Models;

use App\Traits\HasFamily;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Guardian extends Model
{
    use HasFactory, HasFamily;

    protected $guarded = [];

    public function user()
    {
        return $this->hasOne(User::class);
    }

    // public function students(): BelongsToMany
    // {
    //     return $this->belongsToMany(User::class, 'student_guardians', 'guardian_id', 'student_id' );
    // }
}
