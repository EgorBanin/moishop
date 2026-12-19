<?php declare(strict_types=1);

namespace app;

class Registry
{
    private array $factories;

    public function __construct(
        private array $dirs,
    ) {
        $this->factories = [];
    }

    public function get(string $id): mixed
    {
        if (isset($this->factories[$id])) {
            return $this->factories[$id];
        }

        foreach ($this->dirs as $namespace => $directory) {
            $namespace = (string) $namespace;
            if (!str_starts_with($id, $namespace)) {
                continue;
            }

            $path = $this->resolveFactoryPath($id, $namespace, $directory);
            if ($path === null) {
                continue;
            }

            $this->factories[$id] = require $path;

            return $this->factories[$id];
        }

        throw new Exception("Factory not found for $id", Exception::CODE_FACTORY_NOT_FOUND);
    }

    private function resolveFactoryPath(string $id, string $namespace, string $directory): ?string
    {
        $base = realpath($directory);
        if ($base === false) {
            return null;
        }

        $path = $this->join($base, substr($id, strlen($namespace)));
        if (!$this->isInside($path, $base)) {
            throw new Exception(
                "Factory path is outside of directory $directory",
                Exception::CODE_FACTORY_OUTSIDE_DIR,
            );
        }

        if (!is_file($path)) {
            return null;
        }

        $real = realpath($path);
        if ($real === false || !$this->isInside($real, $base)) {
            throw new Exception(
                "Factory path is outside of directory $directory",
                Exception::CODE_FACTORY_OUTSIDE_DIR,
            );
        }

        return $real;
    }

    private function join(string $base, string $relative): string
    {
        $path = $base;
        foreach (explode('/', str_replace('\\', '/', $relative)) as $part) {
            if ($part === '' || $part === '.') {
                continue;
            }

            if ($part === '..') {
                $path = dirname($path);
                continue;
            }

            $path .= DIRECTORY_SEPARATOR . $part;
        }

        return $path;
    }

    private function isInside(string $path, string $base): bool
    {
        return $path === $base || str_starts_with($path, $base . DIRECTORY_SEPARATOR);
    }
}
