<?php

namespace App\Http\Livewire\Auth;

use App\Models\User;
use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Login extends Component
{

    public $type = "Login";

    public $login_email, $login_password, $remember_me;



    public function render()
    {

        return view('livewire.auth.login')->layout("layouts.Auth");
    }


    public function LoginValidationFun()
    {

        $rules = ["login_email" => [
            "required", function (string $attribute, mixed $value, Closure $fail) {

                if ($this->login_email != null) {

                    if (
                        User::where("phone",$this->login_email)->first()==null) {
                        $fail("هذا الحساب غير مسجل بالفعل");
                    }
                }
            }
        ], "login_password" => [
            'required', function (string $attribute, mixed $value, Closure $fail) {

                if ($this->login_email != null && $this->login_password != null) {

                    
                    if (
                        !Auth::attempt(array('phone' => $this->login_email, 'password' => $this->login_password,"active"=>1), $this->remember_me)) {
                        $fail("يرجي مراجعة الحساب وكلمة السر");
                    }
                }
            }
        ]];

        $messages = [
            "login_email.required" => "يرجي ادخال البريد او اسم المستخدم",
            "login_password.required" => "يرجي ادخال كلمة السر",

        ];

        $this->validate($rules,$messages);


        //$validation = Validator::make(["email.required"],["email"=>"ffff"])->validate();


    }



    public function Login()
    {


        
        $this->LoginValidationFun();

        Auth::attempt(array('phone' => $this->login_email, 'password' => $this->login_password,"active"=>1), $this->remember_me);

        if(Auth::user()->type=="Regulator"){

            return redirect()->route("regulator_matches.index");

        }

        return redirect()->route("matches.index");
        



        //    $this->validate($this->rules,[],[]);

    }
}
