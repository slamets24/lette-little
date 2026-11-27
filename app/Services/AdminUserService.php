<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminUserService
{
    /** @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function directory(array $input): array
    {
        $filters = ['type' => $input['type'] ?? 'admin', 'search' => trim($input['search'] ?? '')];
        $query = User::query()->when($filters['search'] !== '', fn (Builder $users) => $users->where(function (Builder $users) use ($filters): void {
            $search = '%'.$filters['search'].'%';
            $users->whereLike('name', $search)->orWhereLike('email', $search);
        }));
        $admins = $filters['type'] === 'admin'
            ? (clone $query)->where(fn (Builder $users) => $users->where('is_admin', true)->orWhere('is_super_admin', true))
                ->orderByDesc('is_super_admin')->orderBy('name')->get(['id', 'name', 'email', 'is_admin', 'is_super_admin', 'email_verified_at', 'created_at'])
            : collect();

        return [
            'filters' => $filters,
            'users' => $admins->map(fn (User $user): array => [
                'id' => $user->id, 'name' => $user->name, 'email' => $user->email,
                'role' => $user->isSuperAdmin() ? 'superadmin' : 'admin',
                'email_verified_at' => $user->email_verified_at?->toISOString(), 'created_at' => $user->created_at?->toISOString(),
            ])->values(),
            'customers' => $filters['type'] === 'customer'
                ? (clone $query)->where('is_admin', false)->where('is_super_admin', false)->withCount('orders')
                    ->latest()->paginate(15)->withQueryString()->through(fn (User $user): array => [
                        'id' => $user->id, 'name' => $user->name, 'email' => $user->email,
                        'orders_count' => $user->orders_count, 'email_verified' => $user->email_verified_at !== null,
                        'created_at' => $user->created_at?->toISOString(),
                    ])
                : null,
            'stats' => [
                'admins' => User::query()->where('is_admin', true)->where('is_super_admin', false)->count(),
                'superadmins' => User::query()->where('is_super_admin', true)->count(),
            ],
        ];
    }

    public function resetPassword(User $user, string $password): void
    {
        DB::transaction(function () use ($user, $password): void {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            DB::table('sessions')->where('user_id', $user->id)->delete();
        });
    }
}
