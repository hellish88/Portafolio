<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateMessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [

            //Agregamos requisitos obligatorios

            'nombre' => 'required',
            'email' => 'required|email', // Aqui con | separamos las reglas solicitadas
            'mensaje' => 'required|min:5' //Pedimos que el mensaje tenga minimo 5 letras
            
        ];
    }
}
