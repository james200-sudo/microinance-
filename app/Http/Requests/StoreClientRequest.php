<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Constants\Roles;

class StoreClientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::AGENT_CREDIT]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'cni_number' => 'required|string|max:50|unique:clients,cni_number',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255|unique:clients,email',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'activity_type' => 'required|in:commerce,agriculture,autre',
            'activity_description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'credit_max' => 'nullable|numeric|min:0',
        ];
    }
}
