# 🧪 Erlenmeyer — Changelog

A record of all notable changes to **Erlenmeyer**.

## [7.1.0] – 2026-12-22

### ✨ **Features**

- A path that has routes only for other methods answers `405 Method Not Allowed` with an `Allow` header, instead of 404. Customize it with `set405Handler()`.
- `withCookie()` accepts `sameSite`.
- New `Csrf` class with a middleware against cross-site request forgery.
- `Session::destroy()` erases the session and changes its ID.
- `Request::isSecure()` reads `X-Forwarded-Proto` from trusted proxies.
- `getJson()` accepts structured types such as `application/vnd.api+json`.
- `ErlenClient` keeps cookies between requests and turns warnings into errors, as `App::run()` does.
- Tested on PHP 8.5.

### ⚠️ **Behavior changes**

- The session cookie is now `HttpOnly` and `SameSite=Lax` unless you set stricter values. Call `session_start()` yourself to opt out.
- `setCORS()` no longer sends `Access-Control-Allow-Credentials` with a `*` origin.

### 🐛 **Bug Fixes**

- A session key named `flash` no longer collides with flash messages, which caused a fatal error.
- Header names are matched regardless of case, so `Content-Type` is no longer sent twice.
- Download names with accents or quotes are encoded correctly.
- `withTemplate()` no longer ignores template variables named `level`, `data` or `templatePath`.

### 📚 **Documentation**

- Reorganized into installation, quickstart, a tutorial built on a tested application (`examples/notes`), topics, guides and an API reference, in English and Portuguese.

## [7.0.0] – 2026-12-22

### ⚠️ **BREAKING CHANGES**

- `App` no longer calls `session_start()` in its constructor. The session now starts on the first call to a `Session` method, so requests that never use it get no session cookie and hold no session lock. If your code reads or writes `$_SESSION` directly, switch to the `Session` class or call `session_start()` yourself. Call `Session` before echoing output, since a session cannot start after the headers are sent.
- The default 500 and fatal error pages no longer show the error message. It goes to PHP's error log. Call `$app->setDebug()` to show it during development.
- Route parameters now match any characters except `/`, and arrive URL-decoded. If you relied on a 404 to reject unusual values, validate them in the handler, and escape them before printing. Text outside `[param]` is matched literally, so regular expressions written in a route no longer work.
- `Request::getUri()` returns the path as received; it is no longer passed through `FILTER_SANITIZE_URL`.
- `GET` routes now answer `HEAD` requests.
- With trusted proxies, `Request::getIp()` returns the rightmost address in `X-Forwarded-For` that is not a trusted proxy. List every proxy in the chain.
- `setCORS()` with a list of origins sends back only the caller's origin, instead of all of them joined by commas.
- Cookie values are encoded with `rawurlencode()`.
- `Session::set()` rejects numeric keys, which PHP silently failed to save.

### 🛡️ **Security Improvements**

- A client can no longer forge its IP through `X-Forwarded-For` behind a proxy that appends to the header.
- Exception messages are no longer exposed to clients by default.

### 🐛 **Bug Fixes**

- Placeholders work inside a segment (`/file-[id]`), and accented routes match.
- An error raised after output was sent, or inside an exception handler, no longer causes an uncaught fatal error.
- A template that throws no longer leaves half a page before the error page.
- Cookie values with spaces are read back correctly.
- `getFile()` returns `null` for an index that does not exist, and a request body of `0` is no longer dropped.
- Exception handlers registered for an interface are now used.

### 📚 **Documentation**

- Removed references to `setCookie()`, `clearCookie()` and `setHeaders()`, which do not exist.

## [6.0.4] – 2026-12-22

### 🛡️ **Security Improvements**

- A POST with an array in `_method` (`_method[]=x`) no longer crashes the request. Non-string values are ignored.
- Method override (`_method` and `X-HTTP-Method-Override`) now only accepts `PUT`, `PATCH` and `DELETE`. A POST can no longer present itself as `GET`, `HEAD` or `OPTIONS`, which could bypass checks that skip read-only methods.
- The fatal error page no longer includes the PHP error message, which exposed file paths and stack traces even with `display_errors` off. The details still go to PHP's error log.

## [6.0.3] – 2026-12-18

### 🐛 **Bug Fixes**

- The error handler installed by `App::run()` no longer turns every PHP error into an `ErrorException`. Errors silenced with `@`, errors excluded by `error_reporting()` and deprecations (`E_DEPRECATED`, `E_USER_DEPRECATED`) are left to PHP — so calling a deprecated function such as `curl_close()` on PHP 8.5 no longer results in a 500.

## [6.0.2] – 2026-08-27

### 🧹 **Housekeeping**

- Pinned `config.platform.php` to `8.2.0` in `composer.json` so `composer update` always resolves dev dependencies against the minimum supported PHP version, instead of whatever PHP happens to be installed on the machine running the update. The `6.0.1` lock file had been resolved on PHP 8.4 and pulled in `symfony/*` packages requiring PHP ≥8.4.1, breaking `composer install` on PHP 8.2/8.3 — fixed here.
- Added test coverage to CI (`pest --coverage --min=85`) across the PHP 8.2/8.3/8.4 matrix.

## [6.0.1] – 2026-08-27

### ⚠️ **BREAKING CHANGES**

- **Minimum PHP version raised to 8.2**
  - `composer.json` now requires `php: ^8.2` (was `^8.1`).
  - _Reason:_ `composer.lock` already resolved dev dependencies (`pestphp/pest` → `phpunit` 11.5) that require PHP ≥8.2, so the test suite could never actually run on 8.1. The declared requirement now matches what's installable.

### 🛡️ **Security Improvements**

