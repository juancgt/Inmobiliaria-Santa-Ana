<?php

namespace Dist\Http\Controllers;

use Illuminate\Http\Request;
use Dist\Models\Inmueble;
use Dist\Models\Role;
use Dist\Models\Archivo;
use Dist\User;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    /*public function __construct()
    {
        $this->middleware('auth');
    }*/

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $query="select * from inmueble i
                inner join precio p
                on i.id=p.id_inmueble and p.estado='habilitado'
                inner join ubicacion u
                on u.id=i.id_ubicacion
                where p.id not in (
                    select c.id_precio from compra c where c.id_precio=p.id
                ) and i.id not in (
                    select r.id_inmueble from reserva r where r.id_inmueble=i.id and 
                    r.estado!='x' and r.fecha_limite>=date(now())
                ) and i.estado='habilitado'
                ";
        $inmueble=\DB::select(\DB::raw($query));
        //$inmueble=Inmueble::where('estado','habilitado')->get();
        //return $inmueble;
        return view('home')
            ->with('datos',$inmueble)
            ->with('model',$this);
    }
    public function archivo($id_inmueble)
    {
        $archivo=Archivo::where('id_inmueble',$id_inmueble)->get();
        return $archivo;
    }
    public function home()
    {
        $query="select * from inmueble i
                inner join precio p
                on i.id=p.id_inmueble and p.estado='habilitado'
                where p.id not in (
                    select c.id_precio from compra c where c.id_precio=p.id
                ) and i.id not in (
                    select r.id_inmueble from reserva r where r.id_inmueble=i.id and 
                    r.estado!='x' and r.fecha_limite>=now()
                ) and i.estado='habilitado'
                ";
        $inmueble=\DB::select(\DB::raw($query));
        //return $inmueble;
        //$inmueble=Inmueble::all();
        //return $inmueble;
        //return $inmueble[0]->archivo;
        return view('welcome')
            ->with('datos',$inmueble)
            ->with('model',$this);
    }
    public function crear_usuario_cliente()
    {
        //return "asdasd";
        return view('auth.register');
    }
    public function guardar_usuario_cliente(Request $request)
    {
        $this->validate($request,[
            'nombres' => 'required|max:30|regex:/^[\pL\s]+$/u',
            'apellidos' => 'required|max:30|regex:/^[\pL\s]+$/u',
            /*'apellido_materno' => 'nullable|max:30|alpha',
            'fecha_nacimiento' => 'nullable|date',
            'ci' => 'nullable|min:7|max:15|alpha_num|unique:persona,ci_nit',*/
            //'correo_electronico' => 'nullable|max:50|unique:users,email',
            /*'direccion' => 'nullable|max:50',
            'telefono' => 'nullable|numeric|digits_between:4,15',*/
            'usuario' => 'required|max:30|unique:users,name',
            'contraseña' => 'required|min:4',
            //'foto' => 'nullable|file',
            //'rol' => 'required|numeric'    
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
            



            


            $user=new User();
            $user->first_name=$request->nombres;
            $user->last_name=$request->apellidos;
            $user->name=$request->usuario;
            //$user->email=$request->correo_electronico;
            $user->password=\Hash::make($request->contraseña);  
            //$user->photo=$img;
            $user->save();

            $rol=Role::where('name','CLIENTE')->get();
            if(sizeof($rol)>0)
                $user->attachRole($rol[0]->id);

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
            return redirect('login');
        }
        else
        {
            \DB::rollback();
        }
        
    }

    /*public function guardar(Request $request)
    {
        $c=Cliente::where('ci',$ci)->get();
        if(sizeof($c)>0)
        {
            $reserva=new Reserva();
            $reserva->id_inmueble=$request->inmueble;
            $reserva->id_cliente=$c[0]->id;
            $reserva->monto=0;
            $reserva->estado='PRE-RESERVADO';
            return redirect('/');
        }
        $cliente=new Cliente();
        $cliente->nombres=$request->nombres;
        $cliente->apellidos=$request->apellidos;
        $cliente->ci=$request->ci;
        $cliente->direccion=$request->direccion;
        $cliente->telefono=$request->telefono;
        $cliente->save();
        return redirect('/');
    }*/
}
