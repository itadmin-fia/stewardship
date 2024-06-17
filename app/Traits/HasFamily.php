<?php

namespace App\Traits;

use App\Models\Family;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


trait HasFamily {
    

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }
}