<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

/**
 * Staff and administrator accounts. Administrators only (see the 'manage-users' gate in the routes).
 */
class UserController extends Controller
{
    public function index()
    {
        $users = User::query()->where('is_admin', true)->orderBy('role')->orderBy('name')->paginate(15);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = new User(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password']]);
        // These three are not mass-assignable, so they are set here on purpose.
        $user->forceFill([
            'is_admin' => true,
            'role' => $data['role'],
            'is_active' => $request->boolean('is_active', true),
        ])->save();

        return redirect()->route('users.index')->with('success', 'Account created for ' . $user->name . ' (' . $user->role_label . ').');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        $isSelf = $user->is($request->user());

        // You cannot lock yourself out: your own role and active flag stay as they are.
        $role = $isSelf ? $user->role : $data['role'];
        $active = $isSelf ? true : $request->boolean('is_active');

        if ($user->role === 'admin' && ($role !== 'admin' || ! $active) && $this->otherActiveAdmins($user) === 0) {
            return back()->withInput()->with('error', 'There must always be at least one active administrator.');
        }

        $user->fill(['name' => $data['name'], 'email' => $data['email']]);
        if (! empty($data['password'])) {
            $user->password = $data['password']; // hashed by the cast
        }
        $user->forceFill(['role' => $role, 'is_active' => $active])->save();

        return redirect()->route('users.index')->with('success', 'Account updated.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is(request()->user())) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($user->role === 'admin' && $this->otherActiveAdmins($user) === 0) {
            return back()->with('error', 'There must always be at least one active administrator.');
        }

        $user->delete(); // the activity log keeps the name that was copied into each log line

        return redirect()->route('users.index')->with('success', 'Account deleted.');
    }

    private function otherActiveAdmins(User $except): int
    {
        return User::where('is_admin', true)->where('role', 'admin')->where('is_active', true)
            ->where('id', '!=', $except->id)->count();
    }
}
