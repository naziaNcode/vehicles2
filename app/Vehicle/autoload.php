<?php
spl_autoload_register(function ($class) {
    // Convert namespace to folder structure
    $classPath = str_replace("\\", "/", $class);

    // Full path to the class file
    $file = __DIR__ . "/" . basename($classPath) . ".php";

    if (file_exists($file)) {
        require_once $file;
    }
});
