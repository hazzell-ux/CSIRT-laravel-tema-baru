<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $u = $request->user();
        if (!$u || !$u->is_admin) return redirect()->route('admin.login');
        return $next($request);
    }
}
