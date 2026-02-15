<?php

namespace Meum\Request;

class RequestMaker
{
    public static function make(): AbstractRequest
    {
        if (php_sapi_name() === 'cli') {
            return self::createCliRequest();
        }

        return self::createWebRequest();
    }

    private static function createWebRequest(): WebRequest
    {
        $path = $_SERVER['REQUEST_URI'] ?? '/';
        
        // Remove query string from path
        if (($pos = strpos($path, '?')) !== false) {
            $path = substr($path, 0, $pos);
        }

        return new WebRequest(
            path: $path,
            get: $_GET ?? [],
            post: $_POST ?? [],
            cookies: $_COOKIE ?? [],
        );
    }

    private static function createCliRequest(): CliRequest
    {
        global $argv;
        
        $rawArguments = $argv ?? [];
        
        // Remove script name from arguments
        array_shift($rawArguments);

        $arguments = [];
        $flags = '';
        $params = [];

        foreach ($rawArguments as $arg) {
            if (str_starts_with($arg, '--')) {
                // Long option: --key=value
                $arg = substr($arg, 2);
                if (($pos = strpos($arg, '=')) !== false) {
                    $key = substr($arg, 0, $pos);
                    $value = substr($arg, $pos + 1);
                    $params[$key] = $value;
                } else {
                    $params[$arg] = true;
                }
            } elseif (str_starts_with($arg, '-')) {
                // Short flags: -f or -dfk
                $flags .= substr($arg, 1);
            } else {
                // Regular argument
                $arguments[] = $arg;
            }
        }

        return new CliRequest(
            arguments: $arguments,
            flags: $flags,
            params: $params,
        );
    }
}
