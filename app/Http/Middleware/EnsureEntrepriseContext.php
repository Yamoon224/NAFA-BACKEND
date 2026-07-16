<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpFoundation\Response;

class EnsureEntrepriseContext
{
    /**
     * Routes accessibles à un utilisateur portail (Client/Fournisseur) en
     * dehors de /portail/* : uniquement la gestion de sa propre session.
     */
    private const ROUTES_AUTH_LIBRES = ['api/v1/auth/logout', 'api/v1/auth/me', 'api/v1/auth/preferences-notifications'];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null) {
            app(PermissionRegistrar::class)->setPermissionsTeamId($user->entreprise_id);

            if ($user->estUtilisateurPortail()
                && ! $request->is('api/v1/portail/*')
                && ! in_array($request->path(), self::ROUTES_AUTH_LIBRES, true)) {
                abort(403, "Ce compte n'a accès qu'au portail.");
            }
        }

        return $next($request);
    }
}
