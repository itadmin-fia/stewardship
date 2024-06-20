<?php

namespace App\Models;

use App\Traits\HasFamily;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class MealOrder extends Model
{
    use HasFactory, HasFamily;

    protected function casts(): array
    {
        return [
            'supplied' => 'boolean',
        ];
    }

    protected $guarded = [];

    public function orderable(): MorphTo
    {
        return $this->morphTo();
    }

    public function selectedMenuItem(): BelongsTo
    {
        return $this->belongsTo(SelectedMenuItem::class);
    }

    public function mealType(): BelongsTo
    {
        return $this->belongsTo(MealType::class);
    }

    public function menuOrder(): BelongsTo
    {
        return $this->belongsTo(MenuOrder::class);
    }

}
