<?php

namespace AdaiasMagdiel\Erlenmeyer;

use AdaiasMagdiel\Erlenmeyer\Exception\Handler as ExceptionHandler;
use Closure;
use ErrorException;
use stdClass;
use Throwable;

/**
 * Main application class acting as the coordinator.
 *
 * It delegates routing logic to the Router class and exception handling
 * to the ExceptionHandler class, maintaining a clean separation of concerns.
 */
class App
{
	private Router $router;
	private ExceptionHandler $exceptionHandler;

	/** @var bool Whether error pages include the error message. */
	private bool $debug = false;

	/** @var array List of global middlewares applied to all routes. */
	private array $globalMiddlewares = [];

	/** @var array Stack of active route prefix segments. */
	private array $prefixStack = [];

	/** @var array Stack of middleware arrays per active group. */
	private array $middlewareStack = [];

	/** @var Closure Default 404 handler. */
	private Closure $notFoundHandler;

	/** @var Closure Handler for a path that exists only for other methods. */
	private Closure $methodNotAllowedHandler;

	/** @var Closure|null Custom fallback handler. */
	private ?Closure $fallbackHandler = null;

	public function __construct()
	{
		$this->router = new Router();
		$this->exceptionHandler = new ExceptionHandler();

		// Default 404 Handler
		$this->set404Handler(function (Request $req, Response $res) {
			$res->setStatusCode(404)
				->withHtml("<h1>404 Not Found</h1><p>Requested URI: " . htmlspecialchars($req->getUri()) . "</p>")
				->send();
		});

		$this->set405Handler(function (Request $req, Response $res) {
			$res->setStatusCode(405)->withHtml('<h1>405 Method Not Allowed</h1>')->send();
		});

		// Default Exception Handler (Safe against XSS)
		$this->setExceptionHandler(Throwable::class, function (Request $req, Response $res, Throwable $e) {
			error_log((string) $e);

			// Part of a response already reached the client: nothing left to replace.
			if ($res->isSent() || headers_sent()) return;

			$detail = $this->debug
				? '<p>Error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>'
				: '';
			$res->setStatusCode(500)
				->withHtml("<h1>500 Internal Server Error</h1>{$detail}")
				->send();
		});
	}

	// -------------------------------------------------------------------------
	// Configuration & Registration Methods
	// -------------------------------------------------------------------------

	/**
	 * Shows error messages on the default error pages. For local development only.
	 */
	public function setDebug(bool $debug = true): void
	{
		$this->debug = $debug;
	}

	public function setTrustedProxies(array $ips): void
	{
		Request::setTrustedProxies($ips);
	}

	public function setExceptionHandler(string $throwableClass, callable $handler): void
	{
		$this->exceptionHandler->register($throwableClass, $handler);
	}

	public function set404Handler(callable $action): void
	{
		$this->notFoundHandler = Closure::fromCallable($action);
	}

	/**
	 * Called when the path has routes, but none for the request method.
	 * The Allow header is already set.
	 */
	public function set405Handler(callable $action): void
	{
		$this->methodNotAllowedHandler = Closure::fromCallable($action);
	}

	public function setFallbackHandler(callable $action): void
	{
		$this->fallbackHandler = Closure::fromCallable($action);
	}

	public function addMiddleware(callable $middleware): void
	{
		$this->globalMiddlewares[] = $middleware;
	}

	// -------------------------------------------------------------------------
	// Routing Proxy Methods
	// -------------------------------------------------------------------------

	public function group(string $prefix, callable $callback, array $middlewares = []): void
	{
		$this->prefixStack[] = rtrim($prefix, '/');
		$this->middlewareStack[] = $middlewares;
		try {
			$callback();
		} finally {
			array_pop($this->prefixStack);
			array_pop($this->middlewareStack);
		}
	}

	private function buildRoute(string $route): string
	{
		$prefix = implode('', $this->prefixStack);
		if ($prefix === '') return $route;
		if ($route === '/') return $prefix;
		return $prefix . $route;
	}

	private function buildMiddlewares(array $routeMiddlewares): array
	{
		$all = [];
		foreach ($this->middlewareStack as $groupMiddlewares) {
			$all = array_merge($all, $groupMiddlewares);
		}
		return array_merge($all, $routeMiddlewares);
	}

	public function route(string $method, string $route, callable $action, array $middlewares = []): void
	{
		$this->router->add($method, $this->buildRoute($route), $action, $this->buildMiddlewares($middlewares));
	}

	public function get(string $route, callable $action, array $middlewares = []): void
	{
		$this->router->add('GET', $this->buildRoute($route), $action, $this->buildMiddlewares($middlewares));
	}

	public function post(string $route, callable $action, array $middlewares = []): void
	{
		$this->router->add('POST', $this->buildRoute($route), $action, $this->buildMiddlewares($middlewares));
	}

	public function put(string $route, callable $action, array $middlewares = []): void
	{
		$this->router->add('PUT', $this->buildRoute($route), $action, $this->buildMiddlewares($middlewares));
	}

	public function delete(string $route, callable $action, array $middlewares = []): void
	{
		$this->router->add('DELETE', $this->buildRoute($route), $action, $this->buildMiddlewares($middlewares));
	}

	public function patch(string $route, callable $action, array $middlewares = []): void
	{
		$this->router->add('PATCH', $this->buildRoute($route), $action, $this->buildMiddlewares($middlewares));
	}

	public function options(string $route, callable $action, array $middlewares = []): void
	{
		$this->router->add('OPTIONS', $this->buildRoute($route), $action, $this->buildMiddlewares($middlewares));
	}

