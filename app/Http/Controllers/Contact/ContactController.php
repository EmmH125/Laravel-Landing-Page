<?php

namespace App\Http\Controllers\Contact;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        //Validación de datos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mensaje' => 'required|string|min:10',
        ], [
            'nombre.required' => 'El nombre es obligatorio',
            'email.required' => 'El correo electrónico es obligatorio',
            'email.email' => 'Debe ingresar un correo válido',
            'mensaje.required' => 'El mensaje es obligatorio',
            'mensaje.min' => 'El mensaje debe tener al menos 10 caracteres'
        ]);

        //Crear el contacto en la base de datos
        $contacto = Contact::create([
            'name' => $request->nombre,
            'email' => $request->email,
            'message' => $request->mensaje,
        ]);


        //Redirigir con mensaje de éxito
        return redirect()->back()->with([
            'success' => '¡Gracias por contactarnos! Hemos recibido tu mensaje y nos pondremos en contacto pronto.',
            'scroll_to' => 'contacto' // Para volver a la sección de contacto
        ]);
    }
}
