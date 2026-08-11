<?php

namespace App\Http\Controllers\v1\MasterData;

use App\Helpers\MainHelper;
use App\Http\Controllers\BaseController;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    #[Authorize('viewAny', User::class)]
    public function index(Request $request)
    {
        try {
            $data = new User();

            if ($request->search) {
                $data = $data->where(function ($q) use ($request) {
                    return $q->where('name', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('email', 'LIKE', '%' . $request->search . '%');
                });
            }

            $data = $data->with([
                'roles'
            ]);

            $data = $data->whereDoesntHave('roles', fn($q) => $q->where('name', 'MeGGi'));

            $data = $this->applySort($data, $request, [
                'id',
                'name',
                'email',
                'created_at',
            ])->paginate(10);

            return $this->sendResponse((new MainHelper)->paginatedResponse($data, UserResource::class), 'USER200');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    #[Authorize('create', User::class)]
    public function store(StoreUserRequest $request)
    {
        try {
            $data = $request->validated();

            $create = DB::transaction(function () use ($data, $request) {
                $create = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make($data['password']),
                    'id_creator' => $request->user()?->id,
                    'nama_creator' => $request->user()?->name,
                ]);

                if (!empty($data['roles'])) $create->syncRoles($data['roles']);

                return $create;
            });

            $create->loadMissing('roles');

            return $this->sendResponse(new UserResource($create), 'USER201');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }

    /**
     * Display the specified resource.
     */
    #[Authorize('view', 'user')]
    public function show(User $user)
    {
        try {
            $user->loadMissing('roles');

            return $this->sendResponse(new UserResource($user), 'USER202');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    #[Authorize('update', 'user')]
    public function update(UpdateUserRequest $request, User $user)
    {
        try {
            $data = $request->validated();

            $updateData = [
                'name' => $data['name'] ?? $user->name,
                'email' => $data['email'] ?? $user->email,
                'id_creator' => $request->user()?->id,
                'nama_creator' => $request->user()?->name,
            ];

            if (!empty($data['password'])) $updateData['password'] = Hash::make($data['password']);

            $update = DB::transaction(function () use ($data, $updateData, $user) {
                $user->update($updateData);

                // sync roles kalau dikirim
                if (array_key_exists('roles', $data)) {
                    $user->syncRoles($data['roles']);
                }

                return $user;
            });

            $update->loadMissing('roles');

            return $this->sendResponse(
                new UserResource($update),
                'USER203'
            );
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    #[Authorize('delete', 'user')]
    public function destroy(User $user)
    {
        try {
            DB::transaction(function () use ($user) {
                $delete = $user->delete();

                return $delete;
            });

            return $this->sendResponse(null, 'USER204');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }
}
