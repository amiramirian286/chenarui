<?php

namespace App\Http\Middleware;

use App\Models\Contact;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class checkAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::user()->has_access==0){
            $phoneContact = Contact::where('type', 'phone')->first()->name;
            if(!$phoneContact){$phoneContact = '09215340912';}
            Auth::logout();
            return redirect()->route('login')->with('error', 'دسترسی شما مسدود شده است لطفا با پشتیبانی به شماره '.
            $phoneContact.'تماس بگیرید.' ?? '0912 344 4547 تماس بگیرید'
            );;
        }

        return $next($request);
    }
}
