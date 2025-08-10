<?php

namespace Dist\Http\Controllers;

use Illuminate\Http\Request;
use Dist\Models\Saldo;
class SaldoController extends Controller
{
    //

    var $path_view          ="saldo";
    var $path_controller    ="saldo";
    var $title              ="Saldo";
    public function store(Request $request){
        //return $request->all();
        $img = $request->deposito;
        if($img!=null)
            $img=base64_encode(file_get_contents($img));
        //return $img;
        $id_usuario=\Auth::user()->id;
        $saldo=new Saldo();
        $saldo->saldo=$request->saldo;
        $saldo->foto=$img;
        $saldo->id_compra=$request->id_salida;
        $saldo->id_usuario=$id_usuario;
        $saldo->save();
        return redirect('cliente/'.$request->id_salida);
    }
    public function crear($id,$max)
    {
        //return $id;
        
        return view($this->path_view.".create")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('id',$id)
            ->with('max',$max);
    }
    public function show($id)
    {
        //return ""
        //return $id;
        $saldo=Saldo::where('estado','habilitado')->where('id_compra',$id)->get();
        return view($this->path_view.".show")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('id',$id)
            ->with('data',$saldo);
    }
}
