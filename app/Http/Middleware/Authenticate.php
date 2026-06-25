<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // Si c'est une requête API (attend JSON), ne pas rediriger
        if ($request->expectsJson()) {
            return null;
        }
        
        // Pour les routes web, rediriger vers login
        return $request->is('api/*') ? null : route('login');
    }
}