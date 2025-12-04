<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;


function urlsafeB64Encode($input)
{
    return \str_replace('=', '', \strtr(\base64_encode($input), '+/', '-_'));
}
class Notification extends Model
{
    use HasFactory;
    
    protected $appends = ["readable_date","user_name","user_phone"];



    
    public function User(){

        return $this->belongsTo(User::class,"user_id");
    }


    protected function userName(): Attribute
    {
        return Attribute::make(
            get: function () {

               return $this->User->name;
            },
        );
    }

    
    protected function userPhone(): Attribute
    {
        return Attribute::make(
            get: function () {

               return $this->User->code . " " .$this->User->phone ;
            },
        );
    }
    
    protected function readableDate(): Attribute
    {
        return Attribute::make(
            get: function () {

                Carbon::setLocale('ar');

                return $this->created_at->diffForHumans();
            },
        );
    }

    
    public static function PushFireBaseNotification($title,$body,$device_token)
    {


        $t2 = time() + 1000;
        $t1 = time();

        $jwt_header = json_encode(["alg" => "RS256", "typ" => "JWT"]);
       
        $jwt_payload = json_encode([
            "iss" => "firebase-adminsdk-fbsvc@kammel-app.iam.gserviceaccount.com",
            "scope" => "https://www.googleapis.com/auth/firebase.messaging",
            "aud" => "https://oauth2.googleapis.com/token",
            "exp" => $t2,
            "iat" => $t1
        ], JSON_UNESCAPED_SLASHES);



        $private_key = "-----BEGIN PRIVATE KEY-----\nMIIEvgIBADANBgkqhkiG9w0BAQEFAASCBKgwggSkAgEAAoIBAQDLoxy2oDnMRC8v\nR7IivP7auEmyPz+u04HzCS3yv+f955eEJluC6pKELeRbphEp6a0gUB/ubnGXkXhq\nWlwQ4Deoi5RowHQSbBuX0Kqvjfxicalq7am/Z8tbYP1cJf8rhV2jM+kSUFmf/lk1\nMZmOwB7CUse10RJ7SzlbMF8Y80LxdQtnCyu85m5waRjPE5dJL7PGZQvDAU9DJ0pr\nb6o//Bgb1iXagtAc+Q+ybP3qXT0Yq+qUB7/UGwSl6eL+gR1xur6ir+8q1Ii+zZnm\nDRhgfnoSoy3iM7U3FELIaoQk3uZdqrQiqNUVFaIfQHZ6j+OcmjvpTt0IC1+vRI8T\nmtMoM+lFAgMBAAECggEAHL8QaRlyP0sqzAZXd77tTSvxv1ddYo0aDZhwo5GCqt2c\nDnwps+/wMfeWgneNebiyh1q4PzzZDTfsYzsRPxKf2Munbigo2obnWEWNKs4k4DLC\nY0VcjpgU5XfqHC2C+X5Qqx7DWqH8HPFXX4J6dmPZk74C0kBK1xvV43EPI6MHgrUu\nIZWUKols0sOgxXoiBht0l+VmjGeUGO3cpqtflEiwudKYcjR0EGxH11T5PGQKZe2a\nHmnoQgfY0dYSzv+GM5YwcsdJuYevZ/dauxzme0FV4ruy0OvBNSHKKXA8njlHFoKq\nK0obPj3l7JCDNWg61NjvJ+nExjAyabdl0Cv4aaYMmwKBgQDrqrSv4tdyDpQKjBOh\n25jIA+3crro0A4ogg9bKr7BUp+4lSDZX/7JOObfo6fIlAe5D6gPXf71wEbA4tCiU\nQy7MgoQnUrKUnn9DJh/rzbZfiOSIGxxJLglJSnDGcdK3/bq8Ra6woqkPekja8pD1\nE3+51OlEpriYoJaa08ubgQ6swwKBgQDdNPNi5ywSeOzaGT8lVYeusYRidMcLS7wq\nwvlCTc73Vfwcm6BuErlgV6/Zraj1eRkaXuo5Uyiw6MOBVcdW8RQBCpS5OZ7nlkLW\nBjUoeUYdRo6GqHw19ILL6U0SPGkF8G3onh1IrDmuUQ5cCrrlQ3m5ftYPQbzMA0xN\nOVqth2TRVwKBgQDBNpSrO3zNqzwepZeW9TZ+jhIfAzXwXRKK8+xPAtm7nm62LE05\nuo6SaenpUJzRUJLrJVp+/ODwl9/1rWcznx0oWL1GjBuTk5rdD83OAztJei97k1aO\nfOrqJtjtKfbMGH9Xyn2dnc6jvOssbwD/nTvzvKZ/PX1MzSSMzaY52QaSBwKBgQDA\n0FfZ/NDQpTEnBlyhSUVEg512SH37HZ+90kd8gOAHfZ6MvSaA67dEAAra/eFJXq3/\n633US+UrFyjawo9H/ElIgxWRwmT9Tl+huLV7OwJfoFG5lID4ctHTtd8lJx0QPTtA\nSRoTb3Ozuxl+JygzkLY4dxNVJyLO3Y0TvwuIOH0rbwKBgHSMGoErncUbHhEzS6JC\nX7+IUtke+rfWnQQXjIF0u3kFzUjThD6lVJmCdP1vdlz21Qgr8S2rstzlwPHT0WQi\n7vsEsOAmneQRCPmAL4CjebtqvAvjg4JUR8CZmZYZY5a/+yrtlBdxlW7wPAr7Oqpb\nsu5eE4x+jAaHrFUGu1a/2MaD\n-----END PRIVATE KEY-----\n";


        

        $base64UrlHeader = urlsafeB64Encode($jwt_header);

        // Encode Payload to Base64Url String
        $base64UrlPayload = urlsafeB64Encode($jwt_payload);

        $signature = null;

        openssl_sign($base64UrlHeader . "." . $base64UrlPayload, $signature, $private_key, "sha256");



        $base64UrlSignature = urlsafeB64Encode($signature);



        $jwt = $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;


        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=urn%3Aietf%3Aparams%3Aoauth%3Agrant-type%3Ajwt-bearer&assertion=" . $jwt);

        $headers = array();
        $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }

