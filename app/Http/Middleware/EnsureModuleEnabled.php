<?php

namespace App\Http\Middleware;

use App\Support\ModuleManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModuleEnabled
{
    public function handle(Request $request, Closure $next, string $module): Response
    {
        if (!ModuleManager::enabled($module)) {
            abort(404);
        }

        if ($request->is('admin/*') && !$request->routeIs('admin.acf.link-search') && $request->user() && !$request->user()->canAccessModule($module)) {
            abort(403, 'You do not have permission to access this module.');
        }

        return $next($request);
    }
}
