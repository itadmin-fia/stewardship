<?php

namespace App\Jobs;

use App\Mail\MenuNotification;
use App\Models\Menu;
use App\Models\Notification;
use App\Models\SentNotification;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendMenuNotificationToFamilies implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    /**
     * Create a new job instance.
     */
    public function __construct(public Menu $menu)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $isProd = app()->environment('production');
        if($isProd)
        {
            $notification = Notification::where('name', 'Hotlunch')->first();
            
            foreach (User::whereHas('notifications', fn($q) => $q->where('name', 'Hotlunch'))->whereDoesntHave('sentNotifications', fn($q) => $q->where('menu_id', $this->menu->id))->get() as $user) 
            {
                Mail::to($user->email)
                ->queue(new MenuNotification($this->menu, $user, $notification->id));

                SentNotification::create([
                    'user_id' => $user->id,
                    'notification_id' =>$notification->id,
                    'menu_id' => $this->menu->id,
                ]);
            }
        }
    }
}
