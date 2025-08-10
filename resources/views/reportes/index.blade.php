@extends('layouts.main')

@section('content-header')
    <h1><i class="fas fa-truck"></i> Tractocamiones</h1>
@endsection

@section('breadcrumb')
    <li class="active">
        <a href="#"><i class="fas fa-truck"></i> Tractocamiones</a>
    </li>
@endsection 

@section('content')
    <section class="content-header">
      <h1>
        {{$title}}
        <small>vista previa</small>
      </h1>
      <ol class="breadcrumb">
        <li><i class="fa  fa-users"></i class="active"> Inicio</li>
        <!--<li><a href="#">Tables</a></li>
        <li class="active">Data tables</li>-->
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title">Reporte de ventas y reservas</h3>
                    </div>
                    <div class="box-body">

                    {!! Form::open(['url' => 'reporte/pdf','method' => 'POST','class'=>'']) !!}
                                
                                <div class="col-md-3">
                                    <div class="form-group{{ $errors->has('desde') ? ' has-error' : '' }}">
                                        <div class="row">
                                            <label for="desde" class="col-md-12 control-label">DESDE :</label>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input id="desde" type="date" class="form-control upper" name="desde" value="" required>
                                                
                                                
                                                @if ($errors->has('desde'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('desde') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group{{ $errors->has('hasta') ? ' has-error' : '' }}">
                                        <div class="row">
                                            <label for="hasta" class="col-md-12 control-label">HASTA :</label>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                            <input id="desde" type="date" class="form-control upper" name="hasta" value="" required>
                                                @if ($errors->has('hasta'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('plan_pago') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group{{ $errors->has('reporte') ? ' has-error' : '' }}">
                                        <div class="row">
                                            <label for="reporte" class="col-md-12 control-label">REPORTE :</label>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <select class="form-control selectpicker" name="reporte" data-live-search="true">
                                                    <option value="ventas">VENTAS</option>
                                                    <option value="reservas">RESERVAS</option>
                                                    

                                                </select>
                                                @if ($errors->has('reporte'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('reporte') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group{{ $errors->has('tipo_inmueble') ? ' has-error' : '' }}">
                                        <div class="row">
                                            <label for="tipo_inmueble" class="col-md-12 control-label">TIPO DE INMUEBLE :</label>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <select class="form-control selectpicker" name="tipo_inmueble" data-live-search="true">

                                                    
                                                    @foreach($tipo_inmueble as $item)
                                                    <option value="{{$item->id}}">{{$item->nombre}}</option>
                                                    @endforeach

                                                </select>
                                                @if ($errors->has('tipo_inmueble'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('tipo_inmueble') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-12">
                                    <div class="pull-right">
                                        <input type="submit" class="btn  btn-primary" value="Imprimir" >
                                    </div>
                                </div>
                            {!! Form::close() !!}  
                        

                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
            <!-- /.box -->

            <div class="box">
                <div class="box-header">
                <h3 class="box-title">Lista</h3>
                <!--<div class="pull-right">
                    <a class="btn btn-sm btn-success cargar_href" href="" role="button">
                    <i class="fa fa-plus">
                    </i>
                    Nuevo
                    </a>
                </div>-->
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th>Inmueble</th>
                            <th>Oferta</th>
                            <th>Mod. Pago</th>
                            <th>Precio Total</th>
                            <th>A cuenta</th>
                            <th>Saldo</th>
                            <th>Estado</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($datos as $key=>$item)
                        <tr>
                            <td>{{$item->cliente}}</td>
                            <td>{{$item->created_at}}</td>
                            <td>{{$item->inmueble}}</td>
                            <td>{{$item->tipo_oferta}}</td>
                            <td>{{$item->modalidad}}</td>
                            <td>{{$item->precio_venta}}</td>
                            <td>{{$item->a_cuenta}}</td>
                            <td>{{$item->precio_venta-$item->a_cuenta}}</td>
                            <td>{{$item->estado}}</td>
                            <!--<td>
                                <span class="label label-primary">Activo</span>
                            </td>-->
                            <td class="text-center">
                                {{--{!! Form::open(['method' => 'DELETE','route' => ['modalidad_plan_pago.destroy', $item->id.'-'.$id],'style'=>'display:inline','class'=>'destroyForm']) !!}
                                    <button class="btn btn-danger btn-delete" data-toggle="tooltip" data-placement="bottom" title="Eliminar"><i class="fa fa-remove"></i></button>
                                {!! Form::close() !!}--}}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th>Inmueble</th>
                            <th>Oferta</th>
                            <th>Mod. Pago</th>
                            <th>Precio Total</th>
                            <th>A cuenta</th>
                            <th>Saldo</th>
                            <th>Estado</th>
                            
                        </tr>
                    </tfoot>
                    </table>
                </div>
                <!-- /.box-body -->
            </div>
            <!-- /.box -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
@endsection

@push('scripts')
<script>
  

  
</script>
@endpush
