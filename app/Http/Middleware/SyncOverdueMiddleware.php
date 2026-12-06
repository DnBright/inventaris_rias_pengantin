<?php

namespace App\Http\Middleware;

use App\Services\OverdueSyncService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SyncOverdueMiddleware
{
    public function __construct(private readonly OverdueSyncService $overdueSyncService) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $this->overdueSyncService->syncOverdueItems(Auth::id());

            if (! $request->expectsJson()) {
                $overdueReminders = $this->overdueSyncService->getOverdueReminders();
                View::share('navOverdueReminders', $overdueReminders);
                View::share('navOverdueCount', $overdueReminders->count());
            }
        }

        return $next($request);
    }
}
