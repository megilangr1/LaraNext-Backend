<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\BaseController;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends BaseController
{
    public function login(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|string|email',
                'password' => 'required|string'
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag(), 'V400', null, 422);
            }

            $user = User::with(['roles'])->where('email', $request->email)->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return $this->sendError(ValidationException::withMessages([
                    'email' => __('auth.failed')
                ])->errors(), 'V400', null, 422);
            }

            $user->tokens()->delete();
            $token = $user->createToken(
                'auth-token',
                ['*'],
                Carbon::now()->plus(hours: 12)
            )->plainTextToken;

            return $this->sendResponse([
                'token' => $token,
                'user' => new UserResource($user),
            ], 'AUTH200');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }

    public function me(Request $request)
    {
        try {
            $user = User::with(['roles'])->where('id', '=', $request->user()->id)->firstOrFail();

            return $this->sendResponse(new UserResource($user), 'AUTH201');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();
            return $this->sendResponse(null, 'AUTH202');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }
}
