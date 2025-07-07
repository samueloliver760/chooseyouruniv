<?php 
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LocalizationMiddleware {
    public function handle(Request $request, Closure $next) : Response{
        $language = $request->get('lang') ?? session('language',config('app.locale'));

        app()->setLocale($language);
        session(['language' => $language]);

        if (!$request->has('lang') && $request->method() === 'GET') {
            return redirect()->to($request->fullUrlWithQuery(['lang' => $language]));
        }
        return $next($request);

    }
}