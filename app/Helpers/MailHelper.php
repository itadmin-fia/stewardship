<?php

namespace App\Helpers;

use App\Mail\EmailHtmlNotification;
use App\Models\Notification;
use App\Models\PurchaseOrderApproval;
use App\Models\SentNotification;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class MailHelper
{
    public static function SendNotificationToUser(User $user, Notification $notification)
    {
        $subscribed = CacheHelper::CacheFindObj('userNotifications', 'user_id', [$user->id]);
        $obj = array_column($subscribed, null, 'name')[$notification->name] ?? false;
        if($obj != null)//subscribed
        {
            $isProd = app()->environment('production');
            Mail::to(($isProd ? $user->email : 'it.admin@fia.edu.ph'))
            ->cc($notification->cc)
            ->bcc($notification->bcc)
            ->sendNow(new EmailHtmlNotification($notification, $user, $notification->id));

            SentNotification::create([
                'user_id' => $user->id,
                'notification_id' =>$notification->id,
                'menu_id' => null,
            ]);
        }
    }
}