	public function head(string $route, callable $action, array $middlewares = []): void
	{
		$this->router->add('HEAD', $this->buildRoute($route), $action, $this->buildMiddlewares($middlewares));
	}

	public function any(string $route, callable $action, array $middlewares = []): void
	{
		$built = $this->buildRoute($route);
		$builtMiddlewares = $this->buildMiddlewares($middlewares);
		foreach (['GET', 'POST', 'PUT', 'DELETE', 'PATCH', 'OPTIONS', 'HEAD'] as $method) {
			$this->router->add($method, $built, $action, $builtMiddlewares);
		}
	}

	public function match(array $methods, string $route, callable $action, array $middlewares = []): void
	{
		$built = $this->buildRoute($route);
		$builtMiddlewares = $this->buildMiddlewares($middlewares);
		foreach ($methods as $method) {
			$this->router->add(strtoupper($method), $built, $action, $builtMiddlewares);
		}
	}

	public function redirect(string $from, string $to, bool $permanent = false): void
	{
		$this->router->redirect($this->buildRoute($from), $to, $permanent);
	}

	// -------------------------------------------------------------------------
	// Execution Core
	// -------------------------------------------------------------------------

	public function run(): void
	{
		set_error_handler([self::class, 'handleError']);

		register_shutdown_function(function () {
			$error = error_get_last();
			if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
				if (ob_get_length()) ob_clean();

				if (!headers_sent()) http_response_code(500);

				$isJson = (isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json'))
					|| (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');

				if ($isJson) {
					if (!headers_sent()) header('Content-Type: application/json; charset=UTF-8');
					$message = $this->debug ? $error['message'] : 'Fatal Error';
					echo json_encode(['error' => true, 'message' => $message], JSON_INVALID_UTF8_SUBSTITUTE);
				} else {
					$detail = $this->debug
						? '<p>' . htmlspecialchars($error['message'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>'
						: '';
					echo "<h1>Fatal Error</h1>{$detail}";
				}
			}
		});

		try {
			$request = new Request();
			$response = new Response();
			$res = $this->handle($request, $response);
			if ($res && !$res->isSent()) {
				if (headers_sent()) {
					// The handler streamed output itself; status and headers can no
					// longer change, so only the body is left to deliver.
					echo $res->getBody();
				} else {
					$res->send();
				}
			}
		} catch (Throwable $e) {
			$this->handleException($e, new Request(), new Response());
		} finally {
			restore_error_handler();
		}
	}

	/**
	 * The error handler active during run(), and during ErlenClient requests.
	 *
	 * @internal
	 */
	public static function handleError(int $severity, string $message, string $file, int $line): bool
	{
		// Returning false hands the error back to PHP. This covers errors
		// silenced with @ or excluded by error_reporting, and deprecations,
		// which are notices about future versions and not failures.
		if (!(error_reporting() & $severity) || ($severity & (E_DEPRECATED | E_USER_DEPRECATED))) {
			return false;
		}

		throw new ErrorException($message, 500, $severity, $file, $line);
	}

	public function handle(Request $req, Response $res): Response
	{
		try {
			$match = $this->router->match($req->getMethod(), $req->getUri());

			if ($match) {
				if ($match['type'] === 'redirect') {
					return $res->redirect($match['to'], $match['status']);
				}

				if ($match['type'] === 'route') {
					$allMiddlewares = array_merge($this->globalMiddlewares, $match['middlewares']);
					$handler = $this->applyMiddlewares($match['handler'], $allMiddlewares);

					$handler($req, $res, $match['params']);
					return $res;
				}
			}

			// No route found
			$this->handleFallbackOrNotFound($req, $res);
			return $res;
		} catch (Throwable $e) {
			$this->handleException($e, $req, $res);
			return $res;
		}
	}

	private function handleException(Throwable $e, Request $req, Response $res): void
	{
		$handler = $this->exceptionHandler->getHandler($e);

		try {
			if ($handler) {
				$handler($req, $res, $e);
				if (!$res->isSent() && !headers_sent()) $res->send();
				return;
			}
		} catch (Throwable $failure) {
			// The error handler itself failed: keep both errors in the log.
			error_log((string) $failure);
		}

		// Ultimate fallback: no handler, or the handler could not answer.
		error_log((string) $e);
		if (!headers_sent()) http_response_code(500);
		echo "Unexpected error.";
	}

	private function handleFallbackOrNotFound(Request $req, Response $res): void
	{
		if ($this->fallbackHandler) {
			($this->fallbackHandler)($req, $res, new stdClass());
		} else {
			$allowed = $this->router->allowedMethods($req->getUri());
			if ($allowed) {
				$res->setStatusCode(405)->setHeader('Allow', implode(', ', $allowed));
			}

			// Global middleware still runs, so CORS preflights keep being answered.
			$handler = $this->applyMiddlewares(
				$allowed ? $this->methodNotAllowedHandler : $this->notFoundHandler,
				$this->globalMiddlewares
			);
			$handler($req, $res, new stdClass());
		}
	}

	private function applyMiddlewares(callable $handler, array $middlewares): callable
	{
		$next = $handler;
		$middlewares = array_reverse($middlewares);

		foreach ($middlewares as $middleware) {
			$next = function (Request $req, Response $res, $params) use ($middleware, $next): void {
				$middleware($req, $res, function (Request $req, Response $res, $params) use ($next) {
					$next($req, $res, $params);
				}, $params);
			};
		}

		return $next;
	}
}
