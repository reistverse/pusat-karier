<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureModuleAccess
{
    public function handle(Request $request, Closure $next)
    {
        $module = config('modules.'.$request->route('module'));
        abort_unless($module, 404);
        abort_unless($request->user()->role === 'admin' || $module['editor'], 403);
        return $next($request);
    }
}
