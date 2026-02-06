<?php

namespace App\Models;

use App\Helpers\CacheHelper;
use BcMath\Number;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class XeroAccount extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    protected $fillable = [
        'code',
        'name',
        'department_id',
        'annual_budget',
        'used_budget',
        'pending_budget'
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
        ];
    }
}
