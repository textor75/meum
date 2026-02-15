<?php

function registerAutoloader(string $appPath): void
{
    spl_autoload_register(function ($class) use ($appPath) {
        $prefixes = [
            'Meum\\' => __DIR__,
            'Test\\' => dirname(__DIR__) . '/test',
            'App\\' => rtrim($appPath, '/'),
        ];

        foreach ($prefixes as $prefix => $baseDir) {
            $len = strlen($prefix);
            if (strncmp($prefix, $class, $len) !== 0) {
                continue;
            }

            $relativeClass = substr($class, $len);
            $file = $baseDir . '/' . str_replace('\\', '/', $relativeClass) . '.php';

            if (file_exists($file)) {
                require $file;
                return;
            }
        }
    });
}
