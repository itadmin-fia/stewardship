<?php

namespace App\Jobs;

use App\Mail\EmailHtmlNotification;
use App\Models\Notification;
use App\Models\SentNotification;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendHtmlNotificationToUsers implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    /**
     * Create a new job instance.
     */
    public function __construct(public Notification $notification)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach (User::whereHas('notifications', fn($q) => $q->where('name', $this->notification->name))->whereDoesntHave('sentNotifications', fn($q) => $q->where('notification_id', $this->notification->id))->get() as $user) 
        {
            $isProd = app()->environment('production');
            Mail::to(($isProd ? $user->email : 'it.admin@fia.edu.ph'))
            ->cc($this->notification->cc)
            ->bcc($this->notification->bcc)
            ->queue(new EmailHtmlNotification($this->notification, $user, $this->notification->id));

            SentNotification::create([
                'user_id' => $user->id,
                'notification_id' =>$this->notification->id,
                'menu_id' => null,
            ]);
        }
    }
}
