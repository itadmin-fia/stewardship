<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\URL;

class PurchaseOrderApproval extends Model
{
    use HasFactory;
    
    protected $guarded = [];
    
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function purchase_order(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id', 'id');
    }

    public function department_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'department_user_id', 'id');
    }

    public function department_status(): HasOne
    {
        return $this->hasOne(Category::class, 'id', 'department_status_id');
    }

    public function business_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'business_user_id', 'id');
    }

    public function business_status(): HasOne
    {
        return $this->hasOne(Category::class, 'id', 'business_status_id');
    }

    public function approval_link()
    {
        $strOut = URL::signedRoute('purchase_order_approval.show', ['purchase_order_approval' => $this->id]);
        return $strOut;
    }

    public function order_link()
    {
        $strOut = URL::signedRoute('purchase_order.show', ['purchase_order' => $this->purchase_order_id]);
        return $strOut;
    }

    public function HTML(String $mod = 'is waiting for your review.')
    {
        $strOut = "";
        try
        {
            $strOut = <<<EOF
            Purchase Order #{$this->purchase_order->id}: {$this->purchase_order->description} {$mod}

            EOF;
        }
        catch(\Throwable $e)
        {
            $strOut = $e->getMessage();
        }

        return $strOut;
    }

    public function button_text()
    {
        return 'View Purchase Order ' . $this->purchase_order->status->name;
    }

    protected $fillable = [
        'department_id',
        'purchase_order_id',
        'department_user_id',
        'department_status_id',
        'date_department_approved',
        'business_user_id',
        'business_status_id',
        'date_business_approved',
        'approved'
    ];

    protected $casts = [
        'date_department_approved' => 'datetime:m/d/Y',
        'date_business_approved' => 'datetime:m/d/Y',
        'date' => 'datetime:m/d/Y',
        'date_required' => 'datetime:m/d/Y',
        'purchase_order.date' => 'datetime:m/d/Y',
        'purchase_order.date_required' => 'datetime:m/d/Y',
    ];
}