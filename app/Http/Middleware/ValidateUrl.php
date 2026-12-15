<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ValidateUrl
{
    public function handle(Request $request, Closure $next)
    {
        $url = trim((string) $request->input('img_url', ''));
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        if ($url === '' || filter_var($url, FILTER_VALIDATE_URL) === false || !in_array($scheme, ['http', 'https'], true)) {
            return redirect('/')
                ->withInput()
                ->with('error', 'La URL de la imagen no es válida.');
        }

        return $next($request);
    }
}
