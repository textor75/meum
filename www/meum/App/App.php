<?php

namespace Meum\App;

use Meum\Config\ConfigFactory;
use Meum\Exception\MeumException;
use Meum\ORM\DB;
use Meum\Request\AbstractRequest;

class App
{
    private static array $stack = [];

    public static function run(?AbstractRequest $request = null, string $configFactory = ConfigFactory::class): void
    {
        $app = new Application($configFactory);
        self::$stack[] = $app;
        
        try {
            $app->run($request);
        } finally {
            array_pop(self::$stack);
        }
    }

    public static function DB(): DB
    {
        return self::get()->db();
    }

    public static function get(): Application
    {
        if (empty(self::$stack)) {
            throw new MeumException('Application is not running');
        }

        return end(self::$stack);
    }

    public function __invoke(): Application
    {
        return self::get();
    }
}
