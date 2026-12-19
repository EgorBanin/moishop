<?php declare(strict_types=1);

namespace app;

class Router
{
    public function __construct(
        private array $patterns,
    ) {
    }

    public function route(string $locator): Route
    {
        foreach ($this->patterns as $pattern => $template) {
            if (preg_match($pattern, $locator, $matches) !== 1) {
                continue;
            }

            $params = array_filter($matches, is_string(...), ARRAY_FILTER_USE_KEY);
            $replacements = [];
            foreach ($params as $name => $value) {
                $replacements['{' . $name . '}'] = $value;
            }

            return new Route(strtr($template, $replacements), $params);
        }

        throw new Exception('Route not found', Exception::CODE_ROUTE_NOT_FOUND);
    }
}
