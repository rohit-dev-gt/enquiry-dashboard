<?php

namespace App\Http\Middleware;

use App\Models\AllowedDomain;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateDomain
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get the origin from request headers
        $origin = $request->header('Origin') ?? $request->header('Referer');

        // Handle null origin (file:// protocol or missing origin)
        if (!$origin || $origin === 'null') {
            // Check if 'null' is in allowed domains (for local file testing)
            if (AllowedDomain::isAllowed('null')) {
                return $next($request);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Origin header is missing or invalid'
            ], 403);
        }

        // Parse the domain from the origin/referer
        $parsedUrl = parse_url($origin);
        $domain = $parsedUrl['host'] ?? null;

        // Add port if present (for localhost:3000, etc.)
        if (isset($parsedUrl['port'])) {
            $domain .= ':' . $parsedUrl['port'];
        }

        if (!$domain) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid origin'
            ], 403);
        }

        // Check if domain is allowed
        if (!AllowedDomain::isAllowed($domain)) {
            return response()->json([
                'success' => false,
                'message' => 'Domain not authorized to use this API',
                'domain'  => $domain,
        'allowed_domains' => AllowedDomain::allowedList(),
            ], 403);
        }

        return $next($request);
    }
}
