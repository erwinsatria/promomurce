<?php
$map = require 'vendor/composer/autoload_classmap.php';
foreach($map as $c => $p) {
    if(stripos($c, 'EditAction') !== false) {
        echo $c . PHP_EOL;
    }
}
