<?php

namespace App\Listeners;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class NotificationListener implements ShouldQueue
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
        
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        $notifications = $event->notifications;

     
            foreach($notifications as $notification){


                if($notification["type"]=="APP" && $notification["device_token"] != null){


                    Notification::PushFireBaseNotification($notification["title"],$notification["body"],$notification["device_token"]);

                }
                
                elseif($notification["type"]=="SMS"){


                    $response = Http::get('http://www.jawalbsms.ws/api.php/sendsms',["user"=>"Kammel App" ,"pass"=>"Kamel@2024Password","to"=>$notification["code"].$notification["phone"],"message"=>$notification["body"],"sender"=>"Kammel App","unicode"=>"u"]);

                }
                
            
            }
            

        
    }
}
