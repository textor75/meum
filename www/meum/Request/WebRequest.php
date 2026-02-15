<?php

namespace Meum\Request;

class WebRequest extends AbstractRequest
{
    public function __construct(
        private string $path = '',
        private array $get = [],
        private array $post = [],
        private array $cookies = [],
    ) {
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function getGet(): array
    {
        return $this->get;
    }

    public function getPost(): array
    {
        return $this->post;
    }

    public function getCookies(): array
    {
        return $this->cookies;
    }
}
