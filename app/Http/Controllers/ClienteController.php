<?php

namespace Dist\Http\Controllers;

use Illuminate\Http\Request;
use Dist\Models\Cliente;
use Dist\Models\Compra;
use Dist\Models\Reserva;

class ClienteController extends Controller
{
    var $path_view          ="cliente";
    var $path_controller    ="cliente";
    var $title              ="Cliente";
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data=Cliente::all();
        //return $datos;
        return view($this->path_view.'.index')
            ->with('path_controller',$this->path_controller)
            ->with('data',$data)
            ->with('title',$this->title);
    }
   
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //$role=Role::all();
        return view($this->path_view.".create")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title);
            //->with('role',$role);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        $this->validate($request,[
            'nombres' => 'required|max:30|regex:/^[\pL\s]+$/u',
            'apellidos' => 'required|max:30|regex:/^[\pL\s]+$/u',
            'ci' => 'required|min:7|max:15|alpha_num|unique:cliente,ci',    
            'direccion' => 'required|max:50',
            'telefono' => 'required|numeric|digits_between:4,15',
            'correo' => 'nullable|max:50|unique:cliente,correo'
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


            $cliente=new Cliente();
            $cliente->nombres=$request->nombres;
            $cliente->apellidos=$request->apellidos;
            $cliente->ci=$request->ci;
            $cliente->direccion=$request->direccion;
            $cliente->telefono=$request->telefono;
            $cliente->correo=$request->correo;
            $cliente->id_usuario=$id_usuario;
            $cliente->save();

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
            return redirect($this->path_controller);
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
        $data=Cliente::find($id);

        $datos=Compra::where('estado','habilitado')->where('id_cliente',$id)->get();
        $fecha=date('y-m-d');
        //return $fecha;
        $reservas=Reserva::where('estado','PRE-RESERVADO')->where('id_cliente',$id)->where('fecha_limite','>=',$fecha)->get();
        //return $reservas;
        //return $datos[0]->precio->inmueble;
        return view($this->path_view.".show")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('data',$data)
            ->with('datos',$datos)
            ->with('reservas',$reservas)
            ->with('model',$this)
            ->with('id',$id);
    }
    public function saldo($id)
    {
        //return "1";
        $query="select sum(saldo) saldo from saldo where id_compra=? and estado='habilitado'";
        $datos=\DB::select(\DB::raw($query),array($id));
        return $datos[0]->saldo;
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {        
        $cliente=Cliente::find($id);

        return view($this->path_view.".edit")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('datos',$cliente)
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

        /*$query="select * from habilitar_deshabilitar_usuario(?)";
        \DB::select(\DB::raw($query),array($id));*/

        $cliente =Cliente::find($id);
        if($cliente->estado=='habilitado')
            $cliente->estado='X';
        else
            $cliente->estado='habilitado';
        $cliente->update();
        
        return redirect($this->path_controller);
    }
}
