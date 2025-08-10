<?php

namespace Dist\Http\Controllers;

use Illuminate\Http\Request;
use Dist\Models\Tipo_Inmueble_Modalidad_Pago;
class Tipo_Inmueble_Modalidad_PagoController extends Controller
{
    public function store(Request $request)
    {
        $this->validate($request,[
            'modalidad_pago' => 'required|numeric'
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


        $mod=new Tipo_Inmueble_Modalidad_Pago();
        $mod->id_tipo_inmueble=$request->id_tipo_inmueble;
        $mod->id_modalidad_pago=$request->modalidad_pago;
        $mod->id_usuario=$id_usuario;
        $mod->save();


        return redirect('tipo_inmueble/'.$request->id_tipo_inmueble);
    }
    public function destroy($id)
    {
        //return "asd";
        $array=explode("-",$id);

        $Tipo_Inmueble_Modalidad_Pago =Tipo_Inmueble_Modalidad_Pago::where('id_tipo_inmueble',$array[1])->where('id_modalidad_pago',$array[0])->delete();
        //$modalidad_plan_pago[0]->delete();
        return redirect('tipo_inmueble/'.$array[1]);
    }
}
