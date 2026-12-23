<?php declare(strict_types=1);

namespace app;

class Request
{
    public function __construct(
        public string $method,
        public string $path,
        public array $headers,
        public string $body,
    ) {
    }

    public static function fromEnv(array $server, string $body): self
    {
        $uri = $server['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            $path = '/';
        }

        return new self(
            $server['REQUEST_METHOD'] ?? 'GET',
            $path,
            self::headersFromServer($server),
            $body,
        );
    }

    public function locator(): string
    {
        return strtolower($this->method) . ' ' . $this->path;
    }

    private static function headersFromServer(array $server): array
    {
        $headers = [];
        foreach ($server as $name => $value) {
            if (!is_string($name) || !is_string($value)) {
                continue;
            }

            if (str_starts_with($name, 'HTTP_')) {
                $headers[str_replace('_', '-', substr($name, 5))] = $value;
                continue;
            }

            if ($name === 'CONTENT_TYPE' || $name === 'CONTENT_LENGTH') {
                $headers[str_replace('_', '-', $name)] = $value;
            }
        }

        return $headers;
    }
}
