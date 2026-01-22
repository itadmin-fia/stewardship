<?php

namespace App\Jobs;

use App\Mail\CatererMenuNotification;
use App\Mail\MenuNotification;
use App\Models\Menu;
use App\Models\Notification;
use App\Models\SentNotification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendMenuNotificationToCaterer implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    /**
     * Create a new job instance.
     */
    public function __construct(public $menu, public $selectedMenuItems, public $starts_at, public $ends_at)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {   
        $isProd = app()->environment('production');
        if($isProd)
        {
            Mail::to($this->menu->cateringCompany->contact->email)
                ->bcc('business.mgr@fia.edu.ph')
                ->queue(new CatererMenuNotification($this->menu, $this->menu->cateringCompany, $this->selectedMenuItems, $this->starts_at, $this->ends_at));
        }
    }
}
