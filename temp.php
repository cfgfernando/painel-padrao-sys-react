<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
echo json_encode(\App\Models\PortalMenu::all()->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
