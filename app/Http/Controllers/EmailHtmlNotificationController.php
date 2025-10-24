<?php

namespace App\Http\Controllers;

use App\Jobs\SendHtmlNotificationToUsers;
use App\Models\Notification;

class EmailHtmlNotificationController extends Controller
{
    public function __invoke(Notification $notification)
    {        
        SendHtmlNotificationToUsers::dispatch($notification);   
    }    
}
