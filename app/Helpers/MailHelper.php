<?php

namespace App\Helpers;

class MailHelper
{
    public static function SendMailToUser(User $user, Mail $mail)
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