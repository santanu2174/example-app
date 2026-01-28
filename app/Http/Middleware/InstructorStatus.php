<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InstructorStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->role === 'instructor' && \Illuminate\Support\Facades\Auth::user()->status == '0') {
            if ($request->routeIs('instructor.dashboard') || $request->routeIs('instructor.logout') || $request->routeIs('instructor.profile') || $request->routeIs('instructor.profile.store') || $request->routeIs('instructor.setting') || $request->routeIs('instructor.password.setting')) {
                return $next($request);
            }
            return redirect()->route('instructor.dashboard');
        }
        return $next($request);
    }
}
