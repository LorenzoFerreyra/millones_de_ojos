<?php
$api = app('Dingo\Api\Routing\Router');

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/

Route::get('/', function () {
    return 'MILLONES DE OJOS, ESTA VIVO!';
});
//Route::post('/perfil', '\App\Http\Controllers\InicioController@show');
//Route::get('/temas', '\App\Http\Controllers\TemaController@index');
//
//Route::get('/proyectos/temas/{idTema}', '\App\Http\Controllers\Partials\ProyectoController@index');

$api->version(['v1'], function ($api) {
    $api->group(['middleware' => 'cors'], function ($api) {
        // Endpoints registered here will have the "foo" middleware applied.
    $api->post('login', 'App\Http\Controllers\LegacyAuthController@login');
        $api->get('categorias', 'App\Http\Controllers\CategoriaController@index',['only' => ['index']]);
        $api->resource('usuarios.politicos', 'App\Http\Controllers\UsuarioPoliticoController',['only' => ['index']]);
//        $api->get('temas', 'App\Http\Controllers\TemaController@index');
        $api->get('proyectos', 'App\Http\Controllers\ProyectoController@index',['only' => ['index']]);
        $api->resource('voto', 'App\Http\Controllers\VotoController',['only' => ['store']]);
    });
});