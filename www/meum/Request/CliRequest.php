<?php

namespace Meum\Request;

class CliRequest extends AbstractRequest
{
    public function __construct(
        private array $arguments = [],
        private string $flags = '',
        private array $params = [],
    ) {
    }

    public function getArguments(): array
    {
        return $this->arguments;
    }

    public function getArgument(int $index, mixed $default = null): mixed
    {
        return $this->arguments[$index] ?? $default;
    }

    public function getFlags(): string
    {
        return $this->flags;
    }

    public function hasFlag(string $flag): bool
    {
        return str_contains($this->flags, $flag);
    }

    public function getParams(): array
    {
        return $this->params;
    }

    public function getParam(string $key, mixed $default = null): mixed
    {
        return $this->params[$key] ?? $default;
    }
}
