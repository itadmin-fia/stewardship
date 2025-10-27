<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Ramsey\Uuid\Type\Integer;

class Notification extends Model
{
    use HasFactory;

    public $subject = "Replace Me!";
    public $from = "";
    public $to = "";
    public $cc = "";
    public $bcc = "";
    public $html = "";

    public function setEmail(int $id, String $name, String $subj, String $cc_addr, String $bcc_addr, String $html_body)
    {
        $this->id = $id;
        $this->subject = $subj;
        $this->name = $name;
        $this->cc = $cc_addr;
        $this->bcc = $bcc_addr;
        $this->html = $html_body;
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
