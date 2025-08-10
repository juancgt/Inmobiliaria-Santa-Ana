<?php

namespace Dist\Http\Controllers;

use Illuminate\Http\Request;
use Dist\Models\Cliente;
use Dist\Models\Reserva;
class ReservaController extends Controller
{
    var $path_view          ="reserva";
    var $path_controller    ="reserva";
    var $title              ="Reserva";
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        /*
        $data=Cliente::all();
        return view($this->path_view.'.index')
            ->with('path_controller',$this->path_controller)
            ->with('data',$data)
            ->with('title',$this->title);
        */
    }
   
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        /*
        return view($this->path_view.".create")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title);
        */   
    }
    public function crear($id)
    {
        //return "asda";
        //$cliente=Cliente::find($id);
        //return $precio->inmueble->tipo_inmueble->modalidad_pago;
        $cliente=Cliente::where('estado','habilitado')->get();
        return view($this->path_view.".create")
            ->with('path_controller',$this->path_controller)
            ->with('id',$id)
            ->with('cliente',$cliente)
            ->with('title',$this->title);
    }
    public function crear_prereserva(Request $request)
    {

        $fecha_actual=date('Y-m-d');
        $fecha_limite=date("Y-m-d",strtotime($fecha_actual."+ 2 days")); 
        $c=Cliente::where('ci',$request->ci)->get();
        if(sizeof($c)>0)
        {
            $reserva=new Reserva();
            $reserva->id_inmueble=$request->inmueble;
            $reserva->id_cliente=$c[0]->id;
            $reserva->monto=0;
            $reserva->estado='PRE-RESERVADO';
            $reserva->fecha_limite=$fecha_limite;
            $reserva->id_usuario=1;
            $reserva->save();
            return redirect('/');
        }
        $cliente=new Cliente();
        $cliente->nombres=$request->nombres;
        $cliente->apellidos=$request->apellidos;
        $cliente->ci=$request->ci;
        $cliente->direccion=$request->direccion;
        $cliente->telefono=$request->telefono;
        $cliente->id_usuario=1;
        $cliente->save();

        $reserva=new Reserva();
        $reserva->id_inmueble=$request->inmueble;
        $reserva->id_cliente=$cliente->id;
        $reserva->monto=0;
        $reserva->estado='PRE-RESERVADO';
        $reserva->fecha_limite=$fecha_limite;
        $reserva->id_usuario=1;
        $reserva->save();
        return redirect('/');


        //return $request->all();
        $id_usuario=\Auth::user()->id;
        $reserva=new Reserva();
        $reserva->id_inmueble=$request->id_inmueble;
        $reserva->id_cliente=$id_usuario;
        
        $fecha_actual=date('Y-m-d');
        $fecha_actual=date("Y-m-d",strtotime($fecha_actual."+ 2 days")); 
        $reserva->fecha_limite=$fecha_actual;
        $reserva->id_usuario=$id_usuario;
        $reserva->estado="PRE-RESERVADO";
        $reserva->save();
        return redirect('/inmueble/'.$request->id_inmueble);
        /*return view($this->path_view.".create_prereserva")
            ->with('path_controller',$this->path_controller)
            ->with('id',$id)
            ->with('title',$this->title);*/
    }

    public function cancelar_prereserva(Request $request)
    {
        //return $request->all();
    }
    /*public function mod_plan_pago($id)
    {
        $modalidad_pago=Modalidad_Pago::find($id);
        return $modalidad_pago->plan_pago;
    }
    public function mod_plan_pago_($id){
        $plan_pago=Plan_Pago::find($id);
        return $plan_pago;
    }*/
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //return $request->all();
        
        $this->validate($request,[
            //'precio' => 'required|numeric',
            'cliente' => 'required|numeric',
            'monto' => 'required|numeric',
            'fecha_limite' => 'required|date'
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

        $success=false;
        \DB::beginTransaction();
        try {
            


            $id_usuario=\Auth::user()->id;


            $reserva=new Reserva();
            $reserva->id_inmueble=$request->id_inmueble;
            $reserva->id_cliente=$request->cliente;
            $reserva->monto=$request->monto;
            $reserva->fecha_limite=$request->fecha_limite;
            $reserva->id_usuario=$id_usuario;
            $reserva->estado='PRE-RESERVADO';
            $reserva->save();


            \DB::commit();
            $success = true;
            
        } 
        catch (\Exception $e) 
        {
            $success = false;
            $error = $e->getMessage();
            \DB::rollback();
            return $error;
        }
        if($success)
        {
            return redirect('inmueble');
        }
        else
        {
            \DB::rollback();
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
        /*
        $datos=Cliente::find($id);
        
        return view($this->path_view.".show")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('datos',$datos)
            ->with('id',$id);*/
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {   
        /*     
        $cliente=Cliente::find($id);

        return view($this->path_view.".edit")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('datos',$cliente)
            ->with('id',$id);*/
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
        /*
        $this->validate($request,[
            'nombres' => 'required|max:30|regex:/^[\pL\s]+$/u',
            'apellidos' => 'required|max:30|regex:/^[\pL\s]+$/u',
            'ci' => 'required|min:7|max:15|alpha_num|unique:cliente,ci,'.$id,    
            'direccion' => 'required|max:50',
            'telefono' => 'required|numeric|digits_between:4,15',
            'correo' => 'nullable|max:50|unique:cliente,correo,'.$id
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

            
            $cliente=Cliente::find($id);
            $cliente->nombres=$request->nombres;
            $cliente->apellidos=$request->apellidos;
            $cliente->ci=$request->ci;
            $cliente->direccion=$request->direccion;
            $cliente->telefono=$request->telefono;
            $cliente->correo=$request->correo;
            $cliente->update();

            
        
            \DB::commit();
    
            return redirect($this->path_controller);
            
        } 
        catch (\Exception $e) 
        {
            $error = $e->getMessage();
            \DB::rollback();
            return $error;
        }*/
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        //$query="select * from habilitar_deshabilitar_usuario(?)";
        //\DB::select(\DB::raw($query),array($id));

        /*$user =User::find($id);
        if($user->estado=='A')
            $user->estado='X';
        else
            $user->estado='A';
        $user->update();*/
        
        //return redirect($this->path_controller);
    }
}
