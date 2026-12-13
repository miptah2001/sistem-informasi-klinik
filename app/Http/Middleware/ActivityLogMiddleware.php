<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;

class ActivityLogMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Log hanya untuk method POST/PUT/DELETE (write operations) & user sudah login
        if (auth()->check() && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            // Skip auth routes (login/logout) karena akan double
            if ($request->routeIs('logout')) {
                ActivityLog::record('logout', null, null, 'User logout');
            } else {
                $action = match ($request->method()) {
                    'POST' => 'create',
                    'PUT', 'PATCH' => 'update',
                    'DELETE' => 'delete',
                    default => 'other',
                };

                // Deteksi model dari route name (contoh: admin.patients.store → Patient)
                $routeName = $request->route()->getName() ?? '';
                $model = null;
                if (preg_match('/admin\.([a-z_]+)\./', $routeName, $matches)) {
                    $modelName = str($matches[1])->singular()->studly();
                    $model = 'App\\Models\\' . $modelName;
                    if (!class_exists($model)) $model = null;
                }

                ActivityLog::record(
                    $action,
                    $model,
                    null,
                    "User " . auth()->user()->name . " melakukan {$action} di {$routeName}"
                );
            }
        }

        return $response;
    }
}