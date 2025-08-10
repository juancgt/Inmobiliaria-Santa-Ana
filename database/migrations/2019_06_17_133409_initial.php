<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class Initial extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create('tipo_inmueble',function(Blueprint $table){
            $table->increments('id');
            $table->string('nombre')->unique();
            $table->string('descripcion')->nullable();
            $table->string('estado')->default("habilitado");
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();
            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');

        });
        Schema::create('modalidad_pago',function(Blueprint $table){
            $table->increments('id');
            //$table->integer('id_tipo_inmueble')->unsigned();
            $table->string('nombre')->unique();
            $table->string('descripcion')->nullable();
            $table->string('estado')->default("habilitado");
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();
            /*$table->foreign('id_tipo_inmueble')->references('id')->on('tipo_inmueble')
                ->onUpdate('cascade')->onDelete('cascade');*/
            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');

        });
        Schema::create('tipo_inmueble_modalidad_pago',function(Blueprint $table){
            $table->increments('id');
            $table->integer('id_tipo_inmueble')->unsigned();
            $table->integer('id_modalidad_pago')->unsigned();
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();
            $table->foreign('id_tipo_inmueble')->references('id')->on('tipo_inmueble')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_modalidad_pago')->references('id')->on('modalidad_pago')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });
        Schema::create('plan_pago',function(Blueprint $table){
            $table->increments('id');
            //$table->integer('id_modalidad_pago')->unsigned();
            $table->string('nombre')->unique();
            $table->string('descripcion')->nullable();
            $table->integer('descuento')->default(0);
            $table->integer('interes')->default(0);
            $table->integer('tiempo')->default(0);
            $table->integer('cuota_inicial')->default(0);
            $table->string('estado')->default("habilitado");
            $table->integer('id_usuario')->unsigned();  
            $table->timestamps();
            /*$table->foreign('id_modalidad_pago')->references('id')->on('modalidad_pago')
                ->onUpdate('cascade')->onDelete('cascade');*/
            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');

        });
        Schema::create('modalidad_plan_pago',function(Blueprint $table){
            $table->increments('id');
            $table->integer('id_modalidad_pago')->unsigned();
            $table->integer('id_plan_pago')->unsigned();
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();
            $table->foreign('id_modalidad_pago')->references('id')->on('modalidad_pago')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_plan_pago')->references('id')->on('plan_pago')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });
        

        Schema::create('ubicacion',function(Blueprint $table){
            $table->increments('id');
            $table->string('ubicacion')->default("Potosí, Bolivia");
            $table->string('direccion')->nullable();
            $table->decimal('latitud',60,30);
            $table->decimal('longitud',60,30);
            $table->string('estado')->default("habilitado");
            $table->timestamps();
        });
        Schema::create('inmueble',function(Blueprint $table){
            $table->increments('id');
            $table->integer('id_tipo_inmueble')->unsigned();
            $table->integer('id_ubicacion')->unsigned();
            $table->string('tipo_oferta')->nullable();
            $table->string('publicidad')->nullable();
            //$table->integer('id_precio')->unsigned();
            $table->string('nombre')->nullable();
            $table->string('descripcion')->nullable();
            $table->string('estado')->default("habilitado");
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();
            $table->foreign('id_tipo_inmueble')->references('id')->on('tipo_inmueble')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_ubicacion')->references('id')->on('ubicacion')
                ->onUpdate('cascade')->onDelete('cascade');
            /*$table->foreign('id_precio')->references('id')->on('precio')
                ->onUpdate('cascade')->onDelete('cascade');*/
            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');

        });
        schema::create('archivo',function(Blueprint $table){
            $table->increments('id');
            $table->binary('archivo')->nullable();
            $table->integer('id_inmueble')->unsigned();
            $table->string('estado')->default("habilitado");
            $table->integer('id_usuario')->unsigned();
            $table->foreign('id_inmueble')->references('id')->on('inmueble')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('precio',function(Blueprint $table){
            $table->increments('id');
            $table->float('precio_venta')->default(0);
            $table->integer('id_inmueble')->unsigned();
            $table->integer('id_usuario')->unsigned();
            $table->string('estado')->default("habilitado");
            $table->timestamps();
            $table->foreign('id_inmueble')->references('id')->on('inmueble')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('cliente', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombres');
            $table->string('apellidos');
            $table->string('ci');
            $table->string('direccion')->nullable();
            $table->string('telefono')->nullable();
            $table->string('correo')->unique()->nullable();
            $table->string('estado')->default("habilitado");
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();
            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });
        Schema::create('compra', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_precio')->unsigned();
            $table->integer('id_modalidad_plan_pago')->unsigned();
            $table->integer('id_cliente')->unsigned();
            $table->string('estado')->default("habilitado");
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();
            $table->foreign('id_precio')->references('id')->on('precio')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_modalidad_plan_pago')->references('id')->on('modalidad_plan_pago')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_cliente')->references('id')->on('cliente')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });
        Schema::create('saldo', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_compra')->unsigned();
            $table->float('saldo')->unsigned();
            $table->binary('foto')->nullable();
            $table->string('estado')->default("habilitado");
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();
            $table->foreign('id_compra')->references('id')->on('compra')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('reserva', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_inmueble')->unsigned();
            $table->integer('id_cliente')->unsigned();
            $table->integer('monto')->default(0);
            $table->date('fecha_limite');
            $table->string('estado')->default("habilitado");
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();
            $table->foreign('id_inmueble')->references('id')->on('inmueble')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_cliente')->references('id')->on('cliente')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });
        

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tipo_inmueble');
        Schema::dropIfExists('modalidad_pago');
        Schema::dropIfExists('archivo');
        Schema::dropIfExists('inmueble');
        Schema::dropIfExists('plan_pago');
        Schema::dropIfExists('ubicacion');
        Schema::dropIfExists('precio');
        Schema::dropIfExists('tipo_inmueble_modalidad_pago');
        Schema::dropIfExists('modalidad_plan_pago');
        Schema::dropIfExists('cliente');
        Schema::dropIfExists('compra');
        Schema::dropIfExists('saldo');
        Schema::dropIfExists('reserva');
        
    }
}


