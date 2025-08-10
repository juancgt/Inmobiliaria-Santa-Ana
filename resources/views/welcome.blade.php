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
          <!-- /.box -->

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Lista</h3>
              {{--<div class="pull-right">
                <a class="btn btn-sm btn-success cargar_href" href="{{ route($path_controller.'.create') }}" role="button">
                <i class="fa fa-plus">
                </i>
                Nuevo
                </a>
              </div>--}}
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                        
<div id="portfolio" class="container-fluid text-center bg-grey">
  <h2>INMUEBLES</h2><br>
  
    
    
    @for ($i = 0; $i < sizeof($datos); $i++)
        
        <div class="row text-center slideanim">
            @if( $i < sizeof($datos))
            <div class="col-sm-6">
                <div class="thumbnail">
                    
                    
                    <?php 
                        $archivo=$model->archivo($datos[$i]->id_inmueble);
                    ?>
                    @if(sizeof($archivo)>0)
                    <div class="box-body">
                        <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
                            <ol class="carousel-indicators">
                            <?php $con=0;?>
                            @foreach($archivo as $item)
                                @if($con==0)
                                <li data-target="#carousel-example-generic" data-slide-to="{{$con++}}" class="active"></li>
                                @else
                                <li data-target="#carousel-example-generic" data-slide-to="{{$con++}}" class=""></li>
                                @endif
                            @endforeach
                            </ol>
                            <div class="carousel-inner">
                                <?php $con=0;?>
                                @foreach($archivo as $item)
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

                    <p><strong>{{$datos[$i]->nombre}}</strong></p>
                    <p>{{$datos[$i]->descripcion}}</p>
                    <a href="inmueble/{{$datos[$i++]->id_inmueble}}" class="btn btn-default">Ver Detalle</a>
                </div>
            </div>
            @endif
            @if( $i < sizeof($datos))
            <div class="col-sm-6">
                <div class="thumbnail">
                    <?php 
                        $archivo=$model->archivo($datos[$i]->id_inmueble);
                    ?>
                    @if(sizeof($archivo)>0)
                    <div class="box-body">
                        <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
                            <ol class="carousel-indicators">
                            <?php $con=0;?>
                            @foreach($archivo as $item)
                                @if($con==0)
                                <li data-target="#carousel-example-generic" data-slide-to="{{$con++}}" class="active"></li>
                                @else
                                <li data-target="#carousel-example-generic" data-slide-to="{{$con++}}" class=""></li>
                                @endif
                            @endforeach
                            </ol>
                            <div class="carousel-inner">
                                <?php $con=0;?>
                                @foreach($archivo as $item)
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
                    <p><strong>{{$datos[$i]->nombre}}</strong></p>
                    <p>{{$datos[$i]->descripcion}}</p>
                    <a href="inmueble/{{$datos[$i++]->id_inmueble}}" class="btn btn-default">Ver Detalle</a>
                    
                </div>
            </div>
            @endif
        </div>
    @endfor
</div>


                        </td>
                    </tr>
                </tbody>
                <tfoot>
                <tr>
                    <th></th>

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
@endpush
