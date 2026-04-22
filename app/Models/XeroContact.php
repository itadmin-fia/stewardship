<?php

namespace App\Models;

use App\Helpers\CacheHelper;
use BcMath\Number;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class XeroContact extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $fillable = [
        'contact_id',
        'name',
        'contact_status'];
}