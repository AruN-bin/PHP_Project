<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$GLOBALS['CONFIG'] = json_decode(
    file_get_contents($_SERVER['DOCUMENT_ROOT'] . '/htdocs/db_of_wayen.json'),
    true
);

spl_autoload_register(function ($class) {

    $paths = [

        __DIR__ . "/Include",
        __DIR__ . "/process",
        __DIR__ . "/Include/auth",
        __DIR__ . "/process"
    ];

    foreach ($paths as $path) {

        $file = $path . "/_" . strtolower($class) . ".class.php";

        if (file_exists($file)) {

            require_once $file;

            return;
        }
    }
    throw new Exception("Class {$class} not found");
});
