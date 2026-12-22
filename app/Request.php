<?php

namespace AdaiasMagdiel\Erlenmeyer;

use RuntimeException;
use stdClass;

/**
 * Represents an HTTP request and provides access to its data.
 */
class Request
{
    /**
     * @var array Request headers.
     */
    private array $headers;

    /**
     * @var string HTTP request method (GET, POST, etc.).
     */
    private string $method;

    /**
     * @var string Request URI without query string.
     */
    private string $uri;

    /**
     * @var array Query string parameters.
     */
    private array $queryParams;

    /**
     * @var array Form data (POST).
     */
    private array $formData;

    /**
     * @var array|null Decoded JSON body data.
     */
    private ?array $jsonData = null;

    /**
     * @var string|null JSON decoding error, if any.
     */
    private ?string $jsonError = null;

    /**
     * @var string|null Raw request body.
     */
    private ?string $rawBody = null;

    /**
     * @var array Uploaded files.
     */
    private array $files = [];

    /**
     * @var string|null Client IP address.
     */
    private ?string $ip = null;

    /**
     * @var string|null Client User-Agent.
     */
    private ?string $userAgent = null;

    /**
     * @var array Server data (used for dependency injection in tests).
     */
    private array $server;

    private const DOT_PLACEHOLDER = '_w_ERLEN_DOT_RPL_w_';

    private static array $trustedProxies = [];

    public static function setTrustedProxies(array $ips): void
    {
        self::$trustedProxies = $ips;
    }

    /**
     * Creates a new Request instance.
     *
     * @param array|null $server The server data (typically $_SERVER).
     * @param array|null $get The query string parameters ($_GET).
     * @param array|null $post The POST form data ($_POST).
     * @param array|null $files The uploaded files ($_FILES).
     * @param string $inputStream Input stream for reading the raw body. Default: 'php://input'.
     * @param string|null $rawBody Optional raw body data.
     */
    public function __construct(
        ?array $server = null,
        ?array $get = null,
        ?array $post = null,
        ?array $files = null,
        string $inputStream = 'php://input',
        ?string $rawBody = null
    ) {
        $this->server = $server ?? $_SERVER;
        $this->initHeaders();
        $this->initMethod($post ?? $_POST);
        $this->initUri();
        $this->initQueryParams($get ?? $_GET);
        $this->initFormData($post ?? $_POST);
        $this->initFiles($files ?? $_FILES);
        $this->initClientInfo();

        if ($rawBody !== null) {
            $this->rawBody = $rawBody;
        } else {
            $this->initRawBody($inputStream);
        }
    }

    /**
     * Initializes request headers from the server array.
     */
    private function initHeaders(): void
    {
        $this->headers = [];

        foreach ($this->server as $name => $value) {
            if (strpos($name, 'HTTP_') === 0) {
                $headerName = strtolower(str_replace('_', '-', substr($name, 5)));
                $this->headers[$headerName] = trim((string) $value);
            } elseif (in_array($name, ['CONTENT_TYPE', 'CONTENT_LENGTH', 'CONTENT_MD5'], true)) {
                $headerName = strtolower(str_replace('_', '-', $name));
                $this->headers[$headerName] = trim((string) $value);
            }
        }
    }


    /**
     * Determines the HTTP request method.
     *
     * @param array $post POST data used to check for method override.
     */
    private function initMethod(array $post): void
    {
        $this->method = strtoupper($this->server['REQUEST_METHOD'] ?? 'GET');

        if ($this->method === 'POST') {
            $override = isset($post['_method']) && is_string($post['_method'])
                ? $post['_method']
                : (string) ($this->server['HTTP_X_HTTP_METHOD_OVERRIDE'] ?? '');
            $override = strtoupper(trim($override));

            // Only methods that also change state, so a POST can never pass as a safe one.
            if (in_array($override, ['PUT', 'PATCH', 'DELETE'], true)) {
                $this->method = $override;
            }
        }
    }

    /**
     * Initializes the request URI, removing any query string.
     */
    private function initUri(): void
    {
        $this->uri = (string) ($this->server['REQUEST_URI'] ?? '/');
        if (($pos = strpos($this->uri, '?')) !== false) {
            $this->uri = substr($this->uri, 0, $pos);
        }
        if ($this->uri === '') {
            $this->uri = '/';
        }
    }

