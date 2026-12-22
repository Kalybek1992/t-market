<?php

namespace App\Http\Controllers;

use App\Project\Services\Translator;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        if (!in_array($locale, Translator::SUPPORTED, true)) {
            abort(404);
        }

        Translator::setLocale($locale);

        $redirect = $request->query('redirect');
        if (!is_string($redirect) || $redirect === '' || str_starts_with($redirect, '//') || !str_starts_with($redirect, url('/'))) {
            $redirect = url()->previous();
        }
        if (!$redirect || !str_starts_with($redirect, url('/'))) {
            $redirect = url('/');
        }

        return redirect()->to($redirect)->withCookie(cookie('tm_locale', $locale, 60 * 24 * 365));
    }
}
