@extends('layouts.main')

@section('content')
<section class="content-header">
    <h1>
    {{$title}}
    <small>vista previa</small>
    </h1>
    <ol class="breadcrumb">
    <li><a href="{{ route($path_controller.'.index') }}" class="cargar_href"><i class="fa  fa-users"></i> Inicio</a></li>
    <li class="active">Crear</li>
    <!--<li class="active">Data tables</li>-->
    </ol>
</section>
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
            <div class="box box-primary">
                <div class="box-header with-border">
                <h3 class="box-title">Registro</h3>
                </div>
                <!-- /.box-header -->
                {!! Form::open(['route' => $path_controller.'.store', 'method'=> 'POST','class'=> 'form-horizontal confirm','role'=>'form'] ) !!}    
                    <input type="text" name="id_precio" value="{{$precio->id}}" hidden>
                    <div class="box-body">
                        <div class="form-group{{ $errors->has('inmueble') ? ' has-error' : '' }}">
                            <label for="inmueble" class="col-md-4 control-label">INMUEBLE :</label>
                            <div class="col-md-6">
                                <input id="inmueble" type="text" class="form-control upper" name="inmueble" value="{{$precio->inmueble->nombre}}" readonly="readonly">

                                @if ($errors->has('inmueble'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('inmueble') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('precio') ? ' has-error' : '' }}">
                            <label for="precio" class="col-md-4 control-label">PRECIO TOTAL :</label>
                            <div class="col-md-6">
                                <input id="precio" type="text" class="form-control upper" name="precio" value="{{$precio->precio_venta}}" readonly="readonly">

                                @if ($errors->has('precio'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('precio') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('modalidad_de_pago') ? ' has-error' : '' }}">
                            <label for="modalidad_de_pago" class="col-md-4 control-label">* MODALIDAD DE PAGO :</label>

                            <div class="col-md-6">

                                <select class="form-control selectpicker" name="modalidad_de_pago" id="modalidad_de_pago" data-live-search="true">
                                    <option value="">Seleccione</option>
                                    @foreach($precio->inmueble->tipo_inmueble->modalidad_pago as $key=>$item)
                                    <option value="{{$item->id}}">{{$item->nombre}}</option>
                                    @endforeach
                                    
                                </select>
                                <!--<input id="rol" type="text" class="form-control" name="rol" value="{{ old('rol') }}" autofocus>-->

                                @if ($errors->has('modalidad_de_pago'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('modalidad_de_pago') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('plan_de_pago') ? ' has-error' : '' }}">
                            <label for="plan_de_pago" class="col-md-4 control-label">* PLAN DE PAGO :</label>

                            <div class="col-md-6">

                                <select class="form-control selectpicker" name="plan_de_pago" id="plan_de_pago" data-live-search="true">
                                    <option value="">Seleccione</option>
                                </select>
                                <!--<input id="rol" type="text" class="form-control" name="rol" value="{{ old('rol') }}" autofocus>-->

                                @if ($errors->has('plan_de_pago'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('plan_de_pago') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div> 
                        <div class="form-group{{ $errors->has('cliente') ? ' has-error' : '' }}">
                            <label for="cliente" class="col-md-4 control-label">* CLIENTE :</label>

                            <div class="col-md-6">

                                <select class="form-control selectpicker" name="cliente" id="cliente" data-live-search="true">
                                    <option value="">Seleccione</option>
                                    @foreach($cliente as $key=>$item)
                                    <option value="{{$item->id}}">{{$item->apellidos}} {{$item->nombres}} - {{$item->ci}}</option>
                                    @endforeach
                                </select>
                                <!--<input id="rol" type="text" class="form-control" name="rol" value="{{ old('rol') }}" autofocus>-->

                                @if ($errors->has('cliente'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('cliente') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div> 

                        @if($precio->inmueble->publicidad!='NO')
                        <div class="form-group{{ $errors->has('a_cuenta') ? ' has-error' : '' }}">
                            <label for="a_cuenta" class="col-md-4 control-label">A CUENTA $:</label>
                            <div class="col-md-6">
                                <input id="a_cuenta" type="text" class="form-control upper" name="a_cuenta" value="0" autofocus>

                                @if ($errors->has('a_cuenta'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('a_cuenta') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        @else
                        <div class="form-group{{ $errors->has('a_cuenta') ? ' has-error' : '' }}">
                            <label for="a_cuenta" class="col-md-4 control-label">A CUENTA $:</label>
                            <div class="col-md-6">
                                <input id="a_cuenta" type="text" class="form-control upper" name="a_cuenta" value="0" readonly="readonly">

                                @if ($errors->has('a_cuenta'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('a_cuenta') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        @endif
                        <div class="form-group{{ $errors->has('saldo') ? ' has-error' : '' }}" hidden>
                            <label for="saldo" class="col-md-4 control-label">Saldo $:</label>
                            <div class="col-md-6">
                                <input id="saldo" type="text" class="form-control upper" name="saldo" value="{{$precio->precio_venta}}" readonly="readonly">

                                @if ($errors->has('saldo'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('saldo') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        
                        
                    
                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-4">
                                <button type="submit" class="btn btn-primary">
                                    Guardar
                                </button>
                                <a href="{{ url('inmueble/'.$id) }}" class="btn btn-danger pull-right">
                                        Cancelar
                                </a>
                            </div>
                        </div>
                    </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    $(document).on("change","#modalidad_de_pago",function(e){

        
        var id_mod_pago = $(this).val();
        //alert(id_mod_pago);
        
        $.ajax({
            type:"GET",
            url:'/mod_plan_pago/'+id_mod_pago,
            //data:$(this).serialize(),
            success: function(data){
                /*console.log(data);
                console.log('asd');*/
                var option="";
                for(var i=0;i<data.length;i++)
                {
                    console.log(data[i]['id']);
                    option=option+"<option value=''>Seleccione</option><option value='"+data[i]['id']+"'>"+data[i]['nombre']+" | Descuento:"+data[i]['descuento']+"% | Interes:"+data[i]['interes']+"% | Tiempo:"+data[i]['tiempo']+"Días | Cuota inicial:"+data[i]['cuota_inicial']+"%"+"</option>";
                }

                $("#plan_de_pago")
                .html(option)
                .selectpicker('refresh');

                
                //console.log(data[0]["precio_compra"]);
                /*if(data.length > 0){
                    document.getElementById("_precio_compra").value=data[0]["precio_compra"];
                    document.getElementById("_precio_venta").value=data[0]["precio_venta"];
                    document.getElementById("_porcentaje_ganancia").value=data[0]["porcentaje_ganancia"];
                    //alert("asd");
                }
                else{
                    document.getElementById("_precio_compra").value='';
                    document.getElementById("_precio_venta").value='';
                    document.getElementById("_porcentaje_ganancia").value='';
                }*/
            },
            error: function(dataError){
                //$("#articulo").selectpicker("refresh");
                /*var errors = $.parseJSON(dataError.responseText);
                console.log(errors);*/
                
            }
        })
        return false;
    });
    $(document).on("change","#plan_de_pago",function(e){

        
        //return false;     
        var id_plan_pago = $(this).val();
        //alert(id_plan_pago);

        $.ajax({
            type:"GET",
            url:'/mod_plan_pago_/'+id_plan_pago,
            //data:$(this).serialize(),
            
            success: function(data){
                console.log("aquiii");
                console.log(data);
                //var precio=$("#precio").value;
                var precio=document.getElementById("precio").value;
                precio=precio-(parseFloat(precio)*(data['descuento']/100))+(parseFloat(precio)*(data['interes']/100));
                console.log(precio);
                var precio_total=(parseFloat(precio)*(parseFloat(data['cuota_inicial'])/100));
                $("#a_cuenta").val(precio_total);
                $("#precio").val(precio);
                

              

                
                //console.log(data[0]["precio_compra"]);
                /*if(data.length > 0){
                    document.getElementById("_precio_compra").value=data[0]["precio_compra"];
                    document.getElementById("_precio_venta").value=data[0]["precio_venta"];
                    document.getElementById("_porcentaje_ganancia").value=data[0]["porcentaje_ganancia"];
                    //alert("asd");
                }
                else{
                    document.getElementById("_precio_compra").value='';
                    document.getElementById("_precio_venta").value='';
                    document.getElementById("_porcentaje_ganancia").value='';
                }*/
            },
            error: function(dataError){
                //$("#articulo").selectpicker("refresh");
                /*var errors = $.parseJSON(dataError.responseText);
                console.log(errors);*/
                
            }
        })
        return false;
    });



</script>
@endpush
