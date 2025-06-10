<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $fillable = [
        'department_id',
        'description',
        'date',
        'supplier',
        'qty',
        'item_description',
        'amount',
        'date_required',
        'priority',
        'account',
        'order_status',
    ];
}