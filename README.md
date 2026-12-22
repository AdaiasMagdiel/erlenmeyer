# Erlenmeyer - Minimal PHP Framework for Web Applications

[![License: GPL v3](https://img.shields.io/badge/License-GPLv3-blue.svg)](https://www.gnu.org/licenses/gpl-3.0)  
[![Composer](https://img.shields.io/badge/Composer-adaiasmagdiel/erlenmeyer-blue)](https://packagist.org/packages/adaiasmagdiel/erlenmeyer)  
[![Packagist Downloads](https://img.shields.io/packagist/dt/adaiasmagdiel/erlenmeyer.svg)](https://packagist.org/packages/adaiasmagdiel/erlenmeyer)  
[![GitHub Repository](https://img.shields.io/badge/GitHub-AdaiasMagdiel/Erlenmeyer-blue)](https://github.com/AdaiasMagdiel/Erlenmeyer)

**Erlenmeyer** is a lightweight PHP framework designed for simplicity and efficiency in building web applications. Inspired by the minimalism of Python's Flask, Erlenmeyer is not a direct clone but a unique solution tailored for PHP developers. It is currently in its early stages, making it perfect for small projects, APIs, or microservices where a lean setup is preferred. I created Erlenmeyer to streamline my own projects, but it's open for anyone seeking a straightforward, no-frills framework.

## Table of Contents

- [Introduction](#introduction)
- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Getting Started](#getting-started)
- [Routing](#routing)
- [Middlewares](#middlewares)
- [Error Handling](#error-handling)
- [Session Management](#session-management)
- [Request and Response Objects](#request-and-response-objects)
- [Tests](#tests)
- [Use Cases](#use-cases)
- [License](#license)
- [Reference](#reference)

## Introduction

Erlenmeyer is a lightweight PHP framework designed for simplicity and efficiency in building web applications. Inspired by the minimalism of Python's Flask, Erlenmeyer is not a direct clone but a unique solution tailored for PHP developers. It is currently in its early stages, making it perfect for small projects, APIs, or microservices where a lean setup is preferred. I created Erlenmeyer to streamline my own projects, but it's open for anyone seeking a straightforward, no-frills framework.

**Key Characteristics:**

- **Minimalist**: Small footprint, easy to learn and use.
- **Flexible**: Supports various use cases, from simple scripts to full applications.
- **Extensible**: Built with extensibility in mind, allowing custom functionality.
- **Flask-Inspired**: Familiar routing and handler concepts for developers coming from Python.

## Features

- Simple and intuitive routing system with support for dynamic routes.
- Support for global and route-specific middlewares.
- Custom error handling for 404 errors and exceptions.
- Integrated session management with flash messages.
- Comprehensive `Request` and `Response` objects for handling HTTP requests and responses.
- Trusted proxy support for safely resolving the client IP behind a reverse proxy.
- Route groups for nesting routes under a shared prefix and middleware set.

## Requirements

- **PHP**: 8.2 or higher
- **Composer**: For dependency management
- **Web Server**: Apache with `mod_rewrite` or Nginx
- **PHP Extensions**: `json`, `mbstring`
- **Optional**: `getallheaders` for enhanced header support (not always necessary)

## Installation

Install Erlenmeyer using Composer:

```bash
composer require adaiasmagdiel/erlenmeyer
```

Include it in your PHP project:

```php
require_once 'vendor/autoload.php';
```

## Getting Started

First, make sure to import the necessary classes:

```php
use AdaiasMagdiel\Erlenmeyer\App;
use AdaiasMagdiel\Erlenmeyer\Request;
use AdaiasMagdiel\Erlenmeyer\Response;
```

Create a new instance of the `App` class:

```php
$app = new App();
```

Define routes:

```php
$app->get('/', function (Request $req, Response $res, $params) {
    $res->withHtml('Hello, World!')->send();
});
```

Run the application:

```php
$app->run();
```

## Routing

Erlenmeyer supports various HTTP methods for routing:

```php
$app->get('/path', $handler);
$app->post('/path', $handler);
$app->put('/path', $handler);
$app->delete('/path', $handler);
$app->patch('/path', $handler);
$app->options('/path', $handler);
$app->head('/path', $handler);
$app->any('/path', $handler); // Matches any HTTP method
$app->match(['GET', 'POST'], '/path', $handler); // Matches specified methods
```

### Dynamic Routes

Define routes with parameters:

```php
$app->get('/user/[id]', function (Request $req, Response $res, $params) {
    $id = $params->id;
    $res->withHtml("User ID: $id")->send();
});
```

### Redirects

Set up redirects:

```php
$app->redirect('/old', '/new', false); // Temporary redirect (302)
```

Route parameters match any characters except `/` and arrive URL-decoded, so validate them before use.

## Middlewares

Add global middlewares:

```php
$app->addMiddleware(function (Request $req, Response $res, callable $next, $params) {
    // Middleware logic
    $next($req, $res, $params);
});
```

Add route-specific middlewares:

```php
$app->get('/admin', $handler, [$middleware1, $middleware2]);
```

## Error Handling

Set a custom 404 handler:

```php
$app->set404Handler(function (Request $req, Response $res, $params) {
    $res->setStatusCode(404)->withHtml('Custom 404')->send();
});
```

Set exception handlers:

```php
$app->setExceptionHandler(\Exception::class, function (Request $req, Response $res, \Exception $e) {
    error_log((string) $e);
    $res->setStatusCode(500)->withHtml('Something went wrong')->send();
});
```

## Session Management

Use the `Session` class to manage sessions:

```php
use AdaiasMagdiel\Erlenmeyer\Session;

Session::set('key', 'value');
$value = Session::get('key', 'default');
Session::flash('message', 'Flash message');
$flash = Session::getFlash('message');
```

## Request and Response Objects

### Request

The `Request` object provides access to request data:

```php
$method = $req->getMethod();
$uri = $req->getUri();
$queryParams = $req->getQueryParams();
$formData = $req->getFormData();
$jsonData = $req->getJson();
$files = $req->getFiles();
$isAjax = $req->isAjax();
$isSecure = $req->isSecure();
```

### Response

The `Response` object allows building responses:

```php
$res->withHtml('HTML content');
$res->withJson(['key' => 'value']);
$res->withText('Plain text');
$res->withFile('/path/to/file');
$res->redirect('/path');
$res->setStatusCode(404);
$res->setHeader('Key', 'Value');
$res->setCORS(['origin' => '*', 'methods' => 'GET,POST']);
$res->send();
```

## Tests

Erlenmeyer uses PestPHP for testing. Run tests with:

```bash
./vendor/bin/pest
```

## Use Cases

Erlenmeyer is suitable for a wide range of web applications. Here are some example use cases:

| Use Case                  | Description                                                                            |
| ------------------------- | -------------------------------------------------------------------------------------- |
| **Simple REST API**       | Create an API with endpoints for GET, POST, PUT, and DELETE, returning JSON responses. |
| **Basic Web Application** | Develop an application with routes for HTML pages and session management.              |
| **Static Page Generator** | Build apps with routes for HTML pages; static assets are served by Apache or Nginx.    |
| **Forms and Uploads**     | Handle POST forms and file uploads with validation.                                    |

**Example REST API:**

```php
$app->get('/api/users/[id]', function (Request $req, Response $res, $params) {
    $id = $params->id;
    $res->withJson(['id' => $id, 'name' => 'User ' . $id])->send();
});
```

**Example Form Handling:**

```php
$app->post('/submit', function (Request $req, Response $res, $params) {
    $name = $req->getFormDataParam('name', 'Guest');
    Session::flash('message', 'Form submitted successfully!');
    $res->redirect('/thank-you')->send();
});
```

## Development

Documentation using mkdocs

```
py -m venv .venv
.venv/bin/activate  # .venv\Scripts\activate (on windows)
pip install mkdocs mkdocs-material
```

## License

Erlenmeyer is licensed under the GPLv3. See the [LICENSE](LICENSE) and the [COPYRIGHT](COPYRIGHT) files for details.

## Reference

### App

| Method                                                                            | Description                              |
| --------------------------------------------------------------------------------- | ---------------------------------------- |
| `__construct()`                                                                    | Initializes the application.             |
| `setDebug(bool $debug = true)`                                                     | Shows error messages on error pages. For development only. |
| `setTrustedProxies(array $ips)`                                                    | Sets the list of trusted proxy IPs used to resolve `X-Forwarded-For`. |
| `group(string $prefix, callable $callback, array $middlewares = [])`              | Groups routes under a shared prefix and middlewares. |
| `route(string $method, string $route, callable $action, array $middlewares = [])` | Registers a route for an HTTP method.    |
| `get(string $route, callable $action, array $middlewares = [])`                   | Registers a GET route.                   |
| `post(string $route, callable $action, array $middlewares = [])`                  | Registers a POST route.                  |
| `any(string $route, callable $action, array $middlewares = [])`                   | Registers a route for any HTTP method.   |
| `match(array $methods, string $route, callable $action, array $middlewares = [])` | Registers a route for specified methods. |
| `redirect(string $from, string $to, bool $permanent = false)`                     | Registers a redirect.                    |
| `set404Handler(callable $action)`                                                 | Sets the 404 error handler.              |
| `setFallbackHandler(callable $action)`                                            | Sets a fallback handler called before 404. |
| `addMiddleware(callable $middleware)`                                             | Adds a global middleware.                |
| `setExceptionHandler(string $exceptionClass, callable $handler)`                  | Sets an exception handler.               |
| `run()`                                                                           | Runs the application.                    |

### Session

| Method                                          | Description                       |
| ----------------------------------------------- | --------------------------------- |
| `static get(string $key, $default = null)`                    | Gets a session value.                          |
| `static set(string $key, $value)`                             | Sets a session value.                          |
| `static has(string $key): bool`                               | Checks if a session key exists.                |
| `static remove(string $key)`                                  | Removes a session key.                         |
| `static regenerate(bool $deleteOldSession = true)`            | Regenerates session ID (prevents fixation).    |
| `static close()`                                              | Releases the session lock.                     |
| `static flash(string $key, $value)`                           | Sets a flash message.                          |
| `static getFlash(string $key, $default = null)`               | Gets and removes a flash message.              |
| `static hasFlash(string $key): bool`                          | Checks if a flash message exists.              |

### Request

| Method                                                                                                                                   | Description                              |
| ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------- |
| `__construct(?array $server = null, ?array $get = null, ?array $post = null, ?array $files = null, string $inputStream = 'php://input')` | Initializes the request.                 |
| `getHeader(string $name): ?string`                                                                                                       | Gets a specific header.                  |
| `getHeaders(): array`                                                                                                                    | Gets all headers.                        |
| `getMethod(): string`                                                                                                                    | Gets the HTTP method.                    |
| `getUri(): string`                                                                                                                       | Gets the request URI.                    |
| `getQueryParams(): array`                                                                                                                | Gets query parameters.                   |
| `getFormData(): array`                                                                                                                   | Gets form data.                          |
| `getJson(): mixed`                                                                                                                       | Gets JSON data from the body.            |
| `getFiles(): array`                                                                                                                      | Gets uploaded files.                     |
| `isAjax(): bool`                                                                                                                         | Checks if the request is AJAX.           |
| `isSecure(): bool`                                                                                                                       | Checks if the request is secure (HTTPS). |

### Response

| Method                                                                                                                                                 | Description                           |
| ------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------- |
| `__construct(int $statusCode = 200, array $headers = [])`                                                                                              | Initializes the response.             |
| `setStatusCode(int $code): self`                                                                                                                       | Sets the HTTP status code.            |
| `getStatusCode(): int`                                                                                                                                 | Gets the HTTP status code.            |
| `setHeader(string $name, string $value): self`                                                                                                         | Sets an HTTP header.                  |
| `removeHeader(string $name): self`                                                                                                                     | Removes an HTTP header.               |
| `getHeaders(): array`                                                                                                                                  | Gets all headers.                     |
| `setContentType(string $contentType): self`                                                                                                            | Sets the content type.                |
| `getContentType(): string`                                                                                                                             | Gets the content type.                |
| `setBody(string $body): self`                                                                                                                          | Sets the response body.               |
| `getBody(): ?string`                                                                                                                                   | Gets the response body.               |
| `withHtml(string $html): self`                                                                                                                         | Sets HTML content.                    |
| `withTemplate(string $templatePath, array $data = []): self`                                                                                           | Sets content from a template.         |
| `withJson($data, int $options = JSON_PRETTY_PRINT): self`                                                                                              | Sets JSON content.                    |
| `withText(string $text): self`                                                                                                                         | Sets plain text content.              |
| `redirect(string $url, int $statusCode = 302): self`                                                                                                   | Sets a redirect.                      |
| `withCookie(string $name, string $value, int $expire = 0, string $path = '/', string $domain = '', bool $secure = false, bool $httpOnly = true): self` | Sets a cookie.                        |
| `send(): void`                                                                                                                                         | Sends the response.                   |
| `isSent(): bool`                                                                                                                                       | Checks if the response has been sent. |
| `clear(): self`                                                                                                                                        | Clears the response body and headers. |
| `withError(int $statusCode, string $message = '', ?callable $logger = null): self`                                                                     | Sets an error response.               |
| `withFile(string $filePath): self`                                                                                                                     | Sets the response to send a file.     |
| `setCORS(array $options, ?string $requestOrigin = null): self`                                                                                                                        | Configures CORS headers.              |
