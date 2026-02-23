<?php

function registerAutoloader(string $appPath, string $namespace = 'App'): void
{
    $namespace = trim($namespace, '\\');

    spl_autoload_register(function ($class) use ($appPath, $namespace) {
        $prefixes = [
            'Meum\\' => __DIR__,
            'Test\\' => dirname(__DIR__) . '/test',
            $namespace . '\\' => rtrim($appPath, '/'),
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
