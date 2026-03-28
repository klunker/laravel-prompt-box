<?php

require __DIR__.'/vendor/autoload.php';

use function Laravel\Prompts\box;

box(
    message: "Route cache .......... cleared\nConfig cache ......... cleared\nView cache ........... cleared",
    title: 'Standalone Box Package',
    footer: 'Installed via Composer',
    color: 'blue',
    info: 'v1.0',
);

echo "\nDone!\n";
