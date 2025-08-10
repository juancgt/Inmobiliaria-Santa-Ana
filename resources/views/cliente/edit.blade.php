@extends('layouts.main')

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
                {!! Form::open(['route' => [$path_controller.'.update',$id],'method' => 'PATCH','class'=>'form-horizontal confirm','role'=>'form']) !!}
      
                    <div class="box-body">
                        <div class="form-group{{ $errors->has('nombres') ? ' has-error' : '' }}">
                            <label for="nombres" class="col-md-4 control-label">* NOMBRES :</label>

                            <div class="col-md-6">
                                <input id="nombres" type="text" class="form-control upper" name="nombres" value="{{ $datos->nombres }}" autofocus>

                                @if ($errors->has('nombres'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('nombres') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('apellidos') ? ' has-error' : '' }}">
                            <label for="apellidos" class="col-md-4 control-label">APELLIDOS :</label>

                            <div class="col-md-6">
                                <input id="apellidos" type="text" class="form-control upper" name="apellidos" value="{{ $datos->apellidos }}" autofocus>
                                @if ($errors->has('apellidos'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('apellidos') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                                     
                        <div class="form-group{{ $errors->has('ci') ? ' has-error' : '' }}">
                            <label for="ci" class="col-md-4 control-label">* C.I. :</label>

                            <div class="col-md-6">
                            <input id="ci" type="text" class="form-control upper" name="ci" value="{{ $datos->ci }}" autofocus>
                                @if ($errors->has('ci'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('ci') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('direccion') ? ' has-error' : '' }}">
                            <label for="direccion" class="col-md-4 control-label">DIRECCION :</label>

                            <div class="col-md-6">
                            <input id="direccion" type="text" class="form-control upper" name="direccion" value="{{ $datos->direccion }}" autofocus>
                                @if ($errors->has('direccion'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('direccion') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('telefono') ? ' has-error' : '' }}">
                            <label for="telefono" class="col-md-4 control-label">TELEFONO :</label>

                            <div class="col-md-6">
                            <input id="telefono" type="text" class="form-control upper" name="telefono" value="{{ $datos->telefono }}" autofocus>
                                @if ($errors->has('telefono'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('telefono') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>    
                        <div class="form-group{{ $errors->has('correo') ? ' has-error' : '' }}">
                            <label for="correo" class="col-md-4 control-label">CORREO :</label>

                            <div class="col-md-6">
                            <input id="correo" type="email" class="form-control" name="correo" value="{{ $datos->correo }}" autofocus>
                                @if ($errors->has('correo'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('correo') }}</strong>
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
                                    
                                        cancelar
                                    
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
