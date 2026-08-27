<?php

namespace App\Http\Controllers;

use App\Enums\ActivityModuleEnum;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Services\RoleService;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService,
        private RoleService $roleService,
        private ActivityLogService $activityLogService,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', User::class);

        $users = $this->userService->paginate(10);

        return Inertia::render('Users/Index', [
            'users' => $users,
            'roles' => $this->roleService->all(),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $data = $request->validated();

        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }

        $user = $this->userService->create($data);
        $this->activityLogService->logCreate(ActivityModuleEnum::USER, $user, $request);

        return redirect()->route('users.index')->with('success', 'User berhasil dibuat.');
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $data = $request->validated();

        if (isset($data['password']) && $data['password']) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        $before = $user->getAttributes();
        $updated = $this->userService->update($user, $data);
        $this->activityLogService->logUpdate(ActivityModuleEnum::USER, $updated, $before, $request);

        return redirect()->route('users.index')->with('success', 'User berhasil diupdate.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        $this->activityLogService->logDelete(ActivityModuleEnum::USER, $user, request());
        $this->userService->delete($user);

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
