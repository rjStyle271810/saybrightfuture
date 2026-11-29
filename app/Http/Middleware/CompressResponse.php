<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CompressResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (app()->runningUnitTests() || headers_sent() || !function_exists('gzencode')) {
            return $response;
        }

        $acceptEncoding = (string) $request->header('Accept-Encoding', '');
        if (!str_contains(strtolower($acceptEncoding), 'gzip')) {
            return $response;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');
        if (!str_contains($contentType, 'text/html') && !str_contains($contentType, 'application/json') && !str_contains($contentType, 'application/xml')) {
            return $response;
        }

        $content = $response->getContent();
        if (!is_string($content) || strlen($content) < 512 || $response->headers->has('Content-Encoding')) {
            return $response;
        }

        $compressed = gzencode($content, 6);
        if ($compressed === false) {
            return $response;
        }

        $response->setContent($compressed);
        $response->headers->set('Content-Encoding', 'gzip');
        $response->headers->set('Vary', 'Accept-Encoding');
        $response->headers->set('Content-Length', (string) strlen($compressed));

        return $response;
    }
}
