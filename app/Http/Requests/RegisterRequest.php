<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Carbon\Carbon;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email|max:255',
            'dt_nascimento' => 'required|date_format:Y-m-d|before:today',
            'password' => 'required|string|min:6|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email' => 'O e-mail deve ser um endereço válido.',
            'email.max' => 'O e-mail não pode ter mais de 255 caracteres.',
            'password.required' => 'O campo senha é obrigatório.',
            'password.min' => 'A senha deve ter no mínimo 6 caracteres.',
            'password.max' => 'A senha não pode ter mais de 255 caracteres.',
            'dt_nascimento.required' => 'O campo data de nascimento é obrigatório.',
            'dt_nascimento.date_format' => 'A data deve estar no formato AAAA-MM-DD.',
            'dt_nascimento.before' => 'A data de nascimento deve ser anterior a hoje.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->dt_nascimento && !$validator->errors()->has('dt_nascimento')) {
                $idade = Carbon::parse($this->dt_nascimento)->age;

                if ($idade < 18) {
                    $validator->errors()->add(
                        'dt_nascimento',
                        'Você deve ter pelo menos 18 anos para se registrar.'
                    );
                }
            }
        });
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Dados inválidos.',
                'errors' => $validator->errors()
            ], 422)
        );
    }
}