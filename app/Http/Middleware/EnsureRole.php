<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware de verificação de papel (role) RBAC.
 *
 * Uso nas rotas:
 *   ->middleware('role:Admin')
 *   ->middleware('role:Admin,Administrador')
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'Acesso não autorizado. Faça login para continuar.');
        }

        // Se o usuário for Admin ou Administrador, autoriza automaticamente
        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return $next($request);
        }

        $map = [
            'Administrador' => 'Admin',
            'Usuário Padrão' => 'User',
        ];

        $userRole = $map[$user->role] ?? $user->role;

        if (! in_array($userRole, $roles) && ! in_array($user->role, $roles)) {
            if ($request->expectsJson() || $request->header('HX-Request')) {
                return response()->json([
                    'message' => 'Acesso não autorizado para este perfil.',
                ], 403);
            }

            abort(403, 'Acesso não autorizado. Seu perfil não tem permissão para esta ação.');
        }

        return $next($request);
    }
}
