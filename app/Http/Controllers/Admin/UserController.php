<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        return $this->listing($request);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', User::class);

        return $this->listing($request);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        Gate::authorize('create', User::class);

        $data = $request->validated();

        $user = new User();
        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => UserRole::from($data['role']),
        ]);
        $user->email_verified_at = now();
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(Request $request, User $user): View
    {
        Gate::authorize('update', $user);

        return $this->listing($request, $user);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        $data = $request->validated();

        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => UserRole::from($data['role']),
        ]);

        if (filled($data['password'] ?? null)) {
            $user->password = $data['password'];
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        if ($user->is(auth()->user())) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($user->isAdmin() && User::query()->where('role', UserRole::Admin->value)->count() <= 1) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Admin terakhir tidak dapat dihapus.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Pengguna berhasil dihapus.');
    }

    private function listing(Request $request, ?User $editing = null): View
    {
        $q = trim((string) $request->query('q', ''));
        $term = '%'.$q.'%';

        $users = User::query()
            ->when($q !== '', function (Builder $query) use ($term): void {
                $query->where(function (Builder $sub) use ($term): void {
                    $sub->whereLike('name', $term)->orWhereLike('email', $term);
                });
            })
            ->orderBy('name')
            ->paginate(8)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'editing' => $editing,
            'q' => $q,
            'roles' => UserRole::cases(),
        ]);
    }
}
