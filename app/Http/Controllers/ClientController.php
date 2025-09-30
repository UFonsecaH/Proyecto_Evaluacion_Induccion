<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Rules\ValidEmail;
use Illuminate\Validation\ValidationException;

class ClientController extends Controller
{
    public function index(Request $request, $mode, $id = null)
    {
        $clientes = Cliente::all();
        return view('clients.index', compact('clientes'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        try {
            // Custom validation for email uniqueness on email_original field
            $emailExists = Cliente::where('email_original', $request->email)->exists();
            
            if ($emailExists) {
                return redirect()->back()
                    ->withErrors(['email' => 'Este correo electrónico ya está registrado'])
                    ->withInput($request->except('password'));
            }

            $validated = $request->validate([
                'nombre' => [
                    'required',
                    'string',
                    'max:255',
                    'min:2'
                ],
                'apellido' => [
                    'nullable',
                    'string',
                    'max:255'
                ],
                'email' => [
                    'required',
                    new ValidEmail()
                ],
                'telefono' => [
                    'nullable',
                    'string',
                    'max:20',
                    'min:8'
                ]
            ], [
                'nombre.required' => 'El nombre es obligatorio',
                'nombre.min' => 'El nombre debe tener al menos 2 caracteres',
                'apellido.max' => 'El apellido no puede exceder 255 caracteres',
                'email.required' => 'El correo electrónico es obligatorio',
                'telefono.max' => 'El teléfono no puede exceder 20 dígitos',
                'telefono.min' => 'El teléfono debe tener al menos 8 dígitos'
            ]);

            Cliente::create($validated);

            return redirect()->route('clients.index')->with('success', 'Cliente registrado exitosamente');

        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput($request->except('password'));
        }
    }
}
