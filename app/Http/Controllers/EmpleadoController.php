<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{

    public function index()
    {

        $empleados = Empleado::all();

        return view('index', compact('empleados'));

    }

    public function guardar(Request $request)
    {

        Empleado::create([

            'nombre' => $request->nombre,
            'cargo' => $request->cargo,
            'salario' => $request->salario,
            'fecha_contratacion' => $request->fecha_contratacion

        ]);

        return redirect('/');

    }

    public function actualizar(Request $request, $id)
    {

        $empleado = Empleado::findOrFail($id);

        $empleado->update([

            'nombre' => $request->nombre,
            'cargo' => $request->cargo,
            'salario' => $request->salario,
            'fecha_contratacion' => $request->fecha_contratacion

        ]);

        return redirect('/');

    }

    public function eliminar($id)
    {

        $empleado = Empleado::findOrFail($id);

        $empleado->delete();

        return redirect('/');

    }

}