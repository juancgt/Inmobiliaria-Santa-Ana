<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Theme Made By www.w3schools.com -->
  <title>Bootstrap Theme Company Page</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Lato" rel="stylesheet" type="text/css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
  <style>
  body {
    font: 400 15px Lato, sans-serif;
    line-height: 1.8;
    color: #818181;
  }
  h2 {
    font-size: 24px;
    text-transform: uppercase;
    color: #303030;
    font-weight: 600;
    margin-bottom: 30px;
  }
  h4 {
    font-size: 19px;
    line-height: 1.375em;
    color: #303030;
    font-weight: 400;
    margin-bottom: 30px;
  }  
  .jumbotron {
    background:url("img/portada.jpg") no-repeat center center;
    background-size: cover;
    color: #f4511e;
    padding: 100px 25px;
    height:600px;
    
    font-family: Montserrat, sans-serif;
  }
  .container-fluid {
    padding: 60px 50px;
  }
  .bg-grey {
    background-color: #f6f6f6;
  }
  .logo-small {
    color: #f4511e;
    font-size: 50px;
  }
  .logo {
    color: #f4511e;
    font-size: 200px;
  }
  .thumbnail {
    padding: 0 0 15px 0;
    border: none;
    border-radius: 0;
  }
  .thumbnail img {
    width: 100%;
    height: 100%;
    margin-bottom: 10px;
  }
  .carousel-control.right, .carousel-control.left {
    background-image: none;
    color: #f4511e;
  }
  .carousel-indicators li {
    border-color: #f4511e;
  }
  .carousel-indicators li.active {
    background-color: #f4511e;
  }
  .item h4 {
    font-size: 19px;
    line-height: 1.375em;
    font-weight: 400;
    font-style: italic;
    margin: 70px 0;
  }
  .item span {
    font-style: normal;
  }
  .panel {
    border: 1px solid #f4511e; 
    border-radius:0 !important;
    transition: box-shadow 0.5s;
  }
  .panel:hover {
    box-shadow: 5px 0px 40px rgba(0,0,0, .2);
  }
  .panel-footer .btn:hover {
    border: 1px solid #f4511e;
    background-color: #fff !important;
    color: #f4511e;
  }
  .panel-heading {
    color: #fff !important;
    background-color: #f4511e !important;
    padding: 25px;
    border-bottom: 1px solid transparent;
    border-top-left-radius: 0px;
    border-top-right-radius: 0px;
    border-bottom-left-radius: 0px;
    border-bottom-right-radius: 0px;
  }
  .panel-footer {
    background-color: white !important;
  }
  .panel-footer h3 {
    font-size: 32px;
  }
  .panel-footer h4 {
    color: #aaa;
    font-size: 14px;
  }
  .panel-footer .btn {
    margin: 15px 0;
    background-color: #f4511e;
    color: #fff;
  }
  .navbar {
    margin-bottom: 0;
    background-color: #f4511e;
    z-index: 9999;
    border: 0;
    font-size: 12px !important;
    line-height: 1.42857143 !important;
    letter-spacing: 4px;
    border-radius: 0;
    font-family: Montserrat, sans-serif;
  }
  .navbar li a, .navbar .navbar-brand {
    color: #fff !important;
  }
  .navbar-nav li a:hover, .navbar-nav li.active a {
    color: #f4511e !important;
    background-color: #fff !important;
  }
  .navbar-default .navbar-toggle {
    border-color: transparent;
    color: #fff !important;
  }
  footer .glyphicon {
    font-size: 20px;
    margin-bottom: 20px;
    color: #f4511e;
  }
  .slideanim {visibility:hidden;}
  .slide {
    animation-name: slide;
    -webkit-animation-name: slide;
    animation-duration: 1s;
    -webkit-animation-duration: 1s;
    visibility: visible;
  }
  @keyframes slide {
    0% {
      opacity: 0;
      transform: translateY(70%);
    } 
    100% {
      opacity: 1;
      transform: translateY(0%);
    }
  }
  @-webkit-keyframes slide {
    0% {
      opacity: 0;
      -webkit-transform: translateY(70%);
    } 
    100% {
      opacity: 1;
      -webkit-transform: translateY(0%);
    }
  }
  @media screen and (max-width: 768px) {
    .col-sm-4 {
      text-align: center;
      margin: 25px 0;
    }
    .btn-lg {
      width: 100%;
      margin-bottom: 35px;
    }
  }
  @media screen and (max-width: 480px) {
    .logo {
      font-size: 150px;
    }
  }
  </style>
