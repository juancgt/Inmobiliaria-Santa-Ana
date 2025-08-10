@extends('layouts.main')
<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>-->
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDxiW_YMF7Z8gUhUJaJoHBn59JYiIkefiA&libraries=places"
  type="text/javascript"></script>
  
  
  <style>
      #map{
          width:100%;
          height:300px;
      }
  </style>
@section('content')
<section class="content-header">
    <h1>
    {{$title}}
    <small>vista previa</small>
    </h1>
    <ol class="breadcrumb">
    <li><a href="{{ route($path_controller.'.index') }}"><i class="fa fa-th-list"></i> Inicio</a></li>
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
                {!! Form::open(['route' => [$path_controller.'.update',$id],'method' => 'PATCH','class'=>'form-horizontal confirm','role'=>'form','enctype'=>'multipart/form-data']) !!}
                    <input type="hidden" id="csrf_token" name="_token" value="{{ csrf_token() }}">
                    <div class="box-body">
                        <div class="form-group{{ $errors->has('nombre') ? ' has-error' : '' }}">
                            <label for="nombre" class="col-md-4 control-label">* NOMBRE :</label>

                            <div class="col-md-6">
                                <input id="nombre" type="text" class="form-control upper" name="nombre" value="{{ $datos->nombre }}" autocomplete="off" autofocus>

                                @if ($errors->has('nombre'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('nombre') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('descripcion') ? ' has-error' : '' }}">
                            <label for="descripcion" class="col-md-4 control-label">DESCRIPCION :</label>

                            <div class="col-md-6">
                                <textarea id="descripcion" rows="6" class="form-control upper" name="descripcion" autofocus>{{ $datos->descripcion }}</textarea>
                                @if ($errors->has('descripcion'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('descripcion') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('tipo_inmueble') ? ' has-error' : '' }}">
                            <label for="tipo_inmueble" class="col-md-4 control-label">TIPO INMUEBLE :</label>

                            <div class="col-md-6">
                                <select class="form-control selectpicker" name="tipo_inmueble" id="tipo_inmueble" data-live-search="true">
                                    
                                    @foreach($tipo_inmueble as $key=>$item)
                                        @if($datos->id_tipo_inmueble==$item->id)
                                        <option value="{{$item->id}}" selected>{{$item->nombre}}</option>
                                        @else
                                        <option value="{{$item->id}}">{{$item->nombre}}</option>
                                        @endif
                                    @endforeach
                                </select>
                                @if ($errors->has('tipo_inmueble'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('tipo_inmueble') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>       
                        <div class="form-group{{ $errors->has('publicidad') ? ' has-error' : '' }}">
                            <label for="publicidad" class="col-md-4 control-label">* PARA PUBLICIDAD :</label>

                            <div class="col-md-6">
                                <select class="form-control selectpicker" name="publicidad" id="publicidad" data-live-search="true">

                                    @if($datos->publicidad=='SI')
                                    <option value="SI" selected>SI</option>
                                    <option value="NO">NO</option>
                                    @else
                                    <option value="SI">SI</option>
                                    <option value="NO" selected>NO</option>
                                    @endif
                                    
                                </select>
                                @if ($errors->has('publicidad'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('publicidad') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div> 
                        <div class="form-group{{ $errors->has('tipo_oferta') ? ' has-error' : '' }}">
                            <label for="tipo_oferta" class="col-md-4 control-label">* TIPO DE OFERTA :</label>

                            <div class="col-md-6">
                                <select class="form-control selectpicker" name="tipo_oferta" id="tipo_oferta" data-live-search="true">
                                    @if($datos->tipo_oferta=='VENTA')
                                    
                                    <option value="VENTA" selected>VENTA</option>
                                    <option value="ALQUILER">ALQUILER</option>
                                    <option value="ANTICRETICO">ANTICRETICO</option>
                                    @elseif($datos->tipo_oferta=='ALQUILER')
                                    
                                    <option value="VENTA">VENTA</option>
                                    <option value="ALQUILER" selected>ALQUILER</option>
                                    <option value="ANTICRETICO">ANTICRETICO</option>
                                    @elseif($datos->tipo_oferta=='ANTICRETICO')
                                    
                                    <option value="VENTA">VENTA</option>
                                    <option value="ALQUILER">ALQUILER</option>
                                    <option value="ANTICRETICO" selected>ANTICRETICO</option>
                                    @endif
                                </select>
                                @if ($errors->has('tipo_oferta'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('tipo_oferta') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>  
                        <div class="col-md-4">
                        
                        </div> 
                        <div class="col-md-6">
                        <label for="precio" class="">El caso de alquiler el precio sera mensual</label> 
                        </div> 
                              
                        <div class="form-group{{ $errors->has('precio') ? ' has-error' : '' }}">
                            <label for="precio" class="col-md-4 control-label">* PRECIO DE VENTA BS :</label>

                            <div class="col-md-6">

                                @foreach($datos->precio as $p)
                            	    @if($p->estado=='habilitado')
                                    <input id="precio" type="text" class="form-control upper" name="precio" value="{{ $p->precio_venta }}" autocomplete="off" autofocus>
                                        @break
                                    @endif
                                @endforeach
                                @if ($errors->has('precio'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('precio') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('direccion') ? ' has-error' : '' }}">
                            <label for="direccion" class="col-md-4 control-label">* DIRECCION :</label>

                            <div class="col-md-6">
                                <input id="direccion" type="text" class="form-control upper" name="direccion" value="{{ $datos->ubicacion->direccion }}" autocomplete="off" autofocus>

                                @if ($errors->has('direccion'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('direccion') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('ubicacion') ? ' has-error' : '' }}">
                            <label for="ubicacion" class="col-md-4 control-label">* UBICACION:</label>

                            <div class="col-md-6">
                                <input id="buscar" type="text" class="form-control" name="ubicacion" value="{{ $datos->ubicacion->ubicacion }}" autocomplete="off" autofocus>
                                

                                @if ($errors->has('ubicacion'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('ubicacion') }}</strong>
                                    </span>
                                @endif
                                
                            </div>
                            
                        </div>
                        <div class="form-group{{ $errors->has('latitud') ? ' has-error' : '' }}">
                            <label for="latitud" class="col-md-4 control-label">* LATITUD:</label>

                            <div class="col-md-6">
                                <input id="latitud" type="text" class="form-control upper" name="latitud" value="{{ $datos->ubicacion->latitud }}" autocomplete="off" readonly="readonly">
                                

                                @if ($errors->has('latitud'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('latitud') }}</strong>
                                    </span>
                                @endif
                                
                            </div>
                            
                        </div>

                        <div class="form-group{{ $errors->has('longitud') ? ' has-error' : '' }}">
                            <label for="longitud" class="col-md-4 control-label">LONGITUD :</label>

                            <div class="col-md-6">
                                <input id="longitud" type="text" class="form-control upper" name="longitud" value="{{ $datos->ubicacion->longitud }}" autocomplete="off" readonly="readonly">
                                

                                @if ($errors->has('longitud'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('longitud') }}</strong>
                                    </span>
                                @endif
                                <br>
                                <div id="map"></div>
                            </div>
                            
                        </div>
                        
                        <div class="form-group{{ $errors->has('fotos') ? ' has-error' : '' }}">
                            <label for="fotos" class="col-md-4 control-label">FOTOS :</label>

                            <div class="col-md-6">
                                <input id="fotos" type="file" class="form-control" name="fotos[]" multiple>

                                @if ($errors->has('fotos'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('fotos') }}</strong>
                                    </span>
                                @endif
                                <div id="img">
                                    <output id="list"></output>
                                </div>
                            </div>
                            
                        </div>

                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-4">
                                <button type="submit" class="btn btn-primary">
                                    Guardar
                                </button>
                                <a href="{{ route($path_controller.'.index') }}" class="btn btn-danger pull-right">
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
    $(document).ready(function () {
        var latitud=document.getElementById("latitud").value;
        var longitud=document.getElementById("longitud").value;
        map = new google.maps.Map(document.getElementById('map'), {
        center: {
            lat:parseFloat(latitud), 
            lng:parseFloat(longitud)
        },
        zoom: 17
        });
        var marker = new google.maps.Marker({
            position:{
                lat:parseFloat(latitud), 
                lng:parseFloat(longitud)
            },
            map:map,
            draggable:true
        });
        var searchBox = new google.maps.places.SearchBox(document.getElementById('buscar'));
        google.maps.event.addListener(searchBox,'places_changed',function(){
            var places = searchBox.getPlaces();
            var bounds = new google.maps.LatLngBounds();
            var i, place;
            for(i=0;place=places[i];i++)
            {
                bounds.extend(place.geometry.location);
                marker.setPosition(place.geometry.location);
            }
            map.fitBounds(bounds);
            map.setZoom(17);
        });
        google.maps.event.addListener(marker,'position_changed',function(){
            var lat=marker.getPosition().lat();
            var lng=marker.getPosition().lng();
            $('#lat').val(lat);
            $('#lng').val(lng);
        });
    });




    /*fle input */
    // Tipos de archivos admitidos por su extensión
    //var tipos = ['docx','xlsx','pptx','pdf','mp3'];
    var tipos = ['jpg','png','gif'];
    // Contadores de archivos subidos por tipo
        //var contadores=[0,0,0,0];
        var contadores=[0];
    // Reinicia los contadores de tipos subidos
        var reset_contadores = function() {
            for(var i=0; i<tipos.length;i++) {
                    contadores[i]=0;
            }
        };
    // Incrementa el contador de tipo según la extensión del archivo subido	
        var contadores_tipos = function(archivo) {
            for(var i=0; i<tipos.length;i++) {
                if(archivo.indexOf(tipos[i])!=-1) {
                    contadores[i]+=1;
                    break;	
                }
            }
        };
    // Inicializamos el plugin fileinput:
    //		traducción al español
    //		script para procesar las peticiones de subida
    //		desactivar la subida asíncrona
    //		máximo de ficheros que se pueden seleccionar	
    //		Tamaño máximo en Kb de los ficheros que se pueden seleccionar
    //		no mostrar los errores de tipo de archivo (cuando el usuario selecciona un archivo no permitido)
    //		tipos de archivos permitidos por su extensión (array definido al principio del script)
        $('#file-es').fileinput({
            language: 'es',
            uploadUrl: '/inmueble',
            uploadAsync: false,
            uploadExtraData:{'_token':$('#csrf_token').val(),'id':$('#_id').val()},
            maxFileCount: 4,
            maxFileSize: 999999999,
            removeFromPreviewOnError: true,
            allowedFileExtensions : tipos
        });
    // Evento filecleared del plugin que se ejecuta cuando pulsamos el botón 'Quitar'
    //		Vaciamos y ocultamos el div de alerta
        $('#file-es').on('filecleared', function(event) {
            $('div.alert').empty();
            $('div.alert').hide();		
        });
    // Evento filebatchuploadsuccess del plugin que se ejecuta cuando se han enviado todos los archivos al servidor
    //		Mostramos un resumen del proceso realizado
    //			Carpeta donde se han almacenado y total de archivos movidos
    //			Nombre y tamaño de cada archivo procesado
    //			Totales de archivos por tipo
        $('#file-es').on('filebatchuploadsuccess', function(event, data, previewId, index) {
        var ficheros = data.files;
        var respuesta = data.response;
        var total = data.filescount;
        var mensaje;
        var archivo;
        var total_tipos='';
        
            reset_contadores(); // Resetamos los contadores de tipo de archivo
            // Comenzamos a crear el mensaje que se mostrará en el DIV de alerta
            console.log(data);
            mensaje='<p>'+total+ ' ficheros almacenados en la carpeta: '+respuesta.dirupload+'<br><br>';
            mensaje+='Ficheros procesados:</p><ul>';
            // Procesamos la lista de ficheros para crear las líneas con sus nombres y tamaños
            for(var i=0;i<ficheros.length;i++) {
                if(ficheros[i]!=undefined) {
                    archivo=ficheros[i];				
                    tam=archivo.size / 1024;
                    mensaje+='<li>'+archivo.name+' ('+Math.ceil(tam)+'Kb)'+'</li>';
                    contadores_tipos(archivo.name);
                } 
            };
            
            mensaje+='</ul><br/>';
            // Línea que muestra el total de ficheros por tipo que se han subido
            for(var i=0; i<contadores.length; i++)  total_tipos+='('+contadores[i]+') '+tipos[i]+', ';
            // Apaño para eliminar la coma y el espacio (, ) que se queda en el último procesado
            total_tipos=total_tipos.substr(0,total_tipos.length-2);
            mensaje+='<p>'+total_tipos+'</p>';
            // Si el total de archivos indicados por el plugin coincide con el total que hemos recibido en la respuesta del script PHP
            // mostramos mensaje de proceso correcto
            if(respuesta.total==total) mensaje+='<p>Coinciden con el total de archivos procesados en el servidor.</p>';
            else mensaje+='<p>No coinciden los archivos enviados con el total de archivos procesados en el servidor.</p>';
            // Una vez creado todo el mensaje lo cargamos en el DIV de alerta y lo mostramos
            $('div.alert').html(mensaje);
            $('div.alert').show();
            

            
        });
    // Ocultamos el div de alerta donde se muestra un resumen del proceso
	$('div.alert').hide();
	/*end file input */
</script>
@endpush
