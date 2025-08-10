@extends('layouts.main')

@section('content')
<section class="content-header">
    <h1>
    {{$title}}
    <small>vista previa</small>
    </h1>
    <ol class="breadcrumb">
    <li><a href="{{ route($path_controller.'.index') }}" ><i class="fa fa-th-list"></i> Inicio</a></li>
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
                {!! Form::open(['route' => [$path_controller.'.update',$id],'method' => 'PATCH','class'=>'form-horizontal confirm','role'=>'form']) !!}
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
                                <textarea id="descripcion" rows="6" class="form-control upper" name="descripcion"  autofocus>{{$datos->descripcion}}</textarea>
                                @if ($errors->has('descripcion'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('descripcion') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('descuento') ? ' has-error' : '' }}">
                            <label for="descuento" class="col-md-4 control-label">* DESCUENTO :</label>

                            <div class="col-md-6">
                            <input id="interes" type="text" class="form-control upper" name="descuento" value="{{ $datos->descuento }}" autocomplete="off" autofocus>
                                @if ($errors->has('descuento'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('descuento') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>                    
                        <div class="form-group{{ $errors->has('interes') ? ' has-error' : '' }}">
                            <label for="interes" class="col-md-4 control-label">* INTERES :</label>

                            <div class="col-md-6">
                                <input id="interes" type="text" class="form-control upper" name="interes" value="{{ $datos->interes }}" autocomplete="off" autofocus>
                                @if ($errors->has('interes'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('interes') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div> 
                        <div class="form-group{{ $errors->has('tiempo') ? ' has-error' : '' }}">
                            <label for="tiempo" class="col-md-4 control-label">* TIEMPO :</label>

                            <div class="col-md-6">
                                <input id="tiempo" type="text" class="form-control upper" name="tiempo" value="{{ $datos->tiempo }}" autocomplete="off" autofocus>
                                @if ($errors->has('tiempo'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('tiempo') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('cuota_inicial') ? ' has-error' : '' }}">
                            <label for="cuota_inicial" class="col-md-4 control-label">* CUOTA INICIAL :</label>

                            <div class="col-md-6">
                                <input id="cuota_inicial" type="text" class="form-control upper" name="cuota_inicial" value="{{ $datos->cuota_inicial }}" autocomplete="off" autofocus>
                                @if ($errors->has('cuota_inicial'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('cuota_inicial') }}</strong>
                                    </span>
                                @endif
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
</script>
@endpush