</head>
<body id="myPage" data-spy="scroll" data-target=".navbar" data-offset="60">

<nav class="navbar navbar-default navbar-fixed-top">
  <div class="container">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>                        
      </button>
      
    </div>
    <div class="collapse navbar-collapse" id="myNavbar">
      <ul class="nav navbar-nav navbar-right">
        <!--<li><a href="#about">ABOUT</a></li>
        <li><a href="#services">SERVICES</a></li>-->
        <li><a href="#portfolio">INMUEBLES</a></li>
        <li><a href="#pricing">QUIENES SOMOS?</a></li>
        <!--<li><a href="/crear_usuario_cliente">REG. USUARIO</a></li>-->
        <li><a href="/login">INICIAR SESION</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="jumbotron text-center">
<h1><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Inmobiliaria Santa Ana</font></font></h1>
</div>

<!-- Container (About Section) -->
<!--<div id="about" class="container-fluid">
  <div class="row">
    <div class="col-sm-8">
      <h2>About Company Page</h2><br>
      <h4>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</h4><br>
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
      <br><button class="btn btn-default btn-lg">Get in Touch</button>
    </div>
    <div class="col-sm-4">
      <span class="glyphicon glyphicon-signal logo"></span>
    </div>
  </div>
</div>-->

<!--<div class="container-fluid bg-grey">
  <div class="row">
    <div class="col-sm-4">
      <span class="glyphicon glyphicon-globe logo slideanim"></span>
    </div>
    <div class="col-sm-8">
      <h2>Our Values</h2><br>
      <h4><strong>MISSION:</strong> Our mission lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</h4><br>
      <p><strong>VISION:</strong> Our vision Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
      Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
    </div>
  </div>
</div>-->

<!-- Container (Services Section) -->
<!--<div id="services" class="container-fluid text-center">
  <h2>SERVICES</h2>
  <h4>What we offer</h4>
  <br>
  <div class="row slideanim">
    <div class="col-sm-4">
      <span class="glyphicon glyphicon-off logo-small"></span>
      <h4>POWER</h4>
      <p>Lorem ipsum dolor sit amet..</p>
    </div>
    <div class="col-sm-4">
      <span class="glyphicon glyphicon-heart logo-small"></span>
      <h4>LOVE</h4>
      <p>Lorem ipsum dolor sit amet..</p>
    </div>
    <div class="col-sm-4">
      <span class="glyphicon glyphicon-lock logo-small"></span>
      <h4>JOB DONE</h4>
      <p>Lorem ipsum dolor sit amet..</p>
    </div>
  </div>
  <br><br>
  <div class="row slideanim">
    <div class="col-sm-4">
      <span class="glyphicon glyphicon-leaf logo-small"></span>
      <h4>GREEN</h4>
      <p>Lorem ipsum dolor sit amet..</p>
    </div>
    <div class="col-sm-4">
      <span class="glyphicon glyphicon-certificate logo-small"></span>
      <h4>CERTIFIED</h4>
      <p>Lorem ipsum dolor sit amet..</p>
    </div>
    <div class="col-sm-4">
      <span class="glyphicon glyphicon-wrench logo-small"></span>
      <h4 style="color:#303030;">HARD WORK</h4>
      <p>Lorem ipsum dolor sit amet..</p>
    </div>
  </div>
</div>-->

