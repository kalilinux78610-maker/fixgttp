<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$req = \Illuminate\Http\Request::create('/dummy', 'POST');
// Use merge so that $req->all() returns it properly! Wait, passing to constructor is also fine, but we will mock a JSON payload.
$req->merge(['title' => 'test controller', 'courses' => [1], 'elements' => []]);

$c = app()->make(Modules\CertificateBuilder\App\Http\Controllers\CertificateBuilderController::class);
$res = $c->saveLayout($req, new Modules\CertificateBuilder\App\Models\CertificateBuilder());
echo $res->getContent();
