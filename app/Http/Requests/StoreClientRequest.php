<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $clientId = $this->route('client') ? $this->route('client')->id : null;

        return [
            'name' => 'required|string|max:255',
            'document' => 'required|string|max:30|unique:clients,document,' . $clientId,
            'cep' => 'nullable|string|max:9',
            'street' => 'nullable|string|max:255',
            'number' => 'nullable|string|max:50',
            'neighborhood' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:2',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome é obrigatório.',
            'document.required' => 'CPF ou CNPJ é obrigatório.',
            'document.unique' => 'Este CPF/CNPJ já está cadastrado.',
            'email.email' => 'Informe um e-mail válido.',
        ];
    }
}
