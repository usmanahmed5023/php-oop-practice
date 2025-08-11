<?php
spl_autoload_register(function($className){
    $parts = explode("\\", $className);
    $classOnly = end($parts);

    $file = $classOnly . '.php';
    if(file_exists($file)){
        require $file;
    } else {
        echo "File not found: $file<br>";
    }
});


?>