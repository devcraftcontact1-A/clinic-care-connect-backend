<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Laravel Bootstrap
|--------------------------------------------------------------------------
|
| This bootstraps the Laravel framework and gets it running. It gets passed
| the incoming request and routes it appropriately into the application.
|
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);
