<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function priority(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'priority_id', 'id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'status_id', 'id');
    }
    
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(PurchaseOrderDetail::class, 'purchase_order_id', 'id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(PurchaseOrderComment::class, 'purchase_order_id', 'id');
    }

    protected $fillable = [
        'department_id',
        'description',
        'date',
        'date_required',
        'supplier',
        'priority_id',
        'status_id',
    ];

    protected $casts = [
        'date' => 'datetime:m/d/Y',
        'date_required' => 'datetime:m/d/Y',
    ];
}