<?php

namespace Dist\Http\Controllers;

use Illuminate\Http\Request;
use Dist\Models\Precio;
use Dist\Models\Cliente;
use Dist\Models\Modalidad_Pago;
use Dist\Models\Plan_Pago;
use Dist\Models\Saldo;
use Dist\Models\Compra;
use Dist\Models\Inmueble;
use Dist\Models\Reserva;
use Dist\Models\Modalidad_Plan_Pago;


class CompraController extends Controller
{
    var $path_view          ="compra";
    var $path_controller    ="compra";
    var $title              ="Compra";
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
        $precio=Precio::where('id_inmueble',$id)->where('estado','habilitado')->limit(1)->get();
        //return $precio;
        //$precio=Precio::find($id);
        //return $precio->inmueble->tipo_inmueble->modalidad_pago;
        $cliente=Cliente::where('estado','habilitado')->get();
        return view($this->path_view.".create")
            ->with('path_controller',$this->path_controller)
            ->with('precio',$precio[0])
            ->with('cliente',$cliente)
            ->with('id',$id)
            ->with('title',$this->title);
    }
    public function mod_plan_pago($id)
    {
        $modalidad_pago=Modalidad_Pago::find($id);
        return $modalidad_pago->plan_pago;
    }
    public function mod_plan_pago_($id){
        $plan_pago=Plan_Pago::find($id);
        return $plan_pago;
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        /*return $request->all();*/

        

        /*$this->validate($request,[
            //'precio' => 'required|numeric',
            'plan_de_pago' => 'required|numeric',
            'cliente' => 'required|numeric',
            'a_cuenta' => 'required|numeric'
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
        );*/

        $success=false;
        \DB::beginTransaction();
        try {
            

            
            //return $request->all();
            $plan_pago=Plan_Pago::find($request->plan_de_pago);
            $modalidad_pago=Modalidad_Pago::find($request->modalidad_de_pago);
            //return $plan_pago;
            $id_usuario=\Auth::user()->id;

            $precio=Precio::find($request->id_precio);
            //return $precio->inmueble;
            $reserva=Reserva::where('id_inmueble',$precio->id_inmueble)->get();
            foreach($reserva as $item)
            {
                //return $item;
                $item->estado='X';
                //$item->save();
            }

            //return $reserva;
            $id_modalidad_plan_pago=Modalidad_Plan_Pago::where('id_modalidad_pago',$request->modalidad_de_pago)->where('id_plan_pago',$request->plan_de_pago)->get();
            
            //return $id_modalidad_plan_pago[0]->id;


            $compra=new Compra();
            $compra->id_precio=$request->id_precio;
            $compra->id_modalidad_plan_pago=$id_modalidad_plan_pago[0]->id;
            $compra->id_cliente=$request->cliente;
            $compra->id_usuario=$id_usuario;
            //$compra->save();


            $saldo=new Saldo();
            $saldo->id_compra=$compra->id;
            $saldo->saldo=$request->a_cuenta;
            $saldo->id_usuario=$id_usuario;
            //$saldo->save();


            $cliente=Cliente::find($request->cliente);
            
            
            \Mail::send('mail.contact',['plan_pago'=>$plan_pago,'precio'=>$precio,'cuenta'=>$request->a_cuenta,'cliente'=>$cliente,'modalidad_pago'=>$modalidad_pago],function($msj) use ($cliente){
                $msj->subject("Actividad");
                //$msj->to('juan.jose.cgt@gmail.com');
                //if($item->correo!=null)
                $msj->to($cliente->correo);
            });
            //return "bien";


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

        $query="select * from habilitar_deshabilitar_usuario(?)";
        \DB::select(\DB::raw($query),array($id));

        /*$user =User::find($id);
        if($user->estado=='A')
            $user->estado='X';
        else
            $user->estado='A';
        $user->update();*/
        
        return redirect($this->path_controller);
    }
}
