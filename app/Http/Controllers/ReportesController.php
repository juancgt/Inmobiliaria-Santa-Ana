<?php

namespace Dist\Http\Controllers;

use Illuminate\Http\Request;
use Dist\Models\Reportes;
use Dist\Models\Pdf;
use Dist\Models\Precio;
use Dist\Models\Tipo_Inmueble;

class ReportesController extends Controller
{
    var $path_view          ="reportes";
    var $path_controller    ="reportes";
    var $title              ="Reportes";

    public function index()
    {
        $query="select 
            c.id as id_compra,
            c.created_at,
            CONCAT(cl.apellidos,' ',cl.nombres) as cliente,
            i.nombre as inmueble,
            i.tipo_oferta,
            mp.nombre as modalidad,
            p.precio_venta,
            (select sum(ss.saldo) from saldo ss where ss.id_compra=c.id) as a_cuenta,
            'VENDIDO' as estado
        from compra c
            inner join cliente cl
            on cl.id=c.id_cliente
            inner join precio p
            on p.id=c.id_precio and p.estado='habilitado'
            inner join inmueble i
            on i.id=p.id_inmueble
            inner join tipo_inmueble t
            on t.id=i.id_tipo_inmueble
            inner join modalidad_plan_pago mpp
            on mpp.id=c.id_modalidad_plan_pago
            inner join modalidad_pago mp
            on mp.id=mpp.id_modalidad_pago
            inner join plan_pago pp
            on pp.id=mpp.id_plan_pago
                where c.estado='habilitado'";
        $datos=\DB::select(\DB::raw($query));

        $tipo_inmueble=Tipo_Inmueble::where('estado','habilitado')->get();
        //return $tipo_inmueble;
        return view($this->path_view.'.index')
            ->with('path_controller',$this->path_controller)
            ->with('datos',$datos)
            ->with('tipo_inmueble',$tipo_inmueble)
            ->with('title',$this->title);
    }
    public function reporte_pago($id)
    {
        $this->pdf= new Pdf('P','mm','letter');

        $precio=Precio::find($id);
        
        $this->pdf->AliasNbPages();
        $this->pdf->AddPage();
        $this->pdf->SetFont('Arial', 'B', 12);
        $this->pdf->Cell(0,5,"DETALLE DE PAGO ",0,0,"C");
        $this->pdf->Ln();
        $this->pdf->Cell(0,5,$precio->inmueble->nombre,0,0,"C");
        $this->pdf->Ln();
        
        //return $precio->compra[0]->cliente->nombres;

        $query="select * from compra c
                inner join saldo s
                on s.id_compra=c.id
                where c.id_precio=?";
        $rows=\DB::select(\DB::raw($query),array($id));

        $a_cuenta=0;
        foreach($rows as $item)
        {
            $a_cuenta+=$item->saldo;
        }
        $descuento=$precio->compra[0]->modalidad_plan_pago->plan_pago->descuento;
        $interes=$precio->compra[0]->modalidad_plan_pago->plan_pago->interes;
        //return $precio->compra[0]->modalidad_plan_pago->plan_pago;
        $precio_total=$precio->precio_venta-($precio->precio_venta*($descuento/100))+($precio->precio_venta*($interes/100));
        $fecha=date('d-m-Y');
        $this->pdf->Ln();
        $this->pdf->Cell(0,5,"CLIENTE: ".$precio->compra[0]->cliente->apellidos." ".$precio->compra[0]->cliente->nombres."                                                  C.I.: ".$precio->compra[0]->cliente->ci,0,0,"C");
        $this->pdf->Ln();
        $this->pdf->Cell(0,5,"TIPO OFERTA: ".$precio->inmueble->tipo_oferta."                                                      TIPO INMUEBLE: ".$precio->inmueble->tipo_inmueble->nombre,0,0,"C");      
        $this->pdf->Ln();
        $this->pdf->Cell(0,5,"PRECIO: ".$precio_total."                                                                                  SALDO: ".round($precio_total-$a_cuenta),0,0,"C");
        $this->pdf->Ln();
        $this->pdf->Ln();

        $header = array("Nro","Fecha","A cuenta");
        $tam=array(10,100,50);
        $pp=160;
        $pp=(198-$pp)/2; 
        
        $data=array();
        
        //return $rows;
        $i=1;
        $total_unidades=0;
        $total_precio=0;
        $total_saldo=0;
        $total_a_cuenta=0;
        foreach($rows as $key=>$item)
        {
            $fil=array();
            $fil[]=$i++;
            $fil[]=$item->created_at;
            $fil[]=$item->saldo;

            $data[]=$fil;
        }

        $fil=array();
        $fil[]="";
        $fil[]="";
        $fil[]="Total: ".$a_cuenta;
        $data[]=$fil;

        $this->pdf->BasicTable($header,$data,$tam,$pp);
        /*$this->pdf->AddPage();
        $this->pdf->SetFont('Courier', 'B', 18);
        $this->pdf->Cell(50, 25, 'Hello World!');*/
        $headers=['Content-Type' => 'application/pdf'];
        return \Response::make($this->pdf->Output(),200,$headers);
        //return $id;
    }
    public function pdf(Request $request)
    {
        //return $request->all();
        $this->pdf= new Pdf('L','mm','letter');

        $this->pdf->AliasNbPages();
        $this->pdf->AddPage();
        $this->pdf->SetFont('Arial', 'B', 12);
        $this->pdf->Cell(0,5,"Reporte de ".$request->reporte,0,0,"C");
        $this->pdf->Ln();
        $tipo_inmueble=Tipo_Inmueble::find($request->tipo_inmueble);
        $this->pdf->Cell(0,5,$tipo_inmueble->nombre,0,0,"C");
        $this->pdf->Ln();
        
        $fecha=date('d-m-Y');
        $this->pdf->Cell(0,5,"De ".$request->desde." a ".$request->hasta,0,0,"C");
        $this->pdf->Ln();
        $this->pdf->Ln();
        
        //$header = array("Nro","Cliente","Fecha","Inmueble","Oferta","Modalidad");

        //return $request->all();
        if($request->reporte=='reservas')
        {
            //return "reservas";
            $header = array("Nro","Cliente","Fecha","Inmueble","Oferta","Precio");
            $tam=array(10,70,50,50,20,20);
            $pp=220;
            $pp=(260-$pp)/2; 
            
            $data=array();
            $query="select  
                    CONCAT(c.apellidos,' ',c.nombres) as cliente,
                    r.created_at,
                    i.nombre as inmueble,
                    i.tipo_oferta,
                    p.precio_venta
                from reserva r
                    inner join cliente c
                    on c.id=r.id_cliente
                    inner join inmueble i
                    on i.id=r.id_inmueble
                    inner join precio p
                    on p.id_inmueble=i.id and p.estado='habilitado' and date(c.created_at)>=? and date(c.created_at)<=? and i.id_tipo_inmueble=?";
            $rows=\DB::select(\DB::raw($query),array($request->desde,$request->hasta,$request->tipo_inmueble));
            //return $rows;
            $i=1;
            $total_unidades=0;
            $total_precio=0;
            $total_saldo=0;
            $total_a_cuenta=0;
            foreach($rows as $key=>$item)
            {
                $fil=array();
                $fil[]=$i++;
                $fil[]=$item->cliente;
                $fil[]=$item->created_at;
                $fil[]=$item->inmueble;
                $fil[]=$item->tipo_oferta;
                
                $fil[]=round($item->precio_venta,2);
                $data[]=$fil;
            }
        }
        else
        {
            $header = array("Nro","Cliente","Fecha","Inmueble","Oferta","Modalidad","Precio","A cuenta","Saldo");
            $tam=array(10,70,20,50,20,20,20,20,20);
            $pp=250;
            $pp=(260-$pp)/2; 
            
            $data=array();
            //return $request->tipo_inmueble;
            $query="select 
                    c.id as id_compra,
                    c.created_at,
                    CONCAT(cl.apellidos,' ',cl.nombres) as cliente,
                    i.nombre as inmueble,
                    i.tipo_oferta,
                    mp.nombre as modalidad,
                    p.precio_venta,
                    pp.descuento,
                    pp.interes,
                    (select sum(ss.saldo) from saldo ss where ss.id_compra=c.id) as a_cuenta,
                    'VENDIDO' as estado
                from compra c
                    inner join cliente cl
                    on cl.id=c.id_cliente
                    inner join precio p
                    on p.id=c.id_precio and p.estado='habilitado'
                    inner join inmueble i
                    on i.id=p.id_inmueble
                    inner join tipo_inmueble t
                    on t.id=i.id_tipo_inmueble
                    inner join modalidad_plan_pago mpp
                    on mpp.id=c.id_modalidad_plan_pago
                    inner join modalidad_pago mp
                    on mp.id=mpp.id_modalidad_pago
                    inner join plan_pago pp
                    on pp.id=mpp.id_plan_pago
                        where c.estado='habilitado' and date(c.created_at)>=? and date(c.created_at)<=?
                        and i.id_tipo_inmueble=?
                        order by cliente";
            $rows=\DB::select(\DB::raw($query),array($request->desde,$request->hasta,$request->tipo_inmueble));
            //return $rows;
            $i=1;
            $total_unidades=0;
            $total_precio=0;
            $total_saldo=0;
            $total_a_cuenta=0;
            foreach($rows as $key=>$item)
            {
                $fil=array();
                $fil[]=$i++;
                $fil[]=$item->cliente;
                $fil[]=$item->created_at;
                $fil[]=$item->inmueble;
                $fil[]=$item->tipo_oferta;
                $fil[]=$item->modalidad;
                $total=$item->precio_venta-($item->precio_venta*($item->descuento/100))+($item->precio_venta*($item->interes/100));
                $fil[]=round($total,2);
                $fil[]=round($item->a_cuenta,2);
                $fil[]=round($total-$item->a_cuenta,2);
                $data[]=$fil;
            }
        }
        


        $this->pdf->BasicTable($header,$data,$tam,$pp);
        /*$this->pdf->AddPage();
        $this->pdf->SetFont('Courier', 'B', 18);
        $this->pdf->Cell(50, 25, 'Hello World!');*/
        $headers=['Content-Type' => 'application/pdf'];
        return \Response::make($this->pdf->Output(),200,$headers);
    }

    
}
