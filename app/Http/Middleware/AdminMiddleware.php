<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // User ဝင်ထားပြီး role က admin ဟုတ်မဟုတ် စစ်ဆေးခြင်း
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request); // Admin မှန်လျှင် ဆက်သွားခွင့်ပေးမည်
        }

        // Admin မဟုတ်ပါက Menu သို့ ပြန်ပို့ပြီး Error Message ပြမည်
        return redirect('/menu')->with('error', 'ဤနေရာသို့ ဝင်ရောက်ခွင့် မရှိပါ။');
    }
}
