<?php

namespace App\Http\Middleware;

use App\Models\AdminAudit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogAdminAudit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (!$request->user() || !in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            return $response;
        }

        $route = $request->route();
        $action = strtoupper($request->method()) . ' ' . $route->uri();

        $paramName = $route->parameterNames()[0] ?? null;
        $modelId = null;
        if ($paramName) {
            $paramValue = $route->parameter($paramName);
            $modelId = $paramValue instanceof \Illuminate\Database\Eloquent\Model
                ? $paramValue->getKey()
                : $paramValue;
        }

        AdminAudit::create([
            'user_id' => $request->user()->id,
            'action' => $action,
            'model_type' => $route->getActionMethod() ?? 'unknown',
            'model_id' => $modelId,
            'old_values' => null,
            'new_values' => json_encode($request->except(['_token', '_method', 'password', 'password_confirmation'])),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return $response;
    }
}
