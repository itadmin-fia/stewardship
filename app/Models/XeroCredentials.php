<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Http;

class XeroCredentials extends Model
{
    use HasFactory;

    protected $guarded = [];
    
    public $xero_cid = config('xero_cid');
    public $xero_secret = config('xero_secret');
    public $xero_scopes = config('xero_scopes');
    
    protected $fillable = [
        'token',
        'refresh_token',
        'expires',
    ];
}