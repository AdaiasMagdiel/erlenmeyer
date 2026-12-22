<?php

namespace AdaiasMagdiel\Erlenmeyer;

use Closure;
use stdClass;

/**
 * Protection against cross-site request forgery, for applications that
 * identify visitors by cookie.
 */
class Csrf
{
    /** Name of the form field, and of the session key. */
    public const FIELD = '_csrf';

    /** Header accepted from JavaScript instead of the field. */
    public const HEADER = 'X-CSRF-Token';

    /** The token of this session, created on first use. */
    public static function token(): string
    {
        if (!Session::has(self::FIELD)) {
            self::regenerate();
        }

        return Session::get(self::FIELD);
    }

    /** Replaces the token. Call it when the visitor signs in or out. */
    public static function regenerate(): void
    {
        Session::set(self::FIELD, bin2hex(random_bytes(32)));
    }

    /** A hidden input to place inside every form. */
    public static function field(): string
    {
        return '<input type="hidden" name="' . self::FIELD . '" value="' . self::token() . '">';
    }

    /**
     * Rejects requests that change data without the token.
     *
     * @param string[] $except Paths that are not checked, such as webhooks.
     *     A trailing "*" matches everything that starts with the rest.
     * @param callable|null $onFailure Replaces the default 403 answer: ($req, $res).
     */
    public static function middleware(array $except = [], ?callable $onFailure = null): Closure
    {
        return function (Request $req, Response $res, callable $next, stdClass $params) use ($except, $onFailure): void {
            if (in_array($req->getMethod(), ['GET', 'HEAD', 'OPTIONS'], true) || self::isExcept($req->getUri(), $except)) {
                $next($req, $res, $params);
                return;
            }

            $sent = $req->getFormDataParam(self::FIELD) ?? $req->getHeader(self::HEADER);

            if (is_string($sent) && hash_equals(self::token(), $sent)) {
                $next($req, $res, $params);
                return;
            }

            $onFailure
                ? $onFailure($req, $res)
                : $res->setStatusCode(403)->withText('Invalid CSRF token');
        };
    }

    private static function isExcept(string $path, array $except): bool
    {
        foreach ($except as $pattern) {
            $matches = str_ends_with($pattern, '*')
                ? str_starts_with($path, substr($pattern, 0, -1))
                : $path === $pattern;

            if ($matches) {
                return true;
            }
        }

        return false;
    }
}
