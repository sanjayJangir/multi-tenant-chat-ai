<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller {

  public function register(RegisterRequest $request) {
    // The validated() method returns only the validated input data.
    $data = $request->validated();

    $user = User::create([
      'name'     => $data['name'],
      'email'    => $data['email'],
      'password' => Hash::make($data['password']),
      'company_id' => $data['company_id'], // Ensure company_id is set
    ]);

    $token = $user->createToken('API Token')->plainTextToken;

    return response()->json([
      'user'  => $user,
      'token' => $token,
    ], 201);
  }

  /**
   * Authenticate existing user and issue a Sanctum token.
   */
  public function login(Request $request) {
    $data = $request->validate([
      'email'    => 'required|email',
      'password' => 'required',
    ]);

    // Attempt authentication
    if (!auth()->attempt($data)) {
      // Return a 401 Unauthorized with a clear JSON error
      return response()->json([
        'message' => 'Invalid credentials. Please check your email and password and try again.'
      ], 401);
    }

    $user  = auth()->user();
    $token = $user->createToken('API Token')->plainTextToken;

    return response()->json([
      'user'  => $user,
      'token' => $token,
    ], 200);
  }

  /**
   * Revoke the current user's token.
   */
  public function logout(Request $request) {
    $request->user()->currentAccessToken()->delete();

    return response()->json([
      'message' => 'Logged out successfully',
    ], 200);
  }
}
