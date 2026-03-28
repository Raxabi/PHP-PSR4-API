<?php
spl_autoload_register(function ($class) {
    $class = str_replace("\\","/", $class);
    $current_dir = __DIR__ . DIRECTORY_SEPARATOR;
    include $current_dir . "$class.php";
});