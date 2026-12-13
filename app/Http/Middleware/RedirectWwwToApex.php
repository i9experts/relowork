<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Send www.<domain> to <domain> so the "www" label is never mistaken for an
 * organization's subdomain by the tenant lookup.
 */
class RedirectWwwToApex
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();

        if (str_starts_with($host, 'www.')) {
            $port = $request->getPort();
            $portPart = in_array($port, [80, 443], true) ? '' : ':'.$port;
            $url = $request->getScheme().'://'.substr($host, 4).$portPart.$request->getRequestUri();

            return redirect()->away($url, 301);
        }

        return $next($request);
    }
}
