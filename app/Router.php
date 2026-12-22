<?php

namespace AdaiasMagdiel\Erlenmeyer;

use InvalidArgumentException;
use stdClass;

class Router
{
    private array $routes = [];
    private array $staticRoutes = [];
    private array $redirects = [];

    public function add(string $method, string $route, callable $action, array $middlewares = []): void
    {
        $method = strtoupper(trim($method));
        if (!in_array($method, ['GET', 'POST', 'PUT', 'DELETE', 'PATCH', 'OPTIONS', 'HEAD'], true)) {
            throw new InvalidArgumentException("Invalid HTTP method: $method");
        }

        preg_match_all('/\[([a-zA-Z0-9\.\-_]+)\]/', $route, $matches);
        $paramNames = $matches[1] ?? [];

        $normalizedRoute = $this->normalizePath($route);

        if (empty($paramNames)) {
            $this->staticRoutes[$method][$normalizedRoute] = [
                'handler' => $action,
                'middlewares' => $middlewares,
            ];
        } else {
            $formattedRoute = $this->parseRoute($normalizedRoute);
            $parts = explode('/', ltrim($normalizedRoute, '/'));
            $prefix = str_contains($parts[0], '[') ? '' : $parts[0];
            $this->routes[$method][$prefix][$formattedRoute] = [
                'handler' => $action,
                'middlewares' => $middlewares,
                'paramNames' => $paramNames
            ];
        }
    }

    public function redirect(string $from, string $to, bool $permanent = false): void
    {
        $from = $this->normalizePath($from);

        $this->redirects[$from] = [
            'to' => $to,
            'permanent' => $permanent
        ];
    }

    /**
     * Tries to match a method and URI to a registered route or redirect.
     *
     * @return array|null Returns array with ['type' => 'route'|'redirect', ...] or null if not found.
     */
    public function match(string $method, string $uri): ?array
    {
        $normalizedUri = $this->normalizePath($uri);

        // A null byte has no legitimate use in a path.
        if (str_contains($normalizedUri, "\0")) {
            return null;
        }

        // Check Redirects — O(1) direct lookup
        if (isset($this->redirects[$normalizedUri])) {
            $redirect = $this->redirects[$normalizedUri];
            return [
                'type' => 'redirect',
                'to' => $redirect['to'],
                'status' => $redirect['permanent'] ? 301 : 302
            ];
        }

        // A GET route also answers HEAD, unless HEAD has a route of its own.
        return $this->matchRoute($method, $normalizedUri)
            ?? ($method === 'HEAD' ? $this->matchRoute('GET', $normalizedUri) : null);
    }

    /**
     * Methods that have a route for this path, to tell 405 apart from 404.
     *
     * @return string[]
     */
    public function allowedMethods(string $uri): array
    {
        return array_values(array_filter(
            ['GET', 'HEAD', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
            fn(string $method) => $this->match($method, $uri) !== null
        ));
    }

    private function matchRoute(string $method, string $normalizedUri): ?array
    {
        // Check Static Routes — O(1) direct lookup
        if (isset($this->staticRoutes[$method][$normalizedUri])) {
            $data = $this->staticRoutes[$method][$normalizedUri];
            return [
                'type' => 'route',
                'handler' => $data['handler'],
                'middlewares' => $data['middlewares'],
                'params' => new stdClass()
            ];
        }

        if (!isset($this->routes[$method])) {
            return null;
        }

        // Check Dynamic Routes — scan only matching prefix group + fallback
        $uriPrefix = explode('/', ltrim($normalizedUri, '/'))[0];
        $candidates = $this->routes[$method][$uriPrefix] ?? [];
        if ($uriPrefix !== '') {
            $candidates += $this->routes[$method][''] ?? [];
        }

        foreach ($candidates as $routePattern => $routeData) {
            $params = [];
            if (preg_match($routePattern, $normalizedUri, $params)) {
                array_shift($params); // Remove full match

                $paramObj = new stdClass();
                foreach ($routeData['paramNames'] as $i => $name) {
                    $paramObj->$name = $params[$i] ?? null;
                }

                return [
                    'type' => 'route',
                    'handler' => $routeData['handler'],
                    'middlewares' => $routeData['middlewares'],
                    'params' => $paramObj
                ];
            }
        }

        return null;
    }

    /**
     * Decodes each path segment, so routes are compared as they were written.
     * An encoded slash stays encoded: it must never create a new segment.
     */
    private function normalizePath(string $path): string
    {
        $segments = array_map(
            fn(string $segment) => str_replace('/', '%2F', rawurldecode($segment)),
            explode('/', $path)
        );
        $path = implode('/', $segments);

        return strlen($path) > 1 ? rtrim($path, '/') : $path;
    }

    private function parseRoute(string $route): string
    {
        // Odd positions hold the [param] placeholders, even ones the literal text.
        $parts = preg_split('/(\[[a-zA-Z0-9\.\-_]+\])/', $route, -1, PREG_SPLIT_DELIM_CAPTURE);
        $pattern = '';
        foreach ($parts as $i => $part) {
            $pattern .= $i % 2 ? '([^\/]+)' : preg_quote($part, '#');
        }

        return "#^{$pattern}$#D";
    }
}
