<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        $users = $this->userService->getAll();

        if ($users->isEmpty())
        {
            return response()->json([
                'status'  => 'Error',
                'message' => 'Records not found.',
                'data'    => []
            ], 404);
        }

        return response()->json([
            'status'  => 'Success',
            'message' => 'Users successfully recovered.',
            'data'    => $users
        ]);
    }

    public function show($id)
    {
        $user = $this->userService->find($id);

        if (!$user)
        {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No record found.',
                'data'    => []
            ], 404);
        }

        return response()->json([
            'status'  => 'Success',
            'message' => 'User successfully recovered.',
            'data'    => $user
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = $this->userService->find($id);

        if (!$user)
        {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No record found.',
                'data'    => []
            ], 404);
        }

        $validate = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email',
            'password' => 'sometimes|min:8|max:255'
        ]);

        $user->update($validate);

        return response()->json([
            'status'  => 'Success',
            'message' => 'User updated sucessfully.',
            'data'    => $user
        ]);
    }
    public function delete($id)
    {
        $user = $this->userService->find($id);

        if (!$user)
        {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No record found.',
                'data'    => []
            ], 404);
        }

        $user->delete();

        return response()->json([
            'status'  => 'Success',
            'message' => 'User deleted successfully.'
        ]);
    }
}
