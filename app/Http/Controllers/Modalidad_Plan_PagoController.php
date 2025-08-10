<?php

namespace Dist\Http\Controllers;

use Illuminate\Http\Request;
use Dist\Models\Modalidad_Plan_Pago;
class Modalidad_Plan_PagoController extends Controller
{
    public function store(Request $request)
    {
        $this->validate($request,[
            'plan_pago' => 'required|numeric'
        ],
        ['required'   => 'El campo :attribute es obligatorio.',
        'different'  => 'El campo ubicacion y traslado deben ser diferente.',
        'date'       => 'La fecha es invalida',
        'numeric'       => 'El campo :attribute debe contener datos numericos.',
        'unique'       => 'El :attribute ya existe.',
        'alpha_dash' => ' El campo :attribute solo puede contener caracteres alfanuméricos, así como guiones altos y bajos.',
        'max' => 'El :attribute no debe ser mayor a :max caracteres.',
        'alpha'=> 'El :attribute debe contener únicamente caracteres alfabéticos.',
        'regex' => 'El :attribute contiene caracteres que no corresponden a un :attribute.',
        'min' => 'El :attribute debe tener al menos :min caracteres.']
        );

        //$display_name=str_replace(" ","_",$request->nombre);

        $id_usuario=\Auth::user()->id;


        $mod=new Modalidad_Plan_Pago();
        $mod->id_modalidad_pago=$request->id_modalidad_pago;
        $mod->id_plan_pago=$request->plan_pago;
        $mod->id_usuario=$id_usuario;
        $mod->save();

        /*$rol = Role::find($request->id_rol);
        $rol->attachPermission($request->permiso);*/

        /*$permission = new Permission();
        $permission->name=$request->permiso;
        $permission->display_name=$display_name;
        $permission->description=$request->descripcion;
        $permission->save();*/
        return redirect('modalidad_pago/'.$request->id_modalidad_pago);
    }
    public function destroy($id)
    {
        //return "asd";
        $array=explode("-",$id);

        $modalidad_plan_pago =Modalidad_Plan_Pago::where('id_modalidad_pago',$array[1])->where('id_plan_pago',$array[0])->delete();
        //$modalidad_plan_pago[0]->delete();
        return redirect('modalidad_pago/'.$array[1]);
    }
}
