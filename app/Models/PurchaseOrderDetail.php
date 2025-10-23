<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseOrderDetail extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function status(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'status_id', 'id');
    }

    public function xero_account(): BelongsTo
    {
        return $this->belongsTo(XeroAccount::class, 'xero_account_id', 'id');
    }

    protected $fillable = [
        'purchase_order_id',
        'item_description',   
        'qty',
        'price',             
        'xero_account_id',
        'status_id',
        'amount',
    ];
}