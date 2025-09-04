<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateUserRequest;
use App\Services\User\UserService;
use Exception;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function show(Request $request)
    {
        try {
            $user = $this->userService->show($request->user()->id);

            return response()->json($user, 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data user',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function update(UpdateUserRequest $request)
    {
        try {
            $user = $this->userService->updateUser($request->user(), $request->all());

            return response()->json([
                'message' => 'User berhasil diperbarui',
                'user'    => $user
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui data user',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
