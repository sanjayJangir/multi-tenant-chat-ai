<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest {
  public function authorize(): bool {
    // Allow all guests to register
    return true;
  }

  public function rules(): array {
    return [
      'name'                  => 'required|string|max:255',
      'email'                 => 'required|string|email|max:255|unique:users,email',
      'password'              => 'required|string|min:8|confirmed',
      'company_id' => 'required', // Ensure company exists
    ];
  }

  public function messages(): array {
    return [
      'name.required'         => 'Name is required.',
      'email.required'        => 'Email is required.',
      'email.email'           => 'Email must be a valid email address.',
      'email.unique'          => 'This email is already registered.',
      'password.required'     => 'Password is required.',
      'password.min'          => 'Password must be at least 8 characters.',
      'password.confirmed'    => 'Password confirmation does not match.',
    ];
  }
}
