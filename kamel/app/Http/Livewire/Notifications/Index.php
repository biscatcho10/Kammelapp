<?php

namespace App\Http\Livewire\Notifications;

use App\Events\NotificationCreate;
use App\Models\Notification;
use App\Models\User;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{



    use WithPagination,WithFileUploads;

    public $search;

    protected $queryString = ['search'];


    public $add_notification_tab = "main", $add_notification , $modal_backdrop;


    public $title,$body;
    public $notifications , $players = [];


    public $players_ids = [],$types=[];



    public $listeners = ["OpenAddNotificationModal","SetSearchKeyWord" => "SetSearchKeyWord"];

    public function render()
    {

        $this->emit("SelectPickerReFresh");

        $this->notifications = Notification::paginate()->toArray();
        return view('livewire.notifications.index_'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){

        $this->players = User::FilterByType("Player")->FilterByActive("1")->get()->toArray();

    }

    
    public function OpenAddNotificationModal()
    {
        $this->add_notification = 1;
        $this->modal_backdrop = 1;
    }
    public function SendNotification(){



        try {

            $arr = [];


            $users = null;
            if(in_array("all",$this->players_ids)){
              $users = User::FilterByType("Player")->FilterByActive("1");
            }
            else{

                $users = User::whereIn("id", $this->players_ids);


            }

            if(in_array("APP",$this->types)){
                  $users = $users->whereNotNull("fcm_token");
            }
            $users = $users->get();


            foreach ($users as $user) {



                    if(in_array("APP",$this->types)){
                       
                        $notification = Notification::CreateNotification(["user_id" => $user->id, "title"=>$this->title,"body"=>$this->body,"type"=>"APP"]);

                        if ($notification) {

                            $arr[] = ["title"=>$notification->title,"body"=>$notification->body,"device_token"=>$user->fcm_token,"type"=>"APP"];


                        }


                    }
                    else{
                        
                        $notification = Notification::CreateNotification(["user_id" => $user->id, "title"=>$this->title,"body"=>$this->body,"type"=>"SMS"]);

                        if ($notification) {

                            $arr[] = ["title"=>$notification->title,"body"=>$notification->body,"device_token"=>$user->fcm_token,"type"=>"SMS","phone"=>$user->phone,"code"=>$user->code];

                        }

                    }
                    
                
            }


            NotificationCreate::dispatch($arr);


        } catch (\Throwable $th) {
            //throw $th;
          //  dd($th->getMessage());
        }

        $this->CloseAddNotificationModal();
    }
    

    public function CloseAddNotificationModal()
    {
        $this->add_notification = 0;
        $this->modal_backdrop = 0;
        $this->players_ids = [];
        $this->types = [];
        $this->title = null;
        $this->body = null;
        $this->emit('TableUpdated');

    }


    
    public function SetSearchKeyWord($search_word)
    {
        $this->search = $search_word;
        $this->paginators["page"] = 1;
        $this->emit('TableUpdated');

    }

        
    public function updatedPage(){

        $this->emit('TableUpdated');

    }

}