- Updated `phpunit/phpunit` (and related dev dependencies) to patch [CVE-2026-24765](https://github.com/sebastianbergmann/phpunit/security/advisories/GHSA-vvj3-c3rp-c85p) (unsafe deserialization in PHPT code coverage handling). Dev-only dependency; does not affect production installs.

## [6.0.0] – 2026-08-27

### ⚠️ **BREAKING CHANGES**

- **Logging module removed**
  - `AdaiasMagdiel\Erlenmeyer\Logging\LoggerInterface`, `NullLogger`, `FileLogger` and `ConsoleLogger` have been deleted.
  - `App` no longer accepts a logger in its constructor and no longer logs internally.
  - _Action Required:_ Remove any `LoggerInterface` implementations passed to `App` and handle logging via your own middleware or exception handlers if needed.

### 🚀 **New Features**

- **Trusted proxy support**
  - Added `App::setTrustedProxies(array $ips)` / `Request::setTrustedProxies(array $ips)`.
  - `Request::getIp()` now only honors `X-Forwarded-For` when the immediate peer (`REMOTE_ADDR`) is in the trusted proxy list, preventing IP spoofing via that header by default.

- **Route groups**
  - Added `App::group(string $prefix, callable $callback, array $middlewares = [])` to nest routes under a shared prefix and middleware set.

### 🛡️ **Security Improvements**

- **Multiple `Set-Cookie` headers**
  - `Response::withCookie()` now accumulates cookies instead of overwriting the previous `Set-Cookie` value, so multiple cookies (session + preferences, token rotation, logout clearing several cookies) are sent correctly.
  - Calling `withCookie()` after the response has been sent now throws a `RuntimeException`.

### 🐛 **Fixes**

- Corrected `Request::getIp()` to resolve the originating client IP from the leftmost entry of `X-Forwarded-For` instead of the rightmost, matching the standard proxy chain convention.

### 🧹 **Housekeeping**

- `Router` now indexes static routes and groups dynamic routes by URI prefix for faster lookups instead of a linear scan.
- `index.php` example now runs through the real `App::run()` flow instead of `Testing\ErlenClient`.

## [5.0.0] – 2026-01-20

### ⚠️ **BREAKING CHANGES**

- **Security: Strict Logging Failures**
  - `FileLogger` now throws a `RuntimeException` if the log directory is not writable.
  - Previously, it failed silently using the `@` operator.
  - _Action Required:_ Ensure file permissions are correct in your deployment environment.

- **Security: Output Sanitization**
  - Exception messages in the default error handler are now HTML-escaped (`htmlspecialchars`).
  - _Impact:_ HTML tags in exception messages will now be rendered as text instead of executed/displayed as HTML.

- **Architecture: Core Refactor**
  - The `App` class has been dismantled to follow the Single Responsibility Principle.
  - Routing logic moved to `AdaiasMagdiel\Erlenmeyer\Router`.
  - Exception handling logic moved to `AdaiasMagdiel\Erlenmeyer\Exception\Handler`.
  - `Assets` class has been removed. Static asset serving should be handled by the web server (Nginx/Apache).

### 🚀 **New Features**

- **New Router Component**
  - Introduced `AdaiasMagdiel\Erlenmeyer\Router` to handle route registration and matching independently.

- **New Exception Handler Component**
  - Introduced `AdaiasMagdiel\Erlenmeyer\Exception\Handler` for granular exception management.

- **Session Security**
  - Added `Session::regenerate(bool $deleteOldSession = true)` method.
  - Provides protection against Session Fixation attacks.

### 🛡️ **Security Improvements**

- **XSS Prevention**: Default error pages now sanitize output to prevent Cross-Site Scripting.
- **Session Fixation**: Added mechanisms to easily regenerate session IDs after privilege changes.

### 🔧 **Technical Improvements**

- **Codebase Flattening**: Moved key components (`Router`, `ExceptionHandler`) to the root namespace/directory for better simplicity.
- **Standardized URI Normalization**: Both `Router` and `App` now consistently remove trailing slashes from URIs to ensure reliable route matching.
- **Improved PHPDocs**: All core classes received updated, professional English documentation blocks.
- **Dependency Updates**: Added explicit requirements for `ext-json` and `ext-mbstring` in `composer.json`.

---

## [4.2.6] – 2025-12-20

### 🐛 **Bug Fixes**

- **Fixed: Placeholder Restoration in Query Parameter Values**
  - Fixed bug where internal placeholders (`__Z4k9T2c8N3__` and `__T8B3k0W9r1__`) used for dot/space preservation were not being restored in parameter **values**
  - Previously only parameter **names** had placeholders restored, leaving values with visible placeholder strings
  - Added `restorePlaceholders()` helper method to recursively handle nested arrays
  - Now both parameter names and values have dots (`.`) and spaces properly preserved throughout the parsing process

### 🔧 **Technical Improvements**

- **Enhanced Placeholder Management**
  - New `restorePlaceholders()` private method with recursive array support
  - Proper handling of nested array values in query parameters
  - Consistent restoration of special characters across all parameter data
  - Improved code organization with dedicated restoration logic

### 📚 **Code Quality**

- Better separation of concerns between placeholder restoration and sanitization
- Recursive implementation ensures deep nested structures are handled correctly
- More maintainable code with clear, single-purpose methods

**Impact:** This fix ensures that query parameter values containing dots or spaces are correctly preserved and displayed, completing the dot-preservation feature introduced in v4.2.2.

---

## [4.2.3] – 2025-12-11

### 🚀 **New Features**

- **Output Control in ErlenClient for Testing**
  - Added `$showOutput` property to control output display during testing
  - New constructor parameter `bool $showOutput = false` to maintain backward compatibility
  - Added `showOutput()` method for enabling/disabling output display on-demand
  - Output buffering automatically manages `echo` statements and `Response::send()` calls from routes

### 🔧 **Improvements**

- **Enhanced ErlenClient Request Handling**
  - Updated `request()` method to automatically send responses if not already sent
  - Proper output buffering when `showOutput` is disabled (`ob_start()` / `ob_end_clean()`)
  - Clean buffer management with `try-finally` pattern for reliability
  - Smart handling of responses that may have been sent internally (e.g., 404 handlers)

### 📚 **API Changes**

- **ErlenClient Constructor** (backward compatible)

  ```php
  // Old usage still works
  new ErlenClient($app);

  // New usage with output control
  new ErlenClient($app, false); // Default - no output (for tests)
  new ErlenClient($app, true);  // Show output (for debugging)
  ```

- **New Method**
  ```php
  $client->showOutput(true);  // Enable output display
  $client->showOutput(false); // Disable output display
  ```

### 🧪 **Testing Benefits**

- **Silent Testing**: By default (`showOutput = false`), all route output is captured and discarded
- **Debug Mode**: Set `showOutput(true)` to see actual HTML/JSON responses during development
- **No Modification Needed**: Existing tests continue to work without changes
- **Clean Test Output**: Eliminates clutter from 404 pages and other route outputs in test suites

### 🏗️ **Implementation Details**

- Added private property `bool $showOutput` to `ErlenClient` class
- Updated constructor signature with optional parameter
- Added fluent `showOutput()` method
- Modified `request()` method to conditionally buffer output
- Ensures `Response::send()` is called only if response hasn't been sent yet

---

## [4.2.2] – 2025-12-11

### 🐛 **Bug Fixes**

- **Fixed: Dot Preservation in Query Parameters**
  - Previously, PHP automatically converted dots (`.`) to underscores (`_`) in query parameter names
  - Now preserves dots in parameter names (e.g., `name.eq=batman` stays as `name.eq`, not `name_eq`)
  - Updated `Request::initQueryParams()` to first parse raw `QUERY_STRING` for accurate dot preservation
  - Added `sanitizeValue()` helper method to properly handle nested arrays and sanitize values with `htmlspecialchars`
  - Backward compatible: underscores in parameter names are still preserved when intentionally used

### 🔧 **Technical Improvements**

- **Enhanced Query Parameter Processing**
  - Query parameters are now properly sanitized with HTML entity encoding
  - Support for nested array values in query parameters
  - Improved handling of edge cases in parameter name conversion
  - Better separation of concerns with dedicated `sanitizeValue()` method

### 📚 **Code Quality**

- Updated method documentation with clearer explanations
- Improved error resilience in query parameter parsing
- Cleaner code structure with focused single-responsibility methods

**Note:** This fix is particularly important for REST API endpoints that use dot notation in query parameters for filtering, sorting, and other operations.

---

## [4.2.1] – 2025-12-11

### 🚀 **New Features**

- **`getJson()` Method for Response**
  - Added new `getJson()` method to the `Response` class for easier JSON response data retrieval
  - Simplifies JSON response parsing in tests and HTTP clients
  - Usage example: `$response->getJson()` returns response body as array/object

- **`NullLogger` Implementation**
  - New `NullLogger` class implementing `LoggerInterface` without performing any logging
  - Useful for testing environments or when logging is unnecessary
  - Implements all required interface methods with null behavior

- **Automatic Log Rotation in `FileLogger`**
  - Automatic log rotation system when files reach size limits
  - `rotateIfNeeded()` method checks and executes rotation when necessary
  - `rotateLogFile()` logic renames old logs and removes the oldest ones
  - Simplified file path configuration with error suppression for file operations

### 🔧 **Improvements & Refactoring**

- **Complete Refactoring for `Throwable` Support**
  - Replacement of `Exception` with `Throwable` throughout the codebase for broader error handling
  - `LoggerInterface::logException()` now accepts `Throwable` instead of just `Exception`
  - `App` and error handlers now capture both PHP `Exception` and `Error` types
  - Added `register_shutdown_function()` for graceful handling of fatal PHP errors

- **`ConsoleLogger` Improvements**
  - Made `$excludedLogLevels` property private to encapsulate exclusion logic
  - Added `validateExcludedLogLevels()` method to validate excluded log levels
  - New helper methods: `shouldSkipLevel()`, `formatExceptionMessage()`, `formatStackTrace()`
  - Updated documentation with cleaner formatting

- **Removed Extraneous Logging from `App`**
  - Cleanup of unnecessary logs that cluttered output
  - Cleaner, more focused code on core functionality

### 📚 **Documentation**

- Added comprehensive documentation for new features
- Updated examples and usage guides
- Improved code comments and method documentation

### ⚠️ **BREAKING CHANGES**

- **`LoggerInterface::logException()` signature change**
  - Old: `logException(Exception $exception, ...)`
  - New: `logException(Throwable $throwable, ...)`
  - **Action required:** Update any custom logger implementations to accept `Throwable` instead of `Exception`

- **`FileLogger::logException()` parameter type change**
  - Now accepts `Throwable` instead of `Exception`
  - Update call sites if extending or calling this method directly

### 🐛 **Fixed**

- Removed unnecessary logging that could affect performance
- Improved error handling consistency across the framework
- Cleaner separation of concerns in logging components

### 🔄 **Maintenance**

- Removed `version` key from `composer.json` to rely solely on Git tags
- Bumped version to 4.2.0
- Code cleanup and standardization

---

## [4.1.0] – 2025-10-15

### ⚙️ **Core**

- **Unified Throwable Handling**
  - All exception handling in the framework (`App`) now supports **any** `Throwable` type — including both traditional `Exception` and PHP `Error` classes.
  - Replaces previous `Exception`-only logic, ensuring consistent capture of fatal errors, parse errors, and type errors.
  - Default handler updated to:

    ```php
    $app->setExceptionHandler(Throwable::class, function (Request $req, Response $res, Throwable $e) {
        $res->setStatusCode(500)
            ->withHtml("<h1>500 Internal Server Error</h1><p>Error: {$e->getMessage()}</p>")
            ->send();
    });
    ```

- **Improved Runtime Resilience**
  - Added `register_shutdown_function()` to gracefully handle **fatal PHP errors** that are not catchable (e.g. `E_ERROR`, `E_PARSE`, `E_COMPILE_ERROR`).
  - Integrated into `App::run()`, this ensures the framework responds with a `500 Internal Server Error` even when a fatal error occurs outside the main exception flow.

- **Safer Error Handling**
  - Added `ErrorException` mapping inside `set_error_handler()` to unify PHP runtime errors and exceptions.
  - Guarantees consistent logging through the `LoggerInterface` implementation, even for non-recoverable runtime issues.

- **Cleaner Exception Validation**
  - Updated internal validation in `setExceptionHandler()`:
    - Now properly supports both `class_exists()` and `interface_exists()` to handle `Throwable` (which is an interface, not a class).
    - Simplified with `is_a($throwableClass, Throwable::class, true)` to verify valid error/exception classes more safely.

  - Prevents accidental registration of invalid exception handler targets.

### 🧩 **Improved Logging**

- All runtime and error events in `App::run()` are now properly logged before being re-thrown or displayed.
- Adds detailed logs for:
  - PHP runtime errors.
  - Fatal shutdown exceptions.
  - Registration of custom exception handlers.

### 🧠 **Behavioral Summary**

- Any `Throwable` (e.g. `TypeError`, `ParseError`, `Exception`, etc.) is now safely caught and passed to the most specific handler available.
- When no specific handler is registered, `App` falls back to the default `Throwable` handler.
- Gracefully handles both recoverable and fatal errors during shutdown, improving reliability for production environments.

### 🧰 **Other Changes**

- **composer.json**
  - Added `"version": "v4.1.0"` for explicit release tracking.

### ✅ **Tests**

- Framework tests continue to pass with updated error model.
- Verified compatibility with both `Exception` and `Error` types in user-defined handlers.

---

### 🧾 Summary

| Area               | Type        | Description                            |
| ------------------ | ----------- | -------------------------------------- |
| Exception Handling | 🔧 Change   | Support for full `Throwable` hierarchy |
| Error Capture      | ✨ Added    | Shutdown handling for fatal errors     |
| Logging            | 🧠 Improved | Unified error and exception logging    |
| Validation         | 🧹 Refactor | Cleaner `setExceptionHandler()` logic  |
| Metadata           | 📦 Added    | Version field to `composer.json`       |
| Documentation      | 🗒️ Added    | Introduced `CHANGELOG.md` file         |

---

💡 **Upgrade Notes**

- No breaking changes — all previous `Exception` handlers continue to work as-is.
- If you wish to catch PHP errors like `TypeError` or `ParseError`, register them explicitly:

  ```php
  $app->setExceptionHandler(TypeError::class, function ($req, $res, $e) {
      $res->withText('Type error: ' . $e->getMessage())->setStatusCode(400)->send();
  });
  ```

---

## [4.0.2] – 2025-10-13

### 🧩 **Request Header Normalization & Case-Insensitive Access**

This patch ensures that HTTP headers are now parsed, stored, and retrieved in a fully **case-insensitive** manner, resolving inconsistencies across different web servers and environments.

### 🌐 **Request Class**

- **Normalized header handling**
  - All headers are now stored in lowercase form (e.g. `http_authorization` → `authorization`).
  - Methods `getHeader()` and `hasHeader()` were updated to perform **case-insensitive lookups**.
  - Fixes scenarios where accessing headers like `"Authorization"` vs `"authorization"` returned `null` inconsistently.

- Adjusted parsing of special headers (`CONTENT_TYPE`, `CONTENT_LENGTH`, `CONTENT_MD5`) to match the same lowercase normalization rules.

### 🧪 **Testing**

- Added dedicated test case **`request getHeader is case-insensitive`** verifying:
  - Case-insensitive retrieval for headers such as `Authorization` and `Content-Type`.
  - Consistent `hasHeader()` behavior across mixed-case queries.
  - Ensures backward compatibility for all header access patterns.

---

## [4.0.1] – 2025-10-13

### 🧩 **Runtime Stability, Safer Exception Handling & CI Improvements**

This patch release focuses on making the framework’s runtime (`App::run()`) more resilient, ensuring that responses are never sent twice and that exceptions are handled predictably under all conditions.

### ⚙️ **Core (`App`)**

- **Improved `run()` execution flow**
  - Now verifies if a returned `Response` has already been sent before calling `send()` — preventing **duplicate output**.
  - When an **exception handler** returns a `Response`, it too is checked for the `isSent()` state to avoid multiple sends.
  - If no handler is defined, the app logs the unhandled exception and emits a **500 Internal Server Error** message safely.

- **Enhanced safety for unhandled exceptions**
  - Guarantees graceful degradation instead of silent output or partial responses.
  - Handlers for subclassed exceptions (e.g. `RuntimeException` extending `Exception`) are now correctly resolved.

### 🧪 **Testing**

Expanded test coverage to verify the runtime and middleware pipeline:

- **`AppTest`** additions:
  - ✅ Tests `App::run()` for normal routes, exceptions, and 404 fallbacks.
  - ✅ Confirms `send()` is not called twice when a response is already sent.
  - ✅ Verifies correct resolution of subclass exception handlers.
  - ✅ Confirms fallback handler invocation and middleware execution order (`first → second → after second → after first`).
  - ✅ Adds tests for all supported HTTP verbs: `PUT`, `DELETE`, `PATCH`, `OPTIONS`, `HEAD`, and multi-method matching via `match()`.
  - ✅ Validates redirects with both **301** and **302** status codes.

### 🧰 **Configuration & Housekeeping**

- **`.gitignore`**
  - Added `.coverage/` directory to ignore code-coverage reports.

- **`phpunit.xml`**
  - Simplified source inclusion (only `app/` directory) to streamline coverage analysis.

---

## [4.0.0] – 2025-10-13

### 🚀 **Major Framework Refactor & Complete Testing Overhaul**

This release marks **Erlenmeyer’s transformation** into a fully testable, modular PHP framework with cleanly separated components, a new request–response architecture, middleware support, logging improvements, and a brand-new in-framework test client.

### 🧩 **Core Framework Enhancements**

#### **App**

- Introduced a new **`handle()`** method replacing the older `dispatchRoute()` for more consistent request processing.
- Added robust **middleware support** (both global and route-specific).
- Introduced **custom exception and 404 handlers** via:

  ```php
  $app->setExceptionHandler(RuntimeException::class, $handler);
  $app->set404Handler($handler);
  ```

- Implemented **redirect helpers**, trailing-slash normalization, and multi-method route handling via `any()` and `match()`.
- Added `ErlenClient` compatibility for in-process request handling — no web server required.

#### **Routing**

- Consistent matching for paths with or without trailing slashes.
- Complex dynamic route patterns (`/users/[id]/posts/[slug]`) supported.
- Safer and stricter validation of HTTP methods, throwing exceptions for invalid ones.

#### **Middleware**

- Added global and per-route middleware chains with the ability to halt execution early.
- Middleware signatures now standardized:
  `function (Request $req, Response $res, callable $next, $params)`.

### 🌐 **HTTP Layer Improvements**

#### **Request**

- Fully rewritten for strong typing and clean input handling.
- Supports injection of raw JSON bodies for testing (`php://memory`).
- Improved header normalization and detection (e.g., `X-Requested-With` for AJAX).
- Correctly handles `_method` overrides, forwarded IPs, user agents, and secure requests.
- Adds `getJsonError()` for detailed parsing diagnostics.

#### **Response**

- Modernized fluent API with strong validation and chainable methods:
  - `withHtml()`, `withJson()`, `withText()`, `redirect()`, `withFile()`

- Added `setCORS()` helper with full CORS configuration support.
- Guards against double-sending with runtime exception enforcement.
- Built-in cookie, content type, and header management.
- Thread-safe and testable through dependency-injected header functions.

### 🧱 **Logging Subsystem**

#### **ConsoleLogger**

- Added:
  - Configurable excluded log levels.
  - HTML-escaped messages to prevent injection.
  - Strict validation of message content.
  - Consistent timestamp format via constant `TIMESTAMP_FORMAT`.
  - Fallback to `STDERR` if `error_log()` fails.

#### **FileLogger**

- Automatic log directory creation.
- File rotation at 3 MB, with up to 5 archives.
- Atomic writes with file locking (`LOCK_EX`).

#### **LogLevel**

- Enum expanded with `DEBUG` and improved documentation for all levels.

### 🧩 **Session Management**

- Simplified and fully tested:
  - Auto-started session handling.
  - CRUD methods: `get()`, `set()`, `remove()`, `has()`.
  - Flash message support (`flash()`, `getFlash()`, `hasFlash()`).
  - Throws `InvalidArgumentException` for invalid keys.

### 📦 **Assets Management**

- Stronger sanitization and security:
  - Prevents directory traversal attacks.
  - Returns `false` for missing or invalid files.

- Accurate MIME detection for common types (`.css`, `.png`, `.json`, etc.).
- Validates and serves public assets safely with correct headers.
- Provides `isAssetRequest()` and `serveAsset()` for easy integration into `App`.

### 🧪 **Testing Suite**

A complete rewrite of the testing layer using **PestPHP** and **ErlenClient**.

#### **ErlenClient**

- New internal HTTP test client that interacts directly with `App::handle()`.
- Supports:
  - JSON, form, file, and raw body payloads.
  - All HTTP methods (`GET`, `POST`, `PUT`, `PATCH`, `DELETE`, `OPTIONS`, etc.).
  - Header injection and middleware testing.

- Removes the old `RequestSimulator` and `MockPhpInputStream`.

#### **Feature Tests**

- **`AppTest`** — validates routes, redirects, exception handlers, middleware, and assets.
- **`RequestTest`** — covers all aspects of `Request`, including sanitization, JSON parsing, headers, files, and AJAX.
- **`ResponseTest`** — ensures correct headers, cookies, status codes, file downloads, and CORS behavior.
- **`AssetsTest`** — tests MIME detection, path traversal protection, and file serving.
- **`SessionTest`** — tests persistent and flash session management.
- **`LoggingTest`** — validates behavior of both `ConsoleLogger` and `FileLogger`.

#### **Unit Tests**

- **`ErlenmeyerTest`** — full-stack integration tests for routing, middleware, assets, and exception handling.

### 📘 **Other Changes**

- **`phpunit.xml`** updated to include both `app/` and `src/` paths.
- **`.gitignore`** expanded for better build hygiene (logs, `.phpunit.cache`, test fixtures).
- **README.md** updated to correct test command:

  ```bash
  ./vendor/bin/pest
  ```

---

## [3.2.1] – 2025-09-27

### 🧱 **Improved Console Logging and Documentation Fix**

### ⚙️ **Enhanced**

- **`ConsoleLogger`** received a major internal upgrade:
  - ✅ **Configurable Log Filtering**
    - Added support for excluding specific log levels using the constructor:

      ```php
      new ConsoleLogger(excludedLogLevels: [LogLevel::INFO, LogLevel::DEBUG]);
      ```

    - Throws an exception if any excluded level is not an instance of `LogLevel`.

  - ✅ **Safer Exception Logging**
    - Exception messages are now HTML-escaped with `htmlspecialchars()` to prevent **log injection**.
    - Includes clearer contextual information:
      - Request method and URI (or “No request context”).
      - Fully formatted stack trace with indentation.

  - ✅ **Validation & Error Handling**
    - Throws `InvalidArgumentException` when attempting to log an empty message.
    - Skips messages for excluded log levels.
    - Fallback output to `STDERR` if `error_log()` fails, ensuring logs are never silently lost.

  - ✅ **Timestamp Consistency**
    - Introduced constant `TIMESTAMP_FORMAT = 'Y-m-d H:i:s'` for standardized log timestamps.

  - ✅ **Cleaner Output**
    - Enhanced readability of stack traces with `formatStackTrace()` helper.

### 🧾 **Documentation**

- **README.md**:
  - Updated test command reference from:

    ```bash
    ./composer/bin/pest
    ```

    to:

    ```bash
    ./vendor/bin/pest
    ```

    ensuring compatibility with modern Composer project structures.

---

## [3.2.0] – 2025-05-16

### 🧪 **Comprehensive `Request` Class Test Suite**

### ✨ **Added**

- **`tests/Feature/RequestTest.php`** — a full-coverage suite validating every aspect of the `AdaiasMagdiel\Erlenmeyer\Request` component.
  Covers more than **220 lines** of precise behavioral tests, including:
  - **Initialization & Defaults**
    - Verifies method, URI, query params, and empty defaults.

  - **Header Handling**
    - Normalization of `HTTP_` headers (e.g., `Accept`, `X-Custom`).
    - Case-insensitive access via `getHeader()`, `hasHeader()`.

  - **HTTP Method Overrides**
    - Confirms `_method` POST override behavior for `PUT` and `DELETE`.

  - **URI Sanitization**
    - Proper query stripping and fallback to `'/'` when missing.

  - **Query & Form Data Sanitization**
    - Ensures HTML entities are escaped to prevent XSS.
    - Tests default values for missing parameters.

  - **JSON Parsing**
    - Validates `getJson()` with combinations of:
      - Valid and invalid JSON.
      - Correct and incorrect `Content-Type`.
      - Strict and lenient (`ignoreContentType`) modes.

    - Confirms proper `RuntimeException` messages.
    - Supports both associative (`assoc = true`) and object (`assoc = false`) decoding.

  - **Error Reporting**
    - Checks `getJsonError()` content for invalid JSON input.

  - **Raw Body Handling**
    - Confirms reading from `php://input` and custom streams.

  - **File Uploads**
    - Validates single and multi-file handling, including indexing and missing keys.

  - **Client Metadata**
    - IP address resolution (including `REMOTE_ADDR` and `X-Forwarded-For`).
    - AJAX detection via `X-Requested-With`.
    - Secure request detection via `HTTPS` flag or port 443.

### 🧩 **Testing Infrastructure**

- Leverages the new **`RequestSimulator`** (introduced in v3.1.0) for accurate HTTP simulation.
- Integrates `data://` stream URIs to emulate raw input for JSON and text bodies.
- Ensures exceptions are thrown and captured cleanly with Pest’s fluent expectations.

### ✅ **Purpose**

This suite provides **complete behavioral assurance** for the request-parsing layer, making Erlenmeyer’s HTTP foundation verifiable, stable, and ready for future middleware or API extensions.

---

## [3.1.0] – 2025-05-16

### 🧠 **Enhanced Request Handling & Testing Utilities**

### ⚙️ **Core Improvements**

- **Request JSON Parsing Upgraded**
  - `Request::getJson()` now supports an optional parameter:

    ```php
    getJson(bool $assoc = true, bool $ignoreContentType = false)
    ```

  - When `$ignoreContentType` is `true`, JSON decoding is attempted **regardless of Content-Type**.
    Invalid JSON returns `null` instead of throwing.
  - When `$ignoreContentType` is `false`, an explicit exception is thrown if `Content-Type` isn’t `application/json`.
  - Added more accurate exception messages:
    - “Invalid Content-Type …”
    - “Failed to decode JSON: …”

  - Declared precise return types (`mixed`) for better IDE and static-analysis support.

### 🧩 **Testing Framework Refactor**

- Introduced a full **`RequestSimulator`** utility replacing the old global helper functions:
  - Centralizes GET/POST/PUT/DELETE simulation for tests.
  - Provides new helpers for JSON scenarios:
    - `postJson()`, `putJson()`, `deleteJson()`

  - Accurately emulates `php://input` via a custom **`MockPhpInputStream`** class — enabling reliable testing of raw request bodies.
  - Automatically manages superglobals (`$_SERVER`, `$_POST`, `$_GET`, etc.) per test.
  - Restores the native `php` stream wrapper after each test to prevent side effects.

- All feature tests updated to use the new class:
  - e.g. `RequestSimulator::get($app, '/route')`
  - Supports passing raw JSON strings, server headers, and uploaded files.

### ✅ **New Test Coverage**

- Added extensive tests for:
  - `OPTIONS` and `PATCH` routes.
  - Middlewares that **halt execution**.
  - JSON body handling across `POST` and `PUT` with:
    - Valid JSON
    - Invalid JSON
    - Empty bodies
    - Missing or wrong `Content-Type`
    - Strict vs lenient decoding modes.

- Verified correct CORS, redirects, sessions, flash messages, and exception handling with new simulation system.

### 🧹 **Minor Enhancements**

- Added missing `use stdClass;` in `Request.php` for proper type references.
- Refined runtime behavior in `getJson()` to handle null or empty `rawBody` gracefully.

---

## [3.0.0] – 2025-05-07

### 🚀 **Major Release – Modular Logging & Distribution Improvements**

### 🧱 **Core Changes**

- **Renamed and modularized the logging system:**
  - `DefaultLogger` has been **renamed to** `FileLogger`.
  - Introduced **`ConsoleLogger`** — a new logger that writes to the console (via `error_log()`), ideal for CLI or debugging environments.
  - `App` now defaults to a `FileLogger` (without a log directory) when no logger is provided.

- Both loggers implement the shared `LoggerInterface` and support the unified `LogLevel` enum.
- The logging subsystem now supports **pluggable strategies**:
  - Developers can inject either `FileLogger`, `ConsoleLogger`, or a custom logger.
  - `FileLogger` still features 3 MB rotation with 5 historical files kept.

### ✨ **Added**

- **`.gitattributes`** file to clean up Composer package exports:
  - Excludes `/tests`, `/.gitignore`, and `/phpunit.xml` from distributed archives.
  - Ensures production builds remain lightweight.

- **New `ConsoleLogger`**:
  - Writes logs directly to the terminal or system error log.
  - No setup required — excellent for debugging, local development, or command-line tools.
  - Fully compatible with `App` via dependency injection:

    ```php
    use AdaiasMagdiel\Erlenmeyer\Logging\ConsoleLogger;
    $app = new App(logger: new ConsoleLogger());
    ```

### 🧩 **Documentation**

- Expanded the **README.md** logging section:
  - Rewritten as **“Using Loggers”** — covers both `FileLogger` and `ConsoleLogger`.
  - Added examples and practical use cases for each.
  - Updated “Important Note” to clarify that the default logger is now `FileLogger`.
  - Improved formatting and descriptions for clarity and developer onboarding.

### ✅ **Improved**

- `App::getUri()` now safely handles missing or malformed `REQUEST_URI` values using a null-safe fallback.
- Tests updated to use `FileLogger` consistently instead of `DefaultLogger`.
- Codebase cleaned of unused constants (`MAX_LOG_SIZE`, `MAX_LOG_FILES`) and deprecated comments.
- Simplified internal file-writing logic in `FileLogger` for better maintainability.

### 🔧 **Changed**

- **Breaking change:**
  - The class `AdaiasMagdiel\Erlenmeyer\Logging\DefaultLogger` has been **removed** — replaced by `FileLogger`.
    Any reference to `DefaultLogger` must now be updated:

    ```diff
    - use AdaiasMagdiel\Erlenmeyer\Logging\DefaultLogger;
    + use AdaiasMagdiel\Erlenmeyer\Logging\FileLogger;
    ```

### 🧪 **Testing**

- All feature tests adjusted to validate `FileLogger` behavior.
- Logging tests confirmed that:
  - Log files are created and rotated correctly.
  - Exceptions are logged with request context.
  - Console logs appear correctly through `error_log`.

---

## [2.3.0] – 2025-04-27

### 🧱 **Core Refactor: Logging System Overhaul**

- Introduced a brand-new **logging architecture** with interface-based design:
  - **`LoggerInterface`** defines the contract for all loggers, including:
    - `log(LogLevel $level, string $message): void`
    - `logException(Exception $e, ?Request $request = null): void`

  - **`LogLevel` enum** provides standardized log levels:
    - `INFO`, `DEBUG`, `WARNING`, `ERROR`, `CRITICAL`

  - **`DefaultLogger`** replaces the old file-based log methods inside `App`:
    - Logs messages to a file (`info.log`) with automatic rotation (max 3 MB, 5 rotated files kept).
    - Creates directories automatically.
    - Supports structured exception logging with request context.

- The `App` class now accepts **any logger** via dependency injection:

  ```php
  $logger = new DefaultLogger('/path/to/logs');
  $app = new App(logger: $logger);
  ```

  If no logger is provided, `App` falls back to a no-op `DefaultLogger` (disabled logging).

### ✨ **Added**

- Comprehensive `README.md` documentation section explaining:
  - How to use the `DefaultLogger`.
  - Supported log levels and when to use them.
  - How to implement a **custom logger** by extending `LoggerInterface`.
  - Example of a database or file-based custom logger.

### 🔧 **Changed**

- Replaced all internal `$this->logMessage()` and `$this->logError()` calls in `App` with `LoggerInterface` usage.
- Removed legacy `logDir`, `logFile`, and manual rotation logic from `App`.
- Every lifecycle stage now produces structured log entries:
  - App initialization, asset validation, route registration, middleware execution, errors, and unhandled exceptions.

- Tests updated:
  - New test cases validate logging behavior using `DefaultLogger`.
  - All old log-directory-based tests migrated to logger-based structure.

### ✅ **Improved**

- Separation of concerns: logging logic is now decoupled from the application core.
- Enables **custom logging strategies** (e.g., database, remote service, or PSR-3 adapters).
- Strengthened testability — log output can now be mocked or intercepted.
- Expanded documentation to include **custom logger creation example** and **log level table**.

---

## [2.2.1] – 2025-04-26

### 📝 Added

- **Completely rewritten `README.md`** to serve as a detailed, structured technical reference.
- Included badges for **license**, **Composer package**, and **GitHub repository**.
- Added **table of contents** and organized sections:
  - Introduction, Features, Requirements, Installation
  - Getting Started & Routing examples
  - Middleware, Error Handling, and Asset Management
  - Session, Request, and Response APIs
  - Logging, Testing, Use Cases, and License details
  - Full **Reference Section** for `App`, `Assets`, `Session`, `Request`, and `Response` classes.

### ✨ Improved

- Examples rewritten for clarity and modern PHP style (using typed class imports).
- Added detailed code samples for:
  - Routing (`GET`, `POST`, `PUT`, etc.)
  - Session and Flash usage
  - Redirects, CORS, and Middleware chaining
  - File uploads and JSON responses

- Reference tables describing all public methods and their parameters.

---

## [2.2.0] – 2025-04-25

### 🚀 Added

- **Expanded HTTP Method Support**
  - Introduced native helpers in `App` for every HTTP method:
    - `put()`, `delete()`, `patch()`, `options()`, `head()`

  - Added:
    - `any()` — registers a route for **all** HTTP methods.
    - `match([...])` — registers a route for multiple specific methods.

- **Redirect Handling**
  - Simplified redirect logic: now uses `Response::redirect()` internally with proper 301/302 status codes.

- **Improved `Response` class**
  - Added `updateFunctions()` static method to override PHP internals such as `header()`.
    Useful for dependency injection and testing.
  - Introduced strict typing for all properties (`int`, `array`, `string|null`, etc.).

- **Enhanced Test Suite**
  - Expanded functional tests to cover:
    - Static routes, dynamic parameters, and middleware behavior.
    - All new HTTP methods and the new `any()` / `match()` helpers.
    - File upload handling (`Request::getFile()`).
    - Session and flash message flows.
    - Exception handling and custom 404s.
    - CORS headers and redirects.

  - Upgraded `tests/Pest.php` utilities to simulate:
    - PUT, DELETE, PATCH requests.
    - File uploads and richer server environment variables.
    - Custom header interception via the new `Response::updateFunctions()`.

### 🧱 Changed

- Removed redundant double-execution protection from `App::run()` (simplified control flow).
- `Response::send()` now uses the injected header function instead of PHP’s native `header()` directly.
- Redirects now return a proper `Response` object instead of calling `exit`.

### ✅ Improved

- Increased test coverage significantly; framework behavior now validated across dozens of realistic request scenarios.
- Better developer ergonomics for registering routes across multiple methods.

---

## [2.1.0] – 2025-04-24

### ✨ Added

- **Session Management System**
  - Introduced a new `Session` class for safe, static session handling.
  - Automatically starts the PHP session when the `App` instance is created.
  - Provides a clean API for working with session data:
    - `Session::get($key, $default)` – retrieve a value.
    - `Session::set($key, $value)` – store a value.
    - `Session::has($key)` / `Session::remove($key)` – check or delete keys.

  - **Flash messages support**:
    - `Session::flash($key, $value)` – store data for one request cycle.
    - `Session::getFlash($key)` – retrieve and remove flash data automatically.
    - `Session::hasFlash($key)` – check if a flash message exists.

### 🧱 Changed

- The `App` constructor now **starts the session automatically** if one isn’t active.

### ⚙️ Technical Notes

- Adds lightweight abstraction over PHP’s native `$_SESSION` to standardize session and flash data access.
- Helps developers manage authentication and temporary messages without manually starting sessions.

---

## [2.0.1] – 2025-04-24

### 🧪 Added

- **Initial automated test suite**
  - Introduced `phpunit.xml` configuration for PHPUnit.
  - Added integration with **PestPHP** as a higher-level testing interface.
  - Created `tests/Feature/AppTest.php` containing basic smoke tests for:
    - Application instantiation.
    - Log directory creation and write verification.

  - Added `tests/Pest.php` utilities providing helper functions for simulating HTTP requests:
    - `get()`, `post()`, `put()`, `delete()`, and a core `simulateRequest()` function.

  - Added a base `tests/TestCase.php` extending PHPUnit’s `TestCase` class.

### 🧱 Changed

- Project now includes testing dependencies (`phpunit`, `pestphp/pest`) in development setup.

---

## [2.0.0] – 2025-04-24

### 🚀 Major Release — Architecture Refactor

Version 2.0.0 introduces a cleaner, more modular architecture for the `App` core and static asset management system.

### ✨ Added

- **Improved `Assets` class**
  - Now validates both the asset directory and route upon construction, throwing `InvalidArgumentException` when misconfigured.
  - Added:
    - `getAssetsDirectory()` – safely exposes the absolute path.
    - `getAssetsRoute()` – returns a normalized route string with a leading `/`.

- **Flexible dependency injection**
  - The `App` constructor now accepts an optional pre-built `Assets` instance.
    - Pass `null` to disable static asset handling entirely.

  - The constructor also accepts an optional `$logDir` to customize or disable logging.

### 🧱 Changed

- **App initialization**
  - Replaced `($assetsDir, $assetsRoute, $autoServeAssets)` parameters with a single optional `Assets` object.
  - Assets validation is now delegated to the `Assets` class itself.
  - Updated default log setup to create the directory only when `$logDir` is defined.

- **Type safety**
  - `$assets` is now declared as `?Assets` (nullable).
  - Improved error messages and centralized route validation.

- **Fallback behavior**
  - The fallback route now checks `$this->assets` before attempting to serve static files, enabling full operation even when assets are disabled.

### 💥 Breaking Changes

- The `App` constructor signature has changed:

  ```php
  // Before
  new App(string $assetsDir = '/public', string $assetsRoute = '/assets', bool $autoServeAssets = true);

  // Now
  new App(?Assets $assets = null, ?string $logDir = null);
  ```

  Any code constructing `App` directly must update accordingly.

### 🧹 Internal

- Simplified internal route setup and asset checks.
- Removed redundant asset directory logic from `App`.
- Improved logging startup messages to indicate whether assets are enabled or disabled.

---

## [1.0.3] – 2025-04-24

### 🧹 Improved

- **Optional logging directory**
  - `$logDir` can now be set to `null` to **disable logging entirely**.
  - The constructor now accepts a nullable `$logDir` (`?string`) instead of a required string.
  - When `$logDir` is `null`, all log-writing operations (`logMessage`, `logError`, etc.) gracefully return without writing files.

- **Safer initialization**
  - Directory creation (`mkdir`) now runs only if `$logDir` is defined.
  - `$logFile` is initialized conditionally—only if a valid directory path exists.

### 🧱 Changed

- Replaced fixed default `__DIR__/logs` with lazy initialization.
- Simplified startup logic by removing redundant directory existence checks and braces.

---

## [1.0.2] – 2025-04-21

### 🧱 Changed

- **Refined logging configuration**
  - Introduced a dedicated `$logDir` property for flexible log directory management.
  - Default log directory moved from a hard-coded path (`__DIR__/logs/error.log`) to a dynamic structure:
    - `$logDir` → base logs directory
    - `$logFile` → points to `$logDir/info.log`

  - The constructor now accepts an optional `$logDir` parameter for custom log storage paths.
  - Automatically creates the configured log directory if it doesn’t exist.

### 🧹 Internal

- Simplified initialization flow:
  - Removed redundant fixed paths and unified log path assignment logic.
  - Adjusted internal logging initialization to work seamlessly with `logMessage()` from v1.0.1.

---

## [1.0.1] – 2025-04-21

### 🧠 Overview

This release adds an advanced logging subsystem with rotation, size control, contextual information, and runtime tracing to improve debugging and maintainability.

### ✨ Added

- **Structured logging system**
  - Introduced `logMessage()` for unified log output with timestamps and levels (`INFO`, `ERROR`, `WARNING`).
  - Added automatic **log rotation** via `rotateLogFile()`:
    - Maximum file size — 3 MB (`MAX_LOG_SIZE`).
    - Keeps up to 5 rotated log files (`MAX_LOG_FILES`).

  - Ensures that a `/logs` directory exists on initialization.

- **Enhanced exception logging**
  - `logError()` now accepts an optional `Request` context and logs HTTP method + URI along with stack traces.
  - Logged output includes timestamps, log level, and formatted trace information.

- **Application lifecycle logging**
  - Logs startup, route registration, middleware application, redirects, 404 handling, and shutdown events.
  - Captures PHP errors through the error handler and records severity, file, and line.

- **Informational events**
  - Added `INFO`-level messages for route registration, redirects, fallback handling, and middleware execution.
  - Added `WARNING` and `ERROR`-level messages for invalid configurations or runtime issues.

### 🧱 Changed

- `logError()` rewritten to use the new `logMessage()` API and to enforce rotation.
- Added safety checks and error messages before throwing exceptions for:
  - Invalid assets directories or routes.
  - Invalid exception handler classes.
  - Repeated application executions.

- Default exception handler now calls `logError($e, $req)` to preserve request context.

### 🧹 Internal

- New class constants:
  - `MAX_LOG_SIZE = 3 MB`
  - `MAX_LOG_FILES = 5`

- Added utility methods:
  - `rotateLogFile()` – rotates and renames old logs.
  - `logMessage()` – central logging function used throughout the framework.

- Added detailed `INFO` logs in:
  - `__construct()`, `route()`, `redirect()`, `set404Handler()`, `addMiddleware()`,
    `run()`, `parseRoute()`, `dispatchRoute()`, and `applyMiddlewares()`.

---

## [1.0.0] – 2025-04-21

### 🚀 Major Release

A complete refactor of the core `App` class, transforming Erlenmeyer from a minimal routing wrapper into a fully self-contained microframework.

### ✨ Added

- **Exception handling system**:
  - Introduced `setExceptionHandler()` and `getExceptionHandler()` for registering custom exception types and handlers.
  - Added default handler for uncaught exceptions that logs errors and returns a 500 response.

- **Error logging**:
  - Added internal `logError()` method to write detailed exception traces to `logs/error.log`.

- **Custom routing engine** (removed dependency on `Hermes\Router`):
  - The `App` class now includes its own routing system with pattern matching for dynamic parameters (`/users/[id]`).
  - New private methods:
    - `parseRoute()` – Converts route patterns into regex.
    - `dispatchRoute()` – Handles request routing internally.
    - `handleFallbackOrNotFound()` – Manages fallback and 404 responses.

- **Redirect system**:
  - Added `redirect()` method to define permanent (`301`) or temporary (`302`) redirects between routes.

- **Internal helpers**:
  - Added `getMethod()` and `getUri()` methods for cleaner request dispatching.

- **Better 404 handling**:
  - Default 404 handler now supports `$params` to stay consistent with other route callbacks.

### 🧱 Changed

- **Router dependency removed**:
  - `use AdaiasMagdiel\Hermes\Router;` and all references to it have been eliminated.
  - Routing and dispatching are now handled internally.

- **Middleware system enhanced**:
  - Middleware wrapping logic improved with cleaner closure composition.
  - Global and route-specific middlewares now apply uniformly to 404 and fallback handlers.

- **Assets initialization**:
  - Asset directory and route validation now occur **only if** `autoServeAssets` is enabled.

- **Default exception handling**:
  - Unhandled PHP errors are now converted into `ErrorException`s.
  - Generic fallback for unhandled exceptions now logs the error and returns a minimal HTML error message.

- **Code clarity**:
  - Added detailed docblocks for every public and private method.
  - Standardized naming conventions and inline comments for maintainability.

### 🧹 Minor Fixes

- **Request class**:
  - Fixed potential `null` handling for `User-Agent` header — now sanitized only if not null.

- **404 Handling consistency**:
  - 404 and fallback handlers now properly create a `$params` (`stdClass`) object before execution.

### ⚙️ Internal

- Added new private class properties for better structure:
  - `$routes`, `$exceptionHandlers`, `$globalMiddlewares`, `$routePattern`, `$paramPattern`, `$logFile`.

- Improved internal safety and validation in multiple areas:
  - Stricter method normalization (`GET`, `POST`, etc.).
  - Safer file path resolution for assets.
  - Defensive programming around route parsing and parameter extraction.

---

## [0.2.1] – 2025-04-19

### 🧱 Changed

- Improved constructor logic in `App` to validate the assets directory **only when `autoServeAssets` is enabled**, avoiding unnecessary checks for manual setups.
- Relaxed the assets-route validation regex to allow nested sub-paths (e.g., `/assets/images/`).
- Updated the default `404` handler signature to include the `$params` object, aligning it with route and middleware callbacks.
- Adjusted the internal 404-handling routine to initialize an empty `stdClass` for `$params`, ensuring consistent argument signatures across all handlers.
- Minor internal refactor for clearer error handling and type consistency.

---

## [0.2.0] - 2025-04-18

### ✨ Added

- **Dynamic route parameters** support (e.g., `/user/[id]`, `/blog/[category]/[slug]`).
- New `autoServeAssets` option in the `App` constructor to control automatic asset serving.
- Comprehensive and restructured `README.md` documentation:
  - New sections: _Why Erlenmeyer_, _Dynamic Routes_, _Using Templates_, _Advanced Usage_, _Error Handling_, and _Contributing_.
  - Complete examples for Apache/Nginx configuration, middlewares, and static asset management.

- Added `detectMimeType()` method to the `Assets` class.
- Enhanced `Assets` service with better error handling and security checks.
- Improved static file serving with caching headers (`ETag`, `Last-Modified`) and safer path validation.

### 🧱 Changed

- `composer.json`: changed `"type"` from `"project"` to `"library"`.
- Refactored `Router` fallback to respect the `autoServeAssets` flag.
- `App::set404Handler()` now uses `Closure::fromCallable()` for stricter type safety.
- The `Router::route()` method now injects a `$params` (`stdClass`) object automatically containing dynamic route parameters.
- Middleware functions (global and per-route) now receive `$params` as a fourth argument.
- Improved error handling in `Assets::serveAsset()` (checks base directory, returns proper 400/500 HTTP codes).
- Rewritten and reorganized `README.md` with clearer structure and examples (_Features_, _Get Started_, _Advanced Usage_).

---

## [0.1.1] - 2025-04-14

### 🧱 Changed

- `App.php`: replaced `callable` type with `Closure` for the 404 handler.
- `App::__construct()` now uses `set404Handler()` instead of assigning the closure directly.
- Used `Closure::fromCallable()` to enforce closure type safety.
- Updated docblocks and inline comments for better consistency.

---

## [0.1.0] - 2025-04-13

### 🧩 Initial Release

- Initial structure of the Erlenmeyer framework.
- Basic routing system implemented using `Router`.
- Core classes introduced: `App`, `Request`, `Response`, and `Assets`.
- Middleware and HTTP response handling implemented.
- Initial release published on Packagist.
