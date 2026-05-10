<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RemateController;
use App\Http\Controllers\RemateUploadController;
use App\Http\Controllers\DescargaController;
use App\Http\Controllers\MailController;

use App\Mail\TestMailable;
use Illuminate\Support\Facades\Mail;
//use App\Http\Controllers\MailController;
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
   return view('auth.login');
});


//Route::get('/productos', [Livewire\Product\create::class]);
//Route::get('/RemateLibros', [App\Http\Livewire\RemateLibros::class, 'render'])->name('remate');
Route::resource('RemateLibros', RemateController::class);
Route::resource('RemateUpload', RemateUploadController::class);
Route::resource('DescargaLibros', DescargaController::class);

Route::get('buscarStands/{evento_id}', [RemateController::class, 'buscarStands']);
Route::get('buscarEditorialAjax/{correo}', [RemateController::class, 'buscarEditorialAjax']);
Route::get('EditorialRegistradaAjax/{correo}', [RemateController::class, 'EditorialRegistradaAjax']);

//Route::get('/send-email',[MailController::class, 'sendEmail']);
Route::get('/send-email',[MailController::class, 'SendEmailCarpas']);


Route::get('test', function(){
 $correo = new TestMailable;
 Mail::to('dragon89maru@hotmail.com')->send($correo);
return "Mensaje enviado";

});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
//Route::get('/remate', [App\Http\Controllers\RemanteController::class, 'index'])->name('remate');


