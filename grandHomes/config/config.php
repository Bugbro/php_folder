<?php
session_start();
require_once __DIR__.'/constants.php';
require_once __DIR__.'/database.php';
spl_autoload_register(function($class){
    $paths = [
        CONTROLLER_PATH.'/'.$class.'.php',
        MODEL_PATH.'/'.$class.'.php',
        HELPER_PATH.'/'.$class.'.php'
    ];
    foreach($paths as $file){
        if(file_exists($file)){ require_once $file; }
    }
});
