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

    public function to_xero_invoice()
    {
        $lines = [];

        foreach($this->details as $detail)
        {
            array_push($lines, (object)[
                'Description' => $detail->item_description,
                'UnitAmount' => $detail->price,
                'TaxType' => 'NONE',
                'TaxAmount' => 0,
                'Quantity' => $detail->qty,
                'AccountCode' => $detail->xero_account->code,
                'LineAmount' => $detail->amount
            ]);
        }
        return (object)[
            'Invoices' => [ 
                (object)[
                    'TYPE' => 'ACCPAY',
                    'AmountDue' => 0,
                    'AmountPaid' => $this->total,
                    'CurrencyCode' => 'PHP',
                    'Contact' => (object)[
                        'Name' => empty($this->supplier) ? "FIA Office Assistant" : $this->supplier
                    ],
                    'DateString' => $this->date->toDateTimeString(),
                    'DueDateSTring' => $this->date_required->toDateTimeString(),
                    'Status' => 'DRAFT',
                    'SubTotal' => $this->total,
                    'TotalTax' => 0,
                    'Total' => $this->total,
                    'LineItems' => $lines
                ]
            ]
        ];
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
        'total',
        'xero_invoice_id',
    ];

    protected $casts = [
        'date' => 'datetime:m/d/Y',
        'date_required' => 'datetime:m/d/Y',
    ];
}