<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MenuPermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $menuKey, ?string $action = null): Response
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        $effectiveAction = $action ?: $this->deriveAction($request);

        if (!$user->hasMenuPermission($menuKey, $effectiveAction)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akses ditolak: Anda tidak memiliki izin untuk "' . $menuKey . '" (' . $effectiveAction . ')'
                ], 403);
            }

            abort(403);
        }

        return $next($request);
    }

    private function deriveAction(Request $request): string
    {
        $routeName = $request->route()?->getName() ?? '';
        $method = strtoupper($request->method());

        // Explicit route name checks for common patterns
        if (str_ends_with($routeName, '.create')) {
            return 'create';
        }
        if (str_ends_with($routeName, '.edit')) {
            return 'edit';
        }
        if (str_ends_with($routeName, '.destroy')) {
            return 'delete';
        }
        if (str_contains($routeName, '.store')) {
            return 'create';
        }

        // Custom transactional actions considered as edits
        $editKeywords = ['.start', '.complete', '.cancel', '.return', '.approve', '.reject', '.mark-as-read', '.bulk-approve', '.bulk-reject'];
        foreach ($editKeywords as $kw) {
            if (str_contains($routeName, $kw)) {
                return 'edit';
            }
        }

        // Fallback by HTTP method
        return match ($method) {
            'GET' => 'view',
            'POST' => 'create',
            'PUT', 'PATCH' => 'edit',
            'DELETE' => 'delete',
            default => 'view',
        };
    }
}