    /**
     * Initializes query string parameters keeping dots in keys.
     * 
     * PHP natively converts dots in keys to underscores. To fix this, 
     * we parse the raw QUERY_STRING, temporarily protecting the dots 
     * inside keys, parsing, and then restoring them.
     */
    private function initQueryParams(array $get): void
    {
        $queryString = $this->server['QUERY_STRING'] ?? '';

        if ($queryString === '') {
            $this->queryParams = [];
            return;
        }

        // 1. Protect dots ONLY in keys (before the first '=' of each pair)
        // Regex logic:
        // (^|&)       -> Start of string or '&' separator
        // ([^=&]+)    -> The Key (any char except '=' or '&')
        // (?==)       -> Lookahead: must be followed by '='
        $safeQueryString = preg_replace_callback(
            '/(^|&)([^=&]+)(?==)/',
            function ($matches) {
                // $matches[1] is the separator (& or empty)
                // $matches[2] is the key
                return $matches[1] . str_replace('.', self::DOT_PLACEHOLDER, $matches[2]);
            },
            $queryString
        );

        // 2. Parse using PHP's native logic (handles arrays like data[key]=val)
        parse_str($safeQueryString, $parsed);

        // 3. Restore dots in the resulting array keys
        $this->queryParams = $this->normalizeParamsKeys($parsed);
    }

    /**
     * Recursively restores dots in array keys.
     */
    private function normalizeParamsKeys(array $data): array
    {
        $normalized = [];

        foreach ($data as $key => $value) {
            // Restore the dot in the key if present
            $newKey = str_replace(self::DOT_PLACEHOLDER, '.', (string) $key);

            // Recurse if the value is an array (nested params)
            if (is_array($value)) {
                $value = $this->normalizeParamsKeys($value);
            }

            $normalized[$newKey] = $value;
        }

        return $normalized;
    }


    /**
     * Initializes POST form data.
     *
     * @param array $post POST data ($_POST).
     */
    private function initFormData(array $post): void
    {
        $this->formData = $post;
    }

    /**
     * Reads the raw request body.
     *
     * @param string $inputStream The input stream path.
     */
    private function initRawBody(string $inputStream): void
    {
        $body = @file_get_contents($inputStream);
        $this->rawBody = $body === false || $body === '' ? null : $body;
    }

    /** "application/json" and structured types such as "application/vnd.api+json". */
    private static function isJsonType(string $contentType): bool
    {
        return preg_match('#^application/(?:[\w.\-]+\+)?json\s*(?:;|$)#i', $contentType) === 1;
    }

    /**
     * Lazily initializes JSON data from the request body.
     */
    private function initJson(): void
    {
        if ($this->jsonData !== null || $this->jsonError !== null) {
            return;
        }

        $this->jsonData = null;
        $this->jsonError = null;

        $contentType = $this->getHeader('Content-Type') ?? '';
        if (self::isJsonType($contentType) && $this->rawBody !== null) {
            $this->jsonData = json_decode($this->rawBody, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->jsonError = json_last_error_msg();
                $this->jsonData = null;
            }
        }
    }

    /**
     * Initializes uploaded files.
     *
     * @param array $files Uploaded files ($_FILES).
     */
    private function initFiles(array $files): void
    {
        $this->files = $files;
    }

    /**
     * Initializes client metadata (IP and User-Agent).
     */
    private function initClientInfo(): void
    {
        $this->ip = filter_var($this->server['REMOTE_ADDR'] ?? null, FILTER_VALIDATE_IP) ?: null;

        $remoteAddr = $this->server['REMOTE_ADDR'] ?? null;
        if (
            isset($this->server['HTTP_X_FORWARDED_FOR'])
            && !empty(self::$trustedProxies)
            && in_array($remoteAddr, self::$trustedProxies, true)
        ) {
            // Each proxy appends the address it received the request from, so
            // only the right end of the list is reliable: anything further left
            // may have been written by the client. Walk back from the right and
            // stop at the first address that is not one of our proxies.
            $ips = array_map('trim', explode(',', $this->server['HTTP_X_FORWARDED_FOR']));
            foreach (array_reverse($ips) as $candidate) {
                if (!filter_var($candidate, FILTER_VALIDATE_IP)) {
                    break;
                }
                $this->ip = $candidate;
                if (!in_array($candidate, self::$trustedProxies, true)) {
                    break;
                }
            }
        }

        $this->userAgent = $this->server['HTTP_USER_AGENT'] ?? null;
        if ($this->userAgent !== null) {
            $this->userAgent = trim($this->userAgent);
        }
    }

    /**
     * Returns a header value by name (case-insensitive).
     *
     * @param string $name The header name.
     * @return string|null The header value or null if not found.
     */
    public function getHeader(string $name): ?string
    {
        $name = strtolower($name);
        return $this->headers[$name] ?? null;
    }

    /**
     * Returns all headers.
     *
     * @return array All request headers.
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    /**
     * Checks if a specific header exists (case-insensitive).
     *
     * @param string $name Header name.
     * @return bool True if the header exists, false otherwise.
     */
    public function hasHeader(string $name): bool
    {
        $name = strtolower($name);
        return isset($this->headers[$name]);
    }

    /**
     * Returns the HTTP method (GET, POST, etc.).
     *
     * @return string HTTP method.
     */
    public function getMethod(): string
    {
        return $this->method;
    }

    /**
     * Returns the request URI (without query string).
     *
     * @return string The request URI.
     */
    public function getUri(): string
    {
        return $this->uri;
    }

    /**
     * Returns all query parameters.
     *
     * @return array Query parameters.
     */
    public function getQueryParams(): array
    {
        return $this->queryParams;
    }

    /**
     * Returns a specific query parameter.
     *
     * @param string $key The parameter key.
     * @param mixed $default Default value if not found.
     * @return mixed The parameter value or the default.
     */
    public function getQueryParam(string $key, $default = null)
    {
        return $this->queryParams[$key] ?? $default;
    }

    /**
     * Returns all POST form data.
     *
     * @return array Form data.
     */
    public function getFormData(): array
    {
        return $this->formData;
    }

    /**
     * Returns a specific POST form value.
     *
     * @param string $key The key name.
     * @param mixed $default Default value if not found.
     * @return mixed The value or default.
     */
    public function getFormDataParam(string $key, $default = null): mixed
    {
        return $this->formData[$key] ?? $default;
    }

    /**
     * Returns decoded JSON body data.
     *
     * @param bool $assoc Return associative array if true, object if false.
     * @param bool $ignoreContentType If true, ignore the Content-Type check.
     * @return mixed The decoded JSON data.
     * @throws RuntimeException If JSON decoding fails or Content-Type is invalid.
     */
    public function getJson(bool $assoc = true, bool $ignoreContentType = false)
    {
        $this->initJson();
        $contentType = $this->getHeader('Content-Type') ?? '';

        if (!$ignoreContentType) {
            if (!self::isJsonType($contentType)) {
                throw new RuntimeException("Invalid Content-Type: expected application/json, got {$contentType}");
            }
            if ($this->jsonError) {
                throw new RuntimeException("Failed to decode JSON: {$this->jsonError}");
            }
            return $assoc ? $this->jsonData : ($this->rawBody !== null ? json_decode($this->rawBody) : null);
        }

        if ($this->rawBody !== null) {
            $decoded = json_decode($this->rawBody, $assoc);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return null;
            }
            return $decoded;
        }

        return null;
    }

    /**
     * Returns the JSON decoding error message, if any.
     *
     * @return string|null The error message or null if none.
     */
    public function getJsonError(): ?string
    {
        $this->initJson();
        return $this->jsonError;
    }

    /**
     * Returns the raw request body.
     *
     * @return string|null The raw request body.
     */
    public function getRawBody(): ?string
    {
        return $this->rawBody;
    }

    /**
     * Returns all uploaded files.
     *
     * @return array The uploaded files.
     */
    public function getFiles(): array
    {
        return $this->files;
    }

    /**
     * Returns a specific uploaded file by key (and optional index for multi-files).
     *
     * @param string $key File key.
     * @param int|null $index Optional index for multiple uploads.
     * @return array|null File information or null if not found.
     */
    public function getFile(string $key, ?int $index = null): ?array
    {
        if ($index !== null) {
            if (!isset($this->files[$key]['name'][$index])) {
                return null;
            }

            return [
                'name' => $this->files[$key]['name'][$index],
                'type' => $this->files[$key]['type'][$index],
                'tmp_name' => $this->files[$key]['tmp_name'][$index],
                'error' => $this->files[$key]['error'][$index],
                'size' => $this->files[$key]['size'][$index],
            ];
        }
        return $this->files[$key] ?? null;
    }

    /**
     * Returns the client IP address.
     *
     * @return string|null The IP address.
     */
    public function getIp(): ?string
    {
        return $this->ip;
    }

    /**
     * Returns the client User-Agent string.
     *
     * @return string|null The User-Agent.
     */
    public function getUserAgent(): ?string
    {
        return $this->userAgent;
    }

    /**
     * Checks whether the request is an AJAX request.
     *
     * @return bool True if AJAX, false otherwise.
     */
    public function isAjax(): bool
    {
        return isset($this->server['HTTP_X_REQUESTED_WITH'])
            && strtolower($this->server['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Checks whether the request was made over HTTPS.
     *
     * @return bool True if secure, false otherwise.
     */
    public function isSecure(): bool
    {
        // A trusted proxy that ends TLS says which protocol the visitor used.
        $forwarded = $this->server['HTTP_X_FORWARDED_PROTO'] ?? null;
        if ($forwarded !== null && in_array($this->server['REMOTE_ADDR'] ?? null, self::$trustedProxies, true)) {
            $protocols = explode(',', $forwarded);
            return strtolower(trim(end($protocols))) === 'https';
        }

        return (!empty($this->server['HTTPS']) && $this->server['HTTPS'] !== 'off')
            || (($this->server['SERVER_PORT'] ?? null) == 443);
    }
}
