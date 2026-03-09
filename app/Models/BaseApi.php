<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BaseApi extends Model
{
    use HasFactory;

    protected $table = 'apis';

    protected $fillable = [
        'token',
        'refresh_token',
        'expires',
        'refresh_expires',        
    ];
}