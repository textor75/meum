<?php

namespace Meum\App;

use Meum\Request\AbstractRequest;

class App
{
    private static array $stack = [];

    public static function run(?AbstractRequest $request = null): void
    {
        $app = new Application();
        self::$stack[] = $app;
        
        try {
            $app->run($request);
        } finally {
            array_pop(self::$stack);
        }
    }

    public static function get(): ?Application
    {
        return empty(self::$stack) ? null : end(self::$stack);
    }

    public function __invoke(): ?Application
    {
        return self::get();
    }
}
