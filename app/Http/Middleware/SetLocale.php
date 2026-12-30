<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->segment(2); // or $request->route('locale')

        if ($locale) {
            App::setLocale($locale);
            URL::defaults(['locale' => $locale]);
        }

        // Add this line so controllers receive $id instead of "kh":
        $request->route()->forgetParameter('locale');

        return $next($request);
    }
}
