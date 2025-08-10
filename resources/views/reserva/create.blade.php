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
                    <input type="text" value="{{$id}}" name="id_inmueble" hidden>
                    <div class="box-body">
                        <div class="form-group{{ $errors->has('cliente') ? ' has-error' : '' }}">
                            <label for="cliente" class="col-md-4 control-label">* CLIENTE :</label>

                            <div class="col-md-6">
                                <select class="form-control selectpicker" name="cliente" id="cliente" data-live-search="true">
                                    <option value="">Seleccione</option>
                                    @foreach($cliente as $key=>$item)
                                    <option value="{{$item->id}}">{{$item->apellidos}} {{$item->nombres}} - {{$item->ci}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('cliente'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('cliente') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('monto') ? ' has-error' : '' }}">
                            <label for="monto" class="col-md-4 control-label">* MONTO:</label>

                            <div class="col-md-6">
                                <input id="monto" type="text" class="form-control upper" name="monto" value="0" autocomplete="off" readonly="readonly">

                                @if ($errors->has('monto'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('monto') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('fecha_limite') ? ' has-error' : '' }}">
                            <label for="fecha_limite" class="col-md-4 control-label">* FECHA LIMITE:</label>

                            <div class="col-md-6">
                                <input id="fecha_limite" type="date" class="form-control upper" name="fecha_limite" value="{{ old('fecha_limite') }}" autocomplete="off" autofocus>

                                @if ($errors->has('fecha_limite'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('fecha_limite') }}</strong>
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

@endpush
