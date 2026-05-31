<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\UpdateUserRequest;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {
    }

    public function index(): View
    {
        $users = $this->userService->getUsers(
            archived: request()->input('Archived') == 'true',
            search: request()->input('search')
        );

        return view('Users.Index', compact('users'));
    }

    public function edit(string $id): View
    {
        $user = $this->userService->findUser($id);

        return view('Users.Edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, string $id): RedirectResponse
    {
        $this->userService->updateUser($id, $request->validated());

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully!');
    }
    public function show(string $id): View
    {
        $user = $this->userService->findUser($id);
        return view('Users.Show', compact('user'));
    }

    public function archive(string $id): RedirectResponse
    {
        $this->userService->archiveUser($id);

        return redirect()
            ->route('users.index')
            ->with('success', 'User archived successfully!');
    }

    public function restore(string $id): RedirectResponse
    {
        $this->userService->restoreUser($id);

        return redirect()
            ->route('users.index', ['Archived' => 'true'])
            ->with('success', 'User restored successfully!');
    }
}
