<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

$router->post('/luas-lingkaran', function (Illuminate\Http\Request $request) {
    $this->validate($request, [
        'jari_jari' => 'required|numeric'
    ]);

    $r = $request->jari_jari;
    $luas = 3.14 * $r * $r;

    return response()->json([
        'jari_jari' => $r,
        'luas_lingkaran' => $luas
    ]);
});
