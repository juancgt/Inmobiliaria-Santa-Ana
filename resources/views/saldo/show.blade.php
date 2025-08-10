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
        <li><a href="/cliente/{{$id}}">ver</a></li>
        <li class="active">Detalle de pago</li>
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
              
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>Nro</th>
                    <th>Saldo</th>
                    <th>Deposito</th>
                    
                </tr>
                </thead>
                <tbody>
                    <?php $i=0; ?>
                    @foreach($data as $key=>$item)
                    <tr>
                        <td>{{++$i}}</td>
                        <td>{{$item->saldo}}</td>
                        <td>
                            @if($item->foto!=null)
                            <img src="data:image/jpeg;base64,{{$item->foto}}" with="200px" height="200px" class="user-image" alt="User Image">
                            @else
                            NO
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                <tr>
                    <th>Nro</th>
                    <th>Saldo</th>
                    <th>Deposito</th>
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
