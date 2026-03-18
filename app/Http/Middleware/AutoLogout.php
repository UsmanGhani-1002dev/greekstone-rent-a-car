<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// class AutoLogout
// {
//     public function handle(Request $request, Closure $next): Response
//     {
//         if (Auth::check()) {
//             /** @var \App\Models\User $user */
//             $user = Auth::user();
  
//             if ($user->logged) {
//                 $loggedAt = Carbon::parse($user->logged);
//                 $logoutTime = $loggedAt->addMinutes(5);

//                 if (Carbon::now()->greaterThan($logoutTime)) {
//                     Auth::logout();
//                     session()->flush();
//                     return redirect('/login')->with('message', 'You were logged out due to inactivity.');
//                 }
//             }


//             $user->logged = now();
//             $user->save();
//         }

//         return $next($request);
//     }
// }
