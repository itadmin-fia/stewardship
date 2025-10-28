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
    public $cc = "";
    public $bcc = "";
    public $html = "";
    public $markdown = "";
    public $context;

    /**
     * Set up parameters to pass to do dynamic binding of the notification for use in an email.
     */
    public function setEmail(int $id, String $name, String $subj, String $cc_addr = "", String $bcc_addr = "", String $html_body = "", String $markDn = "mail.html_notification", $contxt = null)
    {
        $this->id = $id;
        $this->subject = $subj;
        $this->name = $name;
        $this->cc = $cc_addr;
        $this->bcc = $bcc_addr;
        $this->html = $html_body;
        $this->markdown = $markDn;
        $this->context = $contxt;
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
