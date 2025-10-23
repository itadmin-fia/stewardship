<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function priority(): HasOne
    {
        return $this->hasOne(Category::class, 'id', 'priority_id');
    }

    public function status(): HasOne
    {
        return $this->hasOne(Category::class, 'id', 'status_id');
    }
    
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(PurchaseOrderDetail::class, 'purchase_order_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function approval(): HasOne
    {
        return $this->hasOne(PurchaseOrderApproval::class, 'id', 'approval_id');
    }

    protected $fillable = [
        'department_id',
        'description',
        'date',
        'date_required',
        'supplier',
        'priority_id',
        'status_id',
        'user_id',
        'approval_id',
        'total'
    ];

    protected $casts = [
        'date' => 'datetime:m/d/Y',
        'date_required' => 'datetime:m/d/Y',
    ];
}