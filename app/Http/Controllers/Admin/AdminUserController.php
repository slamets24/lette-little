<?php

namespace App\Http\Controllers\Admin;

use App\Concerns\PasswordValidationRules;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ListAdminUsersRequest;
use App\Http\Requests\Admin\StoreAdminUserRequest;
use App\Http\Requests\Admin\UpdateAdminPasswordRequest;
use App\Models\User;
use App\Services\AdminUserService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class AdminUserController extends Controller
{
    use PasswordValidationRules;

    public function updatePassword(UpdateAdminPasswordRequest $request, User $user, AdminUserService $users): RedirectResponse
    {
        $users->resetPassword($user, $request->validated('password'));

        return back()->with('success', 'Kata sandi admin diperbarui.');
    }

    /**
     * Display admin accounts managed by superadmin.
     */
    public function index(ListAdminUsersRequest $request, AdminUserService $users): Response
    {
        return Inertia::render('admin/users/Index', $users->directory($request->validated()));
    }

    /**
     * Show the create admin account form.
     */
    public function create(): Response
    {
        return Inertia::render('admin/users/Form', [
            'passwordRules' => $this->passwordRulesAttribute(),
        ]);
    }

    /**
     * Store a newly created admin account.
     */
    public function store(StoreAdminUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'email_verified_at' => now(),
            'password' => $validated['password'],
            'is_admin' => true,
            'is_super_admin' => false,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Admin account created.');
    }
}
