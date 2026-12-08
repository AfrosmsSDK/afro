<?php

declare(strict_types=1);

use Symfony\Component\VarDumper\VarDumper;

if (!function_exists('dd')) {
    /**
     * Dump variables and terminate execution.
     *
     * @param mixed ...$vars
     */
    function dd(mixed ...$vars): never
    {
        foreach ($vars as $var) {
            if (class_exists(VarDumper::class)) {
                VarDumper::dump($var);
            } else {
                var_dump($var);
            }
        }

        exit(1);
    }
}

if (!function_exists('d')) {
    /**
     * Dump variables without terminating execution.
     *
     * @param mixed ...$vars
     */
    function d(mixed ...$vars): void
    {
        echo "<pre style='background-color: #f5f5f5; padding: 10px; border: 1px solid #ccc;'>";

        foreach ($vars as $var) {
            var_dump($var);
        }

        echo "</pre>";
    }
}
