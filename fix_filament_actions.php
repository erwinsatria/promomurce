<?php
$dir = __DIR__ . '/app/Filament/Resources';
$files = glob($dir . '/*.php');
foreach ($files as $file) {
    $c = file_get_contents($file);
    $c = str_replace('Tables\\Actions\\', '\\Filament\\Actions\\', $c);
    file_put_contents($file, $c);
}
echo "Done.";
