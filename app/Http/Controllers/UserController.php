<?php

namespace App\Http\Controllers;

use App\Actions\CreateUserAction;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        private readonly UserService $userService,
        private readonly CreateUserAction $createUserAction,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = $request->query('q');

        $users = $query
            ? $this->userService->search($query)
            : \App\Models\User::all();

        return response()->json($users);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = $this->createUserAction->execute(
            $validated['name'],
            $validated['email'],
            $validated['password'],
        );

        return response()->json($user, 201);
    }

    public function show(int $id): JsonResponse
    {
        $user = $this->userService->findById($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json($user);
    }
}
