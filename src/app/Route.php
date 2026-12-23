<?php declare(strict_types=1);

namespace app;

class Route
{
    private function __construct(
        private string $template,
        private array $access,
    ) {
    }

    public static function template(string $template): self
    {
        return new self($template, []);
    }

    public function access(array $access): self
    {
        $this->access = $access;

        return $this;
    }

    public function handlerId(array $replacements): string
    {
        return strtr($this->template, $replacements);
    }
}
