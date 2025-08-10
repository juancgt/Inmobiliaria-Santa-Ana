<?php

namespace Dist\Http\Controllers;

use Illuminate\Http\Request;

class BackupController extends Controller
{
    public function index()
    {
        
        //return $datos;
        return view('backup.index');
    }
    public function backup()
    {
        return view("backup.descargar");
    }
}
