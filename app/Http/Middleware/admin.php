<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if($request->user()->role !== 'admin') {
            if($request->user()->role == 'teacher') {
                return redirect()->route('teacher.index');
            }
            if($request->user()->role == 'student') {
                return redirect()->route('student.index');
            }
        }
        return $next($request);
    }
}
