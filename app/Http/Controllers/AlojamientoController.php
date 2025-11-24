<?php

namespace App\Http\Controllers;

use App\Models\Alojamiento;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Profiler\Profile;

class AlojamientoController extends Controller
{
    //  Listar alojamientos
    public function index()
    {
        return view('alojamientos.index', [
            'alojamientos' => Alojamiento::all()
        ]);
    }

    //  Mostrar form crear
    public function create()
    {
        return view('alojamientos.create');
    }

    //  Guardar nuevo alojamiento
    public function store(Request $request)
    {
        Alojamiento::create(
            $request->validate([
                'nombre' => 'required',
                'descripcion' => 'nullable',
                'precio' => 'required|numeric',
                'cantidad' => 'required|integer|min:0'
            ])
        );

        return redirect()->route('alojamientos.index')->with('success', 'Alojamiento creado');
    }

    //  Mostrar form editar
    public function edit(Alojamiento $alojamiento)
    {
        return view('alojamientos.edit', compact('alojamiento'));
    }

    //  Actualizar alojamiento
    public function update(Request $request, Alojamiento $alojamiento)
    {
        $alojamiento->update(
            $request->validate([
                'nombre' => 'required',
                'descripcion' => 'nullable',
                'precio' => 'required|numeric'
            ])
        );

        return redirect()->route('alojamientos.index')->with('success', 'Alojamiento actualizado');
    }

    //  Eliminar alojamiento
    public function destroy(Alojamiento $alojamiento)
    {
        $alojamiento->delete();
        return back()->with('success', 'Alojamiento eliminado');
    }

    //  Seleccionar alojamiento para usuario autenticado
    public function select($id)
    {
        Auth::user()->alojamientos()->syncWithoutDetaching($id);
        return back();
    }

    //  Deseleccionar alojamiento del usuario
    public function unselect($id)
    {
        Auth::user()->alojamientos()->detach($id);
        return back();
    }

    //  Vista account del usuario
    public function account()
    {

        $user = User::with('alojamientos')->find(Auth::id());
        return view('account', ['users' => $user->alojamientos]);
    }
    
    // Vista Rango 100-250
    public function range()
    {
        $user = User::with('alojamientos')->find(Auth::id());
    
        $alojamientos = $user->alojamientos()
            ->whereBetween('precio', [100, 250])
            ->get();
    
        return view('account', ['alojamientos' => $alojamientos]);
    }

    //  Vista admin
    public function admin()
    {
        return view('admin', [
            'users' => \App\Models\User::with('alojamientos')->get(),
            'alojamientos' => Alojamiento::all()
        ]);
    }
}
