<html>
    <head>
        <title>
        Correo
        </title>
    </head>
    <body>
        <p>INMOBILIARIA SANTA ANA</p>
        <p>SR(A). {{$cliente->nombres}} {{$cliente->apellidos}}</p>
        <p>DETALLE DE {{$precio->inmueble->tipo_oferta}}</p>
        <p><strong>INMUEBLE: </strong>{{$precio->inmueble->nombre}}</p>
        <p><strong>DESCRIPCION: </strong>{{$precio->inmueble->descripcion}}</p>
        <?php $total=$precio->precio_venta-($precio->precio_venta*($plan_pago->descuento/100))+($precio->precio_venta*($plan_pago->interes/100)); ?>
        <p><strong>PRECIO: </strong>{{$total}}</p>
        <p><strong>A CUENTA: </strong>{{$cuenta}}</p>
        <p><strong>SALDO: </strong>{{$precio->precio_venta-$cuenta}}</p>
        <p><strong>MODALIDAD DE PAGO: </strong>{{$modalidad_pago->nombre}}</p>
        <p><strong>PLAN DE PAGO: </strong>{{$plan_pago->nombre}}</p>
        <p><strong>DESCUENTO: </strong>{{$plan_pago->descuento}}</p>
        <p><strong>INTERES: </strong>{{$plan_pago->interes}}</p>
        <p><strong>PLAZO: </strong>{{$plan_pago->tiempo}} DIAS</p>        
    </body>
</html>