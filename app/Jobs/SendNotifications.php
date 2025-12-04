<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\FootBallMatchPlayer;
use App\Events\NotificationCreate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;


class SendNotifications implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 1000;

    public $match_id;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($match_id)
    {
    
        $this->match_id = $match_id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {



file_put_contents("aa.txt", "sss");


         //   $users_ids = FootBallMatchPlayer::where("foot_ball_match_id",$this->match_id)->pluck("user_id")->toArray();
            
            $users_ids = [91];
            foreach ($users_ids as $id){
                
                    
                $user = User::find($id);
    
                $arr[] = ["title"=>"تم تأكيد المباراة","body"=>"لقد انتقلت من قائمة  الي  ","type"=>"APP","device_token"=>$user->fcm_token];
                
                NotificationCreate::dispatch($arr);
                
            }
            
            


    }
}
