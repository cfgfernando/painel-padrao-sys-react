<?php

/**
 * Laravel - Root Front Controller para suporte a subpastas no Laragon/Apache.
 */

define('LARAVEL_START', microtime(true));

// Modo de Manutenção
if (file_exists($maintenance = __DIR__.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Autoload do Composer
require __DIR__.'/vendor/autoload.php';

// Carrega o Bootstrap da Aplicação Laravel
/** @var \Illuminate\Foundation\Application $app */
$app = require_once __DIR__.'/bootstrap/app.php';

$app->handleRequest(\Illuminate\Http\Request::capture());
