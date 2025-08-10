<?php

namespace Dist\Http\Controllers;

use Illuminate\Http\Request;

use Dist\Models\Inmueble;
use Dist\Models\Tipo_Inmueble;
use Dist\Models\Ubicacion;
use Dist\Models\Archivo;
use Dist\Models\Precio;


class InmuebleController extends Controller
{
    var $path_view          ="inmueble";
    var $path_controller    ="inmueble";
    var $title              ="Inmueble";
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data=Inmueble::all();
        return view($this->path_view.'.index')
            ->with('path_controller',$this->path_controller)
            ->with('data',$data)
            ->with("model", $this)
            ->with('title',$this->title);
    }
   
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $tipo_inmueble=Tipo_Inmueble::where('estado','habilitado')->get();
        return view($this->path_view.".create")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('tipo_inmueble',$tipo_inmueble);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {   
        //return $request->all();
        //return sizeof($request->fotos);
        $this->validate($request,[
            'nombre' => 'required|max:200',
            'descripcion' => 'nullable|max:1000',
            'tipo_inmueble' => 'required|numeric',
            'tipo_oferta' => 'required',
            'publicidad' => 'required',
            'precio' => 'required|numeric',
            'direccion' => 'nullable',
            'ubicacion' => 'nullable',
            'latitud' => 'required|numeric',
            'longitud' => 'required|numeric'
            

        ],
        ['required'   => 'El campo :attribute es obligatorio. ',
        'different'  => 'El campo ubicacion y traslado deben ser diferente. ',
        'date'       => 'La fecha es invalida. ',
        'numeric'       => 'El campo :attribute debe contener datos numericos. ',
        'unique'       => 'El :attribute ya existe. ',
        'alpha_dash' => ' El campo :attribute solo puede contener caracteres alfanuméricos, así como guiones altos y bajos. ',
        'max' => 'El :attribute no debe ser mayor a :max caracteres. ',
        'alpha'=> 'El :attribute debe contener únicamente caracteres alfabéticos. ',
        'regex' => 'El :attribute contiene caracteres que no corresponden a un :attribute. ',
        'min' => 'El :attribute debe tener al menos :min caracteres. ',
        'digits_between' => 'El :attribute debe tener entre :min y :max dígitos. ',
        'email'=>'El correo electrónico debe ser una dirección de correo electrónico válida. ',
        'confirmed' => 'La confirmación de la :attribute no coincide. ']
        );

        \DB::beginTransaction();
        try {
            
            $id_usuario=\Auth::user()->id;

            $ubicacion=new Ubicacion();
            if($request->ubicacion!=null)
                $ubicacion->ubicacion=$request->ubicacion;
            
            $ubicacion->latitud=$request->latitud;
            $ubicacion->longitud=$request->longitud;
            $ubicacion->direccion=$request->direccion;
            $ubicacion->save();


            $inmueble=new inmueble();
            $inmueble->nombre=$request->nombre;
            $inmueble->descripcion=$request->descripcion;
            $inmueble->id_tipo_inmueble=$request->tipo_inmueble;
            $inmueble->tipo_oferta=$request->tipo_oferta;
            $inmueble->publicidad=$request->publicidad;
            $inmueble->id_ubicacion=$ubicacion->id;
            $inmueble->id_usuario=$id_usuario;
            $inmueble->save();


            $precio=new precio();
            $precio->precio_venta=$request->precio;
            $precio->id_inmueble=$inmueble->id;
            $precio->id_usuario=$id_usuario;
            $precio->save();

            
            if(sizeof($request->file())>0)
            {
                $img = $request->fotos;

                foreach($img as $item)
                {
                    if($item!=null)
                    {
                        $foto=base64_encode(file_get_contents($item));
                        $archivo= new Archivo();
                        $archivo->archivo=$foto;
                        $archivo->id_inmueble=$inmueble->id;
                        $archivo->id_usuario=$id_usuario;
                        $archivo->save();
                    }
                }
            }
            


            

            \DB::commit();
            return redirect($this->path_controller);
            
        } 
        catch (\Exception $e) 
        {
            $success = false;
            $error = $e->getMessage();
            \DB::rollback();
            return $error;
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $datos=Inmueble::find($id);
        
        return view($this->path_view.".show")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('datos',$datos)
            ->with("model", $this)
            ->with('id',$id);
    }

    
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {        
        $datos=Inmueble::find($id);
        //return $datos->ubicacion;
        //return "asdasd";
        //return $datos;
        $tipo_inmueble=Tipo_Inmueble::where('estado','habilitado')->get();
        return view($this->path_view.".edit")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('datos',$datos)
            ->with('tipo_inmueble',$tipo_inmueble)
            ->with('id',$id);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request,[
            'nombre' => 'required|max:200',
            'descripcion' => 'nullable|max:1000',
            'tipo_inmueble' => 'required|numeric',
            'tipo_oferta' => 'required',
            'publicidad' => 'required',
            'precio' => 'required|numeric',
            'direccion' => 'required',
            'ubicacion' => 'nullable',
            'latitud' => 'required|numeric',
            'longitud' => 'required|numeric'
        ],
        ['required'   => 'El campo :attribute es obligatorio. ',
        'different'  => 'El campo ubicacion y traslado deben ser diferente. ',
        'date'       => 'La fecha es invalida. ',
        'numeric'       => 'El campo :attribute debe contener datos numericos. ',
        'unique'       => 'El :attribute ya existe. ',
        'alpha_dash' => ' El campo :attribute solo puede contener caracteres alfanuméricos, así como guiones altos y bajos. ',
        'max' => 'El :attribute no debe ser mayor a :max caracteres. ',
        'alpha'=> 'El :attribute debe contener únicamente caracteres alfabéticos. ',
        'regex' => 'El :attribute contiene caracteres que no corresponden a un :attribute. ',
        'min' => 'El :attribute debe tener al menos :min caracteres. ',
        'digits_between' => 'El :attribute debe tener entre :min y :max dígitos. ',
        'email'=>'El correo electrónico debe ser una dirección de correo electrónico válida. ',
        'confirmed' => 'La confirmación de la :attribute no coincide. ']
        );

        \DB::beginTransaction();
        try {
            
            $id_usuario=\Auth::user()->id;

            $inmueble=Inmueble::find($id);
            $inmueble->nombre=$request->nombre;
            $inmueble->descripcion=$request->descripcion;
            $inmueble->id_tipo_inmueble=$request->tipo_inmueble;
            $inmueble->tipo_oferta=$request->tipo_oferta;
            $inmueble->publicidad=$request->publicidad;
            //$inmueble->id_ubicacion=$ubicacion->id;
            $inmueble->id_usuario=$id_usuario;
            $inmueble->update();

            $ubicacion=Ubicacion::find($inmueble->id_ubicacion);
            //return $ubicacion;
            if($request->ubicacion!=null)
                $ubicacion->ubicacion=$request->ubicacion;
            
            $ubicacion->latitud=$request->latitud;
            $ubicacion->longitud=$request->longitud;
            $ubicacion->direccion=$request->direccion;
            $ubicacion->update();


            $p=Precio::where('id_inmueble',$inmueble->id)->get();
            foreach($p as $item)
            {
                $item->estado="X";
                $item->save();
            }
            


            $precio=new Precio();
            $precio->precio_venta=$request->precio;
            $precio->id_inmueble=$inmueble->id;
            $precio->id_usuario=$id_usuario;
            $precio->save();

            
            if(sizeof($request->file())>0)
            {
                $img = $request->fotos;

                foreach($img as $item)
                {
                    if($item!=null)
                    {
                        $foto=base64_encode(file_get_contents($item));
                        $archivo= new Archivo();
                        $archivo->archivo=$foto;
                        $archivo->id_inmueble=$inmueble->id;
                        $archivo->id_usuario=$id_usuario;
                        $archivo->save();
                    }
                }
            }
            


            

            \DB::commit();
            return redirect($this->path_controller);
            
        } 
        catch (\Exception $e) 
        {
            $success = false;
            $error = $e->getMessage();
            \DB::rollback();
            return $error;
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $inmueble =Inmueble::find($id);
        if($inmueble->estado=='habilitado')
            $inmueble->estado='X';
        else
            $inmueble->estado='habilitado';
        $inmueble->update();
        
        return redirect($this->path_controller);
    }

    public function verificar_inmueble($id)
    {
        $query="select * from precio p 
                inner join compra c
                on p.id=c.id_precio and c.estado='habilitado' and p.estado='habilitado'
                where p.id_inmueble=?";
        $rows=\DB::select(\DB::raw($query),array($id));
        if(sizeof($rows)>0)
            return "VENDIDO";

        $query="select r.* from inmueble i
                inner join reserva r
                on r.id_inmueble=i.id
                where r.estado!='X' and r.fecha_limite>=date(now()) and i.id=?
                order by r.id desc limit 1";
        $rows=\DB::select(\DB::raw($query),array($id));
        //  return $rows;
        if(sizeof($rows)>0)
        {
            if($rows[0]->estado==='PRE-RESERVADO')
                return "PRE-RESERVADO";
        }
            
        return "DISPONIBLE";
    }
    public function cliente($id)
    {
        $query="select cl.* from precio p 
                inner join compra c
                on p.id=c.id_precio and c.estado='habilitado'
                inner join cliente cl
                on cl.id=c.id_cliente
                where p.id_inmueble=?";
        $rows=\DB::select(\DB::raw($query),array($id));
        if(sizeof($rows)>0)
            return $rows;
        $query="select cl.* from inmueble i
                inner join reserva r
                on r.id_inmueble=i.id
                inner join cliente cl
                on cl.id=r.id_cliente
                where r.estado!='x' and r.fecha_limite>=date(now()) and i.id=?";
        $rows=\DB::select(\DB::raw($query),array($id));
        return $rows;
    }
}
