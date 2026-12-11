<?php

spl_autoload_register(function (string $className): void {
    $prefix = "App\\";

    if (!str_starts_with($className, $prefix)) {
        return;
    }

    $relativeName = substr($className, strlen($prefix));
    $file = __DIR__ . "/" . str_replace("\\", "/", $relativeName) . ".php";

    if (file_exists($file)) {
        require_once $file;
    }
});