        $token = json_decode($result)->access_token;



        $ch = curl_init();

        $message_details = ["message" => [
            "token" => $device_token,
            "notification" => [
                "title" => $title,
                "body" => $body,
            ]
        ]];



        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/kammel-app/messages:send');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message_details, true));

        $headers = array();
        $headers[] = 'Authorization: Bearer ' . $token;
        $headers[] = 'Content-Type: application/json';
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }

        file_put_contents("aa.txt", $result);

        curl_close($ch);
        return $result;
    }


    public static function CreateNotification($arr){


        
        try {

            $notification = new Notification();

            $notification->type = $arr["type"];
            $notification->user_id = $arr["user_id"];
            $notification->title =  $arr["title"];
            $notification->body =  $arr["body"];
            $notification->save();

            return $notification;

        } catch (\Throwable $th) {

            file_put_contents("CreateOrderStateNotification.txt", $th->getMessage() . " Auth " . Auth::id());
            return null;
        }

    }

    public static function GetGroupedNotifications($type=null,$seen=0){
        
        return Notification::orderBy("id","DESC")->FilterByAuthUser()->FilterByType($type)->FilterBySeen($seen)->get()->groupBy("type")->toArray();
    }


    
    public function  scopeFilterByAuthUser($query)
    {

        return $query->where("user_id",Auth::id());
        

    }

    public function scopeFilterByType($query,$type)
    {

        if($type!=null){

            return $query->where("type",$type);
            
        }
            

    }

    
    public function scopeFilterBySeen($query,$seen)
    {

        if($seen!==null){

            return $query->where("seen",$seen);
        
        }
       

    }

}
