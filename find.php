<?php
$map = require 'vendor/composer/autoload_classmap.php';
foreach($map as $c => $p) {
    if(strpos($c, 'Tables\\Actions\\') !== false) echo $c . PHP_EOL;
}
