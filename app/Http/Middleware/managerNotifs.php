<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use App\Models\Request as ModelsRequest;
use Symfony\Component\HttpFoundation\Response;

class managerNotifs
{
    public function handle(Request $request, Closure $next): Response
    {
        $pendingRequestsCount = 0;

        if (Auth::check() && Auth::user()->hasRole('manager') && Auth::user()->organSelected) {
            $pendingRequestsCount = ModelsRequest::pendingOperatorJoin(
                Auth::user()->organSelected->id
            )->count();
        }

        View::share('pendingRequestsCount', $pendingRequestsCount);

        return $next($request);
    }
}