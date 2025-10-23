<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Notification extends Model
{
    use HasFactory;

    public $subject = "Replace Me!";
    public $from = "";
    public $to = "";
    public $cc = "";
    public $bcc = "";
    public $html = "";

    public function setEmail(String $subj, String $from_addr, String $to_addr, String $cc_addr, String $bcc_addr, String $html_body)
    {
        $subject = $subj;
        $from = $from_addr;
        $to = $to_addr;
        $cc = $cc_addr;
        $bcc = $bcc_addr;
        $html = $html_body;
    }

    protected $guarded = [];

    protected $casts = [
        'staff' => 'boolean',
        'student' => 'boolean',
        'guardian' => 'boolean',
        'caterer' => 'boolean',
    ];

    public $timestamps = false;

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_notifications', 'notification_id', 'user_id' );
    }


}