<!-- Container (Portfolio Section) -->
<div id="portfolio" class="container-fluid text-center bg-grey">
  <h2>INMUEBLES</h2><br>
  
    @for ($i = 0; $i < sizeof($datos); $i++)
    
    
        <div class="row text-center slideanim">
            @if( $i < sizeof($datos))
            <div class="col-sm-4">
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
                    <p> <strong>Direccion: </strong> {{$datos[$i]->direccion}}</p>
                    <p> <strong>Tipo de Oferta: </strong> {{$datos[$i]->tipo_oferta}}</p>
                    <p> <strong>Precio : {{$datos[$i]->precio_venta}}</strong>
                        
                     </p>
                    <a href="" class="btn btn-default" onclick="myFunction( {{ $datos[$i++]->id_inmueble }} )" data-toggle="modal" data-target="#modal-default">Realizar Pre-Reserva</a>
                </div>
            </div>
            @endif
            @if( $i < sizeof($datos))
            <div class="col-sm-4">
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
                    <p> <strong>Direccion: </strong> {{$datos[$i]->direccion}}</p>
                    <p> <strong>Tipo de Oferta: </strong> {{$datos[$i]->tipo_oferta}}</p>
                    <p> <strong>Precio : {{$datos[$i]->precio_venta}}</strong></p>
                    <a href="" class="btn btn-default" onclick="myFunction( {{ $datos[$i++]->id_inmueble }} )" data-toggle="modal" data-target="#modal-default">Realizar Pre-Reserva</a>
                </div>
            </div>
            @endif
            @if( $i < sizeof($datos))
            <div class="col-sm-4">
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
                    <p> <strong>Direccion: </strong> {{$datos[$i]->direccion}}</p>
                    <p> <strong>Tipo de Oferta: </strong> {{$datos[$i]->tipo_oferta}}</p>
                    <p> <strong>Precio : {{$datos[$i]->precio_venta}}</strong></p>
                    <a href="" class="btn btn-default" onclick="myFunction( {{ $datos[$i]->id_inmueble }} )" data-toggle="modal" data-target="#modal-default">Rrealizar Pre-Reserva</a>
                    
                </div>
            </div>
            @endif
        </div>
    @endfor
  <br>
  
  
</div>

<!-- Container (Pricing Section) -->

<div id="pricing" class="container-fluid">
  <div class="text-center">
    <h2>QUIENES SOMOS?</h2>
    
  </div>
  <div class="text-justify">
  <h4>Misión </h4>
  La “EMPRESA SANTA” brinda una excelente atención y un buen servicio de asesoría inmobiliaria orientada a cuidar el patrimonio de todos sus clientes con ética y profesionalismo, siendo que los mismos clientes se sientan cómodos y satisfechos con todas las etapas de la intervención en la venta basada en la experiencia y capacitación en el sector.
  <br>
  <h4>Visión</h4>
La “EMPRESA SANTA” pretende posicionarse como una inmobiliaria de excelencia, que permita mejorar los niveles de venta de inmuebles de nuestra sociedad, buscando la mejor alternativa económica para el alcance de todos. En donde se destaque la atención por su responsabilidad, respeto, ética profesional y transparencia, para que así los clientes se sientan plenamente seguros y  asesorados durante todo el proceso de venta o compra de una propiedad.
  </div>
  <div id="myCarousel" class="carousel slide text-center" data-ride="carousel">
  
    <ol class="carousel-indicators">
      <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
      <li data-target="#myCarousel" data-slide-to="1"></li>
      <li data-target="#myCarousel" data-slide-to="2"></li>
    </ol>

    <!-- Wrapper for slides -->
    <div class="carousel-inner" role="listbox">
      <div class="item active">
        <h4>"Somos la Empresa Santa Ana donde le ofrecemos inmuebles comodos para usted y toda su familia"<br><span>Accesible con tazas de interes bajos</span></h4>
      </div>
      <div class="item">
        <h4>"Estamos ubicados"<br><span>Zona central  Calle Padilla #3 - Celo: 67951632 o 73677755</span></h4>
      </div>
      <div class="item">
        <h4>"Visitamos en nuestras oficinas"<br><span>Y Realiza tu Compra</span></h4>
      </div>
    </div>

    <!-- Left and right controls -->
    <a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
      <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
      <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
      <span class="sr-only">Next</span>
    </a>
  </div>
</div>

