<?php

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





//Auth::routes();
Auth::routes(['register' => false]);

/*Route::get('/', function () {
    return view('home');
});*/
//Route::get('crear_usuario_cliente','HomeController@crear_usuario_cliente');
Route::post('guardar_usuario_cliente','HomeController@guardar_usuario_cliente');
//Route::post('guardar','HomeController@guardar');
Route::resource('/','HomeController');

Route::post('/crear_prereserva','ReservaController@crear_prereserva');



Route::group(['middleware' => ['auth']], function(){
    
    Route::get('/home','HomeController@home');
    Route::group(['middleware' => ['permission:USUARIO']], function() {
        
        Route::resource('user','UserController');
        Route::resource('role','RoleController');
        Route::resource('permission','PermissionController');
        Route::get('/newbackup','BackupController@backup');
        Route::resource('/backup','BackupController');
    });
    Route::group(['middleware' => ['permission:INMUEBLE']], function() {
        Route::resource('tipo_inmueble','Tipo_InmuebleController');
        Route::resource('modalidad_pago','Modalidad_PagoController');
        Route::resource('plan_pago','Plan_PagoController');
        Route::resource('modalidad_plan_pago','Modalidad_Plan_PagoController');
        Route::resource('tipo_inmueble_modalidad_pago','Tipo_Inmueble_Modalidad_PagoController');
        Route::get('verificar_inmueble/{id}','InmuebleController@verificar_inmueble');
        Route::resource('inmueble','InmuebleController');
        Route::get('/compra/{id}','CompraController@crear');
        Route::get('/mod_plan_pago/{id}','CompraController@mod_plan_pago');
        Route::get('/mod_plan_pago_/{id}','CompraController@mod_plan_pago_');
        Route::resource('compra','CompraController');
        Route::get('/reserva/{id}','ReservaController@crear');
        Route::resource('reserva','ReservaController');
        
    });
    Route::group(['middleware' => ['permission:CLIENTE']], function() {
    Route::resource('cliente','ClienteController');
    Route::get('crear_saldo/{id}/{max}','SaldoController@crear');
    Route::resource('saldo','SaldoController');
    });
    
    //Route::post('/calcelarprereserva','ReservaController@cancelar_prereserva');
    Route::group(['middleware' => ['permission:REPORTES']], function() {
        Route::post('/reporte/pdf','ReportesController@pdf');
        Route::get('/reporte/pago/{id}','ReportesController@reporte_pago');
        Route::resource('reporte','ReportesController');
    });
    
    
   


});








