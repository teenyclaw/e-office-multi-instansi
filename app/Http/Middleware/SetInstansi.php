<?php

namespace App\Http\Middleware;

use App\Support\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpFoundation\Response;

class SetInstansi
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $tenant = app(Tenant::class);
            $registrar = app(PermissionRegistrar::class);

            if ($user->isSuperAdmin()) {
                // Super Admin permissions live under the global (null) team.
                $registrar->setPermissionsTeamId(null);

                $selected = session('active_instansi_id');
                if ($selected) {
                    $tenant->setId((int) $selected);
                } else {
                    $tenant->enableBypass();
                }
            } else {
                $registrar->setPermissionsTeamId($user->instansi_id);
                $tenant->setId($user->instansi_id);
            }
        }

        return $next($request);
    }
}