<!-- Container (Contact Section) -->

    <div class="modal fade" id="modal-default">
        <div class="modal-dialog">
        <div class="modal-content" style="margin-top:80px;">
            <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">Registro</h4>
            </div>
            {!! Form::open(['url' => 'crear_prereserva', 'method'=> 'POST','class'=> 'form-horizontal confirm','role'=>'form'] ) !!}    
        
                <div class="modal-body">
                  <label for=""> <center> Nota importante!! </center><br> Una ves realizada la reserva debe pasar por las oficinas de la Empresa en un lapso de 2 Dias</label>
                    <input type="hidden" name="inmueble" value="" id="inmueble" >        
                    <div class="form-group{{ $errors->has('nombres') ? ' has-error' : '' }}">
                        <label for="nombres" class="col-md-4 control-label">NOMBRES :</label>

                        <div class="col-md-6">
                            <input id="files" type="text" class="form-control upper" name="nombres" value="{{ old('nombres') }}" autofocus required>

                            @if ($errors->has('nombres'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('nombres') }}</strong>
                                </span>
                            @endif
                            <div id="img">
                                <output id="list"></output>
                            </div>
                        </div>
                        
                    </div>
                    <div class="form-group{{ $errors->has('apellidos') ? ' has-error' : '' }}">
                        <label for="apellidos" class="col-md-4 control-label">APELLIDOS :</label>

                        <div class="col-md-6">
                            <input id="files" type="text" class="form-control upper" name="apellidos" value="{{ old('apellidos') }}" autofocus required>

                            @if ($errors->has('apellidos'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('apellidos') }}</strong>
                                </span>
                            @endif
                            <div id="img">
                                <output id="list"></output>
                            </div>
                        </div>
                        
                    </div>
                    <div class="form-group{{ $errors->has('ci') ? ' has-error' : '' }}">
                        <label for="ci" class="col-md-4 control-label">C.I. :</label>

                        <div class="col-md-6">
                            <input id="ci" type="text" class="form-control upper" name="ci" value="{{ old('ci') }}" autofocus required>

                            @if ($errors->has('ci'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('ci') }}</strong>
                                </span>
                            @endif
                            <div id="img">
                                <output id="list"></output>
                            </div>
                        </div>
                        
                    </div>
                    <div class="form-group{{ $errors->has('direccion') ? ' has-error' : '' }}">
                        <label for="direccion" class="col-md-4 control-label">DIRECCION :</label>

                        <div class="col-md-6">
                            <input id="direccion" type="text" class="form-control upper" name="direccion" value="{{ old('direccion') }}" required>

                            @if ($errors->has('direccion'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('direccion') }}</strong>
                                </span>
                            @endif
                            <div id="img">
                                <output id="list"></output>
                            </div>
                        </div>
                        
                    </div>
                    <div class="form-group{{ $errors->has('telefono') ? ' has-error' : '' }}">
                        <label for="telefono" class="col-md-4 control-label">TELEFONO :</label>

                        <div class="col-md-6">
                            <input id="telefono" type="text" class="form-control upper" name="telefono" value="{{ old('telefono') }}" autofocus required>

                            @if ($errors->has('telefono'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('telefono') }}</strong>
                                </span>
                            @endif
                        </div>
                        
                    </div>
                </div>
            
            <div class="modal-footer">
            <button type="button" class="btn btn-default pull-left"  data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
            {!! Form::close() !!}
            </div>
        </div>
    <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<!-- Image of location/map -->
<img src="/w3images/map.jpg" class="w3-image w3-greyscale-min" style="width:100%">

<footer class="container-fluid text-center">
  <a href="#myPage" title="To Top">
    <span class="glyphicon glyphicon-chevron-up"></span>
  </a>
  <p>Inmobiliaria Santa Ana</p>
</footer>

<script>


function myFunction(id)
{
    document.getElementById("inmueble").value=id;
    //alert(id);
}


$(document).ready(function(){
    $(".upper").on('keyup', function(e){
        var $input = $(e.target);
        $input.val($input.val().toUpperCase());
    });
  // Add smooth scrolling to all links in navbar + footer link
  $(".navbar a, footer a[href='#myPage']").on('click', function(event) {
    // Make sure this.hash has a value before overriding default behavior
    if (this.hash !== "") {
      // Prevent default anchor click behavior
      event.preventDefault();

      // Store hash
      var hash = this.hash;

      // Using jQuery's animate() method to add smooth page scroll
      // The optional number (900) specifies the number of milliseconds it takes to scroll to the specified area
      $('html, body').animate({
        scrollTop: $(hash).offset().top
      }, 900, function(){
   
        // Add hash (#) to URL when done scrolling (default click behavior)
        window.location.hash = hash;
      });
    } // End if
  });
  
  $(window).scroll(function() {
    $(".slideanim").each(function(){
      var pos = $(this).offset().top;

      var winTop = $(window).scrollTop();
        if (pos < winTop + 600) {
          $(this).addClass("slide");
        }
    });
  });
})
</script>

</body>
</html>
