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
                {!! Form::open(['route' => $path_controller.'.store', 'method'=> 'POST','class'=> 'form-horizontal confirm','role'=>'form','enctype'=>'multipart/form-data'] ) !!}    
                <input type="hidden" name="id_salida" id="id_salida" value="{{$id}}">
                    <div class="box-body">
                        <div class="form-group{{ $errors->has('saldo') ? ' has-error' : '' }}">
                            <label for="saldo" class="col-md-4 control-label">* SALDO :</label>

                            <div class="col-md-6">
                                <input id="saldo" type="number" class="form-control upper" name="saldo" value="{{ old('saldo') }}" max="{{$max}}" autocomplete="off" autofocus>

                                @if ($errors->has('saldo'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('saldo') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                         
                        
                        
                        
                        <div class="form-group{{ $errors->has('deposito') ? ' has-error' : '' }}">
                            <label for="deposito" class="col-md-4 control-label">DEPOSITO :</label>

                            <div class="col-md-6">
                                <input id="files" type="file" class="form-control" name="deposito" value="{{ old('deposito') }}" autofocus>

                                @if ($errors->has('deposito'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('deposito') }}</strong>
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
                                <a href="{{ url('cliente/'.$id) }}" class="btn btn-danger pull-right">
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
    function archivo(evt) {
        var files = evt.target.files; // FileList object

        // Obtenemos la imagen del campo "file".
        for (var i = 0, f; f = files[i]; i++) {
        //Solo admitimos imágenes.
        if (!f.type.match('image.*')) {
            continue;
        }

        var reader = new FileReader();

        reader.onload = (function(theFile) {
            return function(e) {
                // Insertamos la imagen
                document.getElementById("list").innerHTML = ['<img with="200px" height="200px" class="thumb" src="', e.target.result,'" title="', escape(theFile.name), '"/>'].join('');
            };
        })(f);

        reader.readAsDataURL(f);
        }
    }
    document.getElementById('files').addEventListener('change', archivo, false);
</script>
@endpush
