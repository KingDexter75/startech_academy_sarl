<?php

class Autoloader
{
    public static function register(): void
    {
        spl_autoload_register(
            function ($class) {
                $file = __DIR__ . DIRECTORY_SEPARATOR . $class . ".php";
                if (is_readable($file)) {
                    require $file;
                }
            }
        );
    }
}
