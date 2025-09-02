<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::get('/productos','ProductosController@index')->name('productos.index');
Route::get('/mails/create', 'MailsController@create')->name('mails.create');
Route::post('/mails','MailsController@enviar_email')->name('mails.enviar_email');
Route::post('/productos/no_encontrado','Productos@no_encontrado')->name('productos.no_encontrado');
Route::post('import-list-excel','ProductosController@importExcel')->name('productos.import.excel');