<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectLegacySiteSettings
{
    /**
     * A antiga URL do recurso Tyro `dashboard/resources/site_settings`
     * agora aponta para a página única de configurações do app
     * (admin.site-settings.index). A rota curinga do Tyro é registrada
     * antes das rotas do app, por isso o desvio é feito aqui.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $path = rtrim((string) $request->getPathInfo(), '/');

        if (
            $request->isMethod('GET')
            && str_ends_with($path, '/dashboard/resources/site_settings')
        ) {
            return redirect()->route('admin.site-settings.index');
        }

        return $next($request);
    }
}
