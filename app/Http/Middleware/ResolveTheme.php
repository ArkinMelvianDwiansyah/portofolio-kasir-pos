<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\ThemeManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTheme
{
    public function handle(Request $request, Closure $next): Response
    {
        $theme = ThemeManager::resolve($request);
        ThemeManager::apply($theme);

        return $next($request);
    }
}
