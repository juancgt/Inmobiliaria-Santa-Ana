@extends('layouts.main')
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDxiW_YMF7Z8gUhUJaJoHBn59JYiIkefiA&libraries=places"
  type="text/javascript"></script>
  
  
  <style>
      #map{
          width:80%;
          height:300px;
          margin:auto;
      }
  </style>
@section('content')
<section class="content-header">
    <h1>
    {{$title}}
    <small>vista previa</small>
    </h1>
    <ol class="breadcrumb">
    <li><a href="{{ route($path_controller.'.index') }}" class="cargar_href"><i class="fa  fa-users"></i> Inicio</a></li>
    <li class="active">Ver</li>
    <!--<li class="active">Data tables</li>-->
    </ol>
</section>
<section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->

          <div class="box box-primary">
            <div class="box-header">
              <h3 class="box-title">Ver Datos</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body no-padding">
                <input type="text" name="latitud" id="latitud" value="{{$datos->ubicacion->latitud}}" hidden>
                <input type="text" name="longitud" id="longitud" value="{{$datos->ubicacion->longitud}}" hidden>
                <div class="col-md-2">
                </div>
              <div class="col-md-8">
                <table class="table table-condensed">
                  <tr>
                    <td colspan="2">
                  
                    
                    <div class="col-md-2">
                    </div>
                      <div class="col-md-8">
                          <div class="box box-solid">
                              
                              <!-- /.box-header -->
                              @if(sizeof($datos->archivo)>0)
                              <div class="box-body">
                                <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
                                    <ol class="carousel-indicators">
                                    <?php $con=0;?>
                                    @foreach($datos->archivo as $item)
                                        @if($con==0)
                                        <li data-target="#carousel-example-generic" data-slide-to="{{$con++}}" class="active"></li>
                                        @else
                                        <li data-target="#carousel-example-generic" data-slide-to="{{$con++}}" class=""></li>
                                        @endif
                                    @endforeach
                                    </ol>
                                    <div class="carousel-inner">
                                        <?php $con=0;?>
                                        @foreach($datos->archivo as $item)
                                            @if($con++==0)
                                            <div class="item active">
                                                <img src="data:image/jpeg;base64,{{$item->archivo}}" id="myImg" width="500px" height="300px" alt="User Image">

                                                <div class="carousel-caption">
                                                Imagen {{$con}}
                                                </div>
                                            </div>
                                            @else
                                            <div class="item">
                                            <img src="data:image/jpeg;base64,{{$item->archivo}}" width="500px" height="500px"  alt="User Image">

                                                <div class="carousel-caption">
                                                Imagen {{$con}}
                                                </div>
                                            </div>
                                            @endif
                                            
                                        @endforeach
                                        
                                        
                                    </div>
                                    <a class="left carousel-control" href="#carousel-example-generic" data-slide="prev">
                                    <span class="fa fa-angle-left"></span>
                                    </a>
                                    <a class="right carousel-control" href="#carousel-example-generic" data-slide="next">
                                    <span class="fa fa-angle-right"></span>
                                    </a>
                                </div>
                              </div>
                              @endif
                              <!-- /.box-body -->
                          </div>
                      <!-- /.box -->
                      </div>

                    </td>
                  </tr>
                  <tr>
                    <th>NOMBRE: </th>
                    <td>{{$datos->nombre}} </td>
                  </tr>
                  <tr>
                    <th>DESCRIPCION: </th>
                    <td> <p>{{$datos->descripcion}} </p> </td>
                  </tr>
                  <tr>
                    <th>TIPO DE INMUEBLE: </th>
                    <td>{{$datos->tipo_inmueble->nombre}}</td>
                  </tr>
                  <tr>
                    <th>TIPO DE OFERTA: </th>
                    <td>{{$datos->tipo_oferta}}</td>
                  </tr>
                  <tr>
                    <th>PRECIO: </th>
                    <td>
                        @foreach($datos->precio as $item)
                          @if($item->estado==='habilitado')
                              {{$item->precio_venta}}
                          @endif
                        @endforeach
                      </td>
                  </tr>
                  <tr>
                    <th>FECHA DE PUBLICACION: </th>
                    <td>{{$datos->created_at}}</td>
                  </tr>
                  <tr>
                    <th>DIRECCION: </th>
                    <td>{{$datos->ubicacion->direccion}}</td>
                  </tr>
                  <?php 
                    $estado=$model->verificar_inmueble($id);
                  ?>
                  @if($estado!='DISPONIBLE')
                  <tr>
                      <th>ESTADO: </th>
                      <td>{{$estado}}</td>
                  </tr>
                  <?php 
                    $cliente=$model->cliente($id)[0];
                  ?>
                  <tr>
                      <th>CLIENTE: </th>
                      <td>{{$cliente->nombres}} {{$cliente->apellidos}}</td>
                  </tr>
                  <tr>
                    <th>C.I.: </th>
                    <td>{{$cliente->ci}}</td>
                  </tr>
                  <tr>
                    <th>DIRECCION: </th>
                    <td>{{$cliente->direccion}}</td>
                  </tr>
                  <tr>
                    <th>TELEFONO: </th>
                    <td>{{$cliente->telefono}}</td>
                  </tr>
                  @endif
                  <tr>
                      <td colspan="2">
                          <div id="map"></div>
                      </td>
                  </tr>
                  <tr>
                    <td colspan="2">
                      @if($model->verificar_inmueble($id)==='DISPONIBLE')
                      <a href="{{ url('compra/'.$id) }}" class="btn btn-primary">
                        Adquirir
                      </a>
                      <a href="{{ url('reserva/'.$id) }}" class="btn btn-primary">
                              Pre-Reservar
                      </a>
                      @elseif($model->verificar_inmueble($id)==='PRE-RESERVADO')
                      <a href="{{ url('compra/'.$id) }}" class="btn btn-primary">
                        Adquirir
                      </a>
                      <!--<button class="btn btn-success" data-toggle="tooltip" data-placement="bottom" >Pre-Reservado</button>-->
                        
                      {{--@else
                        {!! Form::open(['method' => 'POST','url' => 'prereserva','style'=>'display:inline','class'=>'confirm']) !!}
                          <input type="text" name="id_inmueble" value="{{$id}}" hidden>
                          <button class="btn btn-primary" data-toggle="tooltip" data-placement="bottom" title="Dar de baja" >Pre-Reservar</button>
                        {!! Form::close() !!}--}}
                      @endif
                      

                      <a href="{{ route($path_controller.'.index') }}" class="btn btn-danger pull-right">
                              Cancelar
                      </a>
                    </td>
                  </tr>
                </table>
              </div>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>


    {{--<div class="modal fade" id="modal-default">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">Registrar Compra</h4>
          </div>
          {!! Form::open(['route' => $path_controller.'.store', 'method'=> 'POST','class'=> 'confirm','role'=>'form'] ) !!}
          <div class="modal-body">
            <div class="form-group{{ $errors->has('correo') ? ' has-error' : '' }}">
              <label for="correo" class="control-label">CORREO :</label>
                <input id="correo" type="email" class="form-control" name="correo" value="{{ old('correo') }}" autofocus>
                  @if ($errors->has('correo'))
                      <span class="help-block">
                          <strong>{{ $errors->first('correo') }}</strong>
                      </span>
                  @endif
            </div>
            <div class="form-group{{ $errors->has('costo') ? ' has-error' : '' }}">
              <label for="costo" class="control-label">COSTO TOTAL :</label>
                <input id="costo" type="email" class="form-control" name="costo" value="{{ old('costo') }}" autofocus>
                  @if ($errors->has('costo'))
                      <span class="help-block">
                          <strong>{{ $errors->first('costo') }}</strong>
                      </span>
                  @endif
            </div> 
            <div class="form-group{{ $errors->has('correo') ? ' has-error' : '' }}">
              <label for="correo" class="control-label">MODALIDAD DE PAGO :</label>
                <input id="correo" type="email" class="form-control" name="correo" value="{{ old('correo') }}" autofocus>
                  @if ($errors->has('correo'))
                      <span class="help-block">
                          <strong>{{ $errors->first('correo') }}</strong>
                      </span>
                  @endif
            </div> 
            <div class="form-group{{ $errors->has('correo') ? ' has-error' : '' }}">
              <label for="correo" class="control-label">PLAN DE PAGO :</label>
                <input id="correo" type="email" class="form-control" name="correo" value="{{ old('correo') }}" autofocus>
                  @if ($errors->has('correo'))
                      <span class="help-block">
                          <strong>{{ $errors->first('correo') }}</strong>
                      </span>
                  @endif
            </div>
            <div class="form-group{{ $errors->has('correo') ? ' has-error' : '' }}">
              <label for="correo" class="control-label">PLAN DE PAGO :</label>
                <input id="correo" type="email" class="form-control" name="correo" value="{{ old('correo') }}" autofocus>
                  @if ($errors->has('correo'))
                      <span class="help-block">
                          <strong>{{ $errors->first('correo') }}</strong>
                      </span>
                  @endif
            </div> 
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-primary">Comprar</button>
          </div>
          {!! Form::close() !!}
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>--}}

      
        <div class="modal fade" id="myModal">
          <div class="modal-dialog">
            <div class="modal-content">
              <!--<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Default Modal</h4>
              </div>-->
              <!--<div class="modal-body">-->
                <img id="mimg" src="" width="100%" height="100%">
              <!--</div>-->
              <!--<div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div>-->
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
        </div>

@endsection

@push('scripts')
<script>
    $('img').on('click',function()
    {
        //alert("entro");
        var sr=$(this).attr('src'); 
        $('#mimg').attr('src',sr);
        $('#myModal').modal('show');
    }); 




    var latitud=document.getElementById("latitud").value;
    var longitud=document.getElementById("longitud").value;
    //alert(latitud);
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
        draggable:false
    });
    /*var searchBox = new google.maps.places.SearchBox(document.getElementById('buscar'));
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
    });*/
</script>
@endpush
