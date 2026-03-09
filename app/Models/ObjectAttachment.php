<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ObjectAttachment extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    protected $fillable = [
        'object_type',
        'object_id',
        'user_id',
        'name',
        'google_file_id',
        'updated_at'
    ];

    protected $casts = [
        'updated_at' => 'datetime:m/d/Y H:i',
    ];

    protected $appends = ['view_url'];

    public function getViewUrlAttribute(): string
    {
        return "https://drive.google.com/file/d/{$this->google_file_id}/view?usp=sharing";
    }
}