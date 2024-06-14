<?php

namespace App\Models;

use App\Traits\HasContact;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CateringCompany extends Model
{
    use HasFactory, HasContact;

    protected $guarded = [];

    public function caterers(): HasMany
    {
        return $this->hasMany(Caterer::class);
    }
}
