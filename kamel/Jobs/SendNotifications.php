<?php

namespace App\Jobs;

use App\Models\GoogleDriveFile;
use App\Models\Store;
use App\Models\TenantConfiguration;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SendNotifications implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 1000;

    public $order_id;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($order_id)
    {
    
        $this->order_id = $order_id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {

               foreach($notification_ids as $notification_id){

                $notification = Notification::find($notification_id);

                $device_token  = User::find($notification->user_id)->device_token;

                if($device_token != null){

                    Notification::PushFireBaseNotification($notification->title,$notification->body,$device_token);

                }
            
            }


    }
}
