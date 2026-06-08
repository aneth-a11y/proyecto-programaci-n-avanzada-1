<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materia;

class PaginaController extends Controller
{
    /*Muestra la página principal con información personal.*/
    public function inicio()
    {
        return view('inicio', [
            'nombre'   => 'Aneth Pamela Arcani Baldivieso ≽^•⩊•^≼',
            'carrera'  => 'Ingeniería de Sistemas',
            'semestre' => 'Sexto semestre',
            'año'      => 2026,
        ]);
    }

    /*Muestra información académica y habilidades.*/
    public function sobreMi()
    {
        $habilidades = [
            'PHP'        => 65,
            'HTML/CSS'   => 75,
            'Creatividad' => 80,
            'Programacion en python'    => 75,
            'Ciclismo Recreativo'    => 90,
            'Silbar como caldera'        => 94,
        ];

        return view('sobre-mi', [
            'nombre'      => '❀ Aneth Pamela Arcani Baldivieso ❀',
            'carrera'     => 'Ingeniería de Sistemas',
            'semestre'    => 'Sexto semestre',
            'habilidades' => $habilidades,
        ]);
    }
    /*Obtiene las materias registradas y calcula estadísticas.*/
    public function materias()
{
    $materias = Materia::all();

    $promedio = round(
        $materias->avg(fn(Materia $m) => $m->getNota()) ?? 0,
        2
    );

    $aprobadas = $materias
        ->filter(fn(Materia $m) => $m->estaAprobada())
        ->count();

    return view('materias', compact('materias', 'promedio', 'aprobadas'));
}
    
    /*Muestra el formulario de contacto.*/
    public function contacto()
    {
        return view('contacto');
    }
     /*Valida y procesa los datos enviados desde el formulario.*/
    public function procesarContacto(Request $request)
{
    $validated = $request->validate([
        'nombre'  => 'required|min:3|max:100',
        'email'   => 'required|email',
        'mensaje' => 'required|min:10',
    ], [
        'nombre.required'  => 'El nombre es obligatorio.',
        'nombre.min'       => 'El nombre debe tener al menos 3 caracteres.',
        
        'email.required'   => 'El correo es obligatorio.',
        'email.email'      => 'El correo no es válido.',

        'mensaje.required' => 'El mensaje es obligatorio.',
        'mensaje.min'      => 'El mensaje debe tener al menos 10 caracteres.',
    ]);

    return redirect()->route('contacto')
        ->with('exito', 'Tu mensaje fue enviado correctamente.');
}
}

