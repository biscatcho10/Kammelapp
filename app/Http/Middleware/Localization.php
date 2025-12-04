<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Localization
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        
        $default_lang = "en";
        
        \Config::set('lang',$default_lang);

        $seesion_lang = session("lang",null);
        
        $header_lang = $request->header("lang",null);

        $request_lang = $request->lang;

        if($seesion_lang !=null){
            
            \Config::set("lang",$seesion_lang);

        }
        if($header_lang !=null){
            
            \Config::set("lang",$header_lang);

        }
        if($request_lang !=null){
            
            \Config::set("lang",$request_lang);
            session()->put("lang",$request_lang);


        }


        
        return $next($request);
    }
}
