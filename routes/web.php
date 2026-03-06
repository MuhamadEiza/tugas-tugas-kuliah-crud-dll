<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ModelController;

Route::get('/', [ModelController::class, 'welcome']);
Route::get('/home', [ModelController::class, 'home']);


Route::get('/laptop/{locale?}', [ModelController::class, 'laptop']);
Route::get('/createlaptop/{locale?}', [ModelController::class, 'createlaptop']);
Route::post('/savelaptop/{locale?}', [ModelController::class, 'savelaptop']);

Route::post('/dellaptop/{id}', [ModelController::class, 'dellaptop'])
    ->name('hapuslaptop');
Route::get('/editlaptop/{id}', [ModelController::class, 'editlaptop'])
    ->name('ubahlaptop');
Route::post('/updatelaptop/{id}', [ModelController::class, 'updatelaptop'])
    ->name('modiflaptop');


Route::get('/detillaptop/{locale?}', [ModelController::class, 'detillaptop']);
Route::get('/createdetillaptop/{locale?}', [ModelController::class, 'createdetillaptop']);
Route::post('/savedetillaptop/{locale?}', [ModelController::class, 'savedetillaptop']);

Route::post('/deldetillaptop/{id}', [ModelController::class, 'deldetillaptop'])
    ->name('hapusdetillaptop');
Route::get('/editdetillaptop/{id}', [ModelController::class, 'editdetillaptop'])
    ->name('ubahdetillaptop');
Route::post('/updatedetillaptop/{id}', [ModelController::class, 'updatedetillaptop'])
    ->name('modifdetillaptop');


Route::get('/pelanggan/{locale?}', [ModelController::class, 'pelanggan']);
Route::get('/createpelanggan/{locale?}', [ModelController::class, 'createpelanggan']);
Route::post('/savepelanggan/{locale?}', [ModelController::class, 'savepelanggan']);

Route::post('/delpelanggan/{id}', [ModelController::class, 'delpelanggan'])
    ->name('hapuspelanggan');
Route::get('/editpelanggan/{id}', [ModelController::class, 'editpelanggan'])
    ->name('ubahpelanggan');
Route::post('/updatepelanggan/{id}', [ModelController::class, 'updatepelanggan'])
    ->name('modifpelanggan');


Route::get('/penjualan/{locale?}', [ModelController::class, 'penjualan']);
Route::get('/createpenjualan/{locale?}', [ModelController::class, 'createpenjualan']);
Route::post('/savepenjualan/{locale?}', [ModelController::class, 'savepenjualan'])
    ->name('savepenjualan');

Route::post('/delpenjualan/{id}', [ModelController::class, 'delpenjualan'])
    ->name('hapuspenjualan');
Route::get('/editpenjualan/{id}', [ModelController::class, 'editpenjualan'])
    ->name('ubahpenjualan');
Route::post('/updatepenjualan/{id}', [ModelController::class, 'updatepenjualan'])
    ->name('modifpenjualan');


Route::get('/detilpenjualan/{locale?}', [ModelController::class, 'detilpenjualan']);
Route::get('/createdetilpenjualan/{locale?}', [ModelController::class, 'createdetilpenjualan']);
Route::post('/savedetilpenjualan/{locale?}', [ModelController::class, 'savedetilpenjualan'])
    ->name('savedetilpenjualan');

Route::post('/deldetilpenjualan/{id}', [ModelController::class, 'deldetilpenjualan'])
    ->name('hapusdetilpenjualan');
Route::get('/editdetilpenjualan/{id}', [ModelController::class, 'editdetilpenjualan'])
    ->name('ubahdetilpenjualan');
Route::post('/updatedetilpenjualan/{id}', [ModelController::class, 'updatedetilpenjualan'])
    ->name('modifdetilpenjualan');


Route::get('/retur/{locale?}', [ModelController::class, 'retur']);
Route::get('/createretur/{locale?}', [ModelController::class, 'createretur']);
Route::post('/saveretur/{locale?}', [ModelController::class, 'saveretur']);

Route::post('/delretur/{id}', [ModelController::class, 'delretur'])
    ->name('hapusretur');
Route::get('/editretur/{id}', [ModelController::class, 'editretur'])
    ->name('ubahretur');
Route::post('/updateretur/{id}', [ModelController::class, 'updateretur'])
    ->name('modifretur');


Route::get('/lap1', [ModelController::class, 'lap1']);
Route::get('/lap2', [ModelController::class, 'lap2']);
Route::get('/lap3', [ModelController::class, 'lap3']);
Route::get('/lap4', [ModelController::class, 'lap4']);
Route::get('/lap5', [ModelController::class, 'lap5']);
