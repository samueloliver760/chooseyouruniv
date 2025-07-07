<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocalizationController extends Controller
{
    public function langaugeSwitch(Request $request) {
        $language = $request->input('language', config('app.locale'));
        session(['language' => $language]);

        $previous = url()->previous();
        $parsedUrl = parse_url($previous);
        $query = isset($parsedUrl['query']) ? $parsedUrl['query'] : '';
        parse_str($query, $queryParams);
        $queryParams['lang'] = $language;

        $newUrl = $parsedUrl['path'] . '?' . http_build_query($queryParams);

        return redirect($newUrl)->with('language_switched', $language);
    }
}
