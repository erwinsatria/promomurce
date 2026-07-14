<?php

$files = glob(__DIR__ . '/app/Filament/Resources/*Resource.php');
foreach ($files as $file) {
    $c = file_get_contents($file);
    
    // Fix action namespaces
    $c = str_replace('\\Filament\\Actions\\EditAction::make()', 'Tables\\Actions\\EditAction::make()', $c);
    $c = str_replace('\\Filament\\Actions\\DeleteAction::make()', 'Tables\\Actions\\DeleteAction::make()', $c);
    $c = str_replace('\\Filament\\Actions\\BulkActionGroup::make', 'Tables\\Actions\\BulkActionGroup::make', $c);
    $c = str_replace('\\Filament\\Actions\\DeleteBulkAction::make()', 'Tables\\Actions\\DeleteBulkAction::make()', $c);
    
    // Remove create and edit pages to make it a simple modal resource
    $c = preg_replace('/\'create\' => Pages\\\Create.*?::route\(\'\/create\'\),\s*/', '', $c);
    $c = preg_replace('/\'edit\' => Pages\\\Edit.*?::route\(\'\/\{record\}\/edit\'\),\s*/', '', $c);
    
    file_put_contents($file, $c);
}

echo "Done.";
