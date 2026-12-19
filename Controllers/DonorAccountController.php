<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * Donor Dashboard Management: who has a donor login, switch logins on or off, hand out a temporary password.
 * Administrators only for changes (Gate manage-donor-accounts); staff can look.
 */
class DonorAccountController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'login' => ['nullable', Rule::in(['with', 'without', 'off'])],
        ]);

        $donors = Donor::query()
            ->with('user')
            ->search($request->input('search'))
            ->when($request->input('login') === 'with', fn ($q) => $q->whereNotNull('user_id'))
            ->when($request->input('login') === 'without', fn ($q) => $q->whereNull('user_id')->where('approval_status', 'approved'))
            ->when($request->input('login') === 'off', fn ($q) => $q->whereHas('user', fn ($u) => $u->where('is_active', false)))
            ->orderBy('full_name')
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'with_login' => Donor::whereNotNull('user_id')->count(),
            'without_login' => Donor::whereNull('user_id')->where('approval_status', 'approved')->count(),
            'switched_off' => User::where('role', User::DONOR_ROLE)->where('is_active', false)->count(),
            'hidden_contact' => Donor::where('share_contact', false)->count(),
            'email_off' => Donor::where('notify_emergency', false)->count(),
            'leaderboard_off' => Donor::where('show_on_leaderboard', false)->count(),
        ];

        return view('donor-accounts.index', compact('donors', 'stats'));
    }

    // Create a login for an approved donor. The temporary password is shown ONCE on the next page.
    public function store(Donor $donor)
    {
        Gate::authorize('manage-donor-accounts');

        if ($donor->approval_status !== 'approved') {
            return back()->with('error', 'Only approved donors can get a login.');
        }
        if ($donor->user_id) {
            return back()->with('error', 'This donor already has a login.');
        }
        if (User::where('email', $donor->email)->exists()) {
            return back()->with('error', 'Another account already uses the e-mail address ' . $donor->email . '. Change the donor\'s e-mail first.');
        }

        $password = $this->temporaryPassword();

        $user = new User(['name' => $donor->full_name, 'email' => $donor->email, 'password' => $password]);
        $user->forceFill(['is_admin' => false, 'role' => User::DONOR_ROLE, 'is_active' => true])->save();
        $donor->forceFill(['user_id' => $user->id])->saveQuietly();

        return back()
            ->with('success', "Login created for {$donor->full_name}.")
            ->with('credentials', ['name' => $donor->full_name, 'email' => $donor->email, 'password' => $password]);
    }

    public function resetPassword(Donor $donor)
    {
        Gate::authorize('manage-donor-accounts');

        if (! $donor->user) {
            return back()->with('error', 'This donor has no login yet.');
        }

        $password = $this->temporaryPassword();
        $donor->user->password = $password;
        $donor->user->save();

        return back()
            ->with('success', "Password reset for {$donor->full_name}.")
            ->with('credentials', ['name' => $donor->full_name, 'email' => $donor->email, 'password' => $password]);
    }

    public function toggle(Donor $donor)
    {
        Gate::authorize('manage-donor-accounts');

        if (! $donor->user) {
            return back()->with('error', 'This donor has no login yet.');
        }

        $user = $donor->user;
        $user->forceFill(['is_active' => ! $user->is_active])->save();

        return back()->with('success', 'Login of ' . $donor->full_name . ($user->is_active ? ' switched on.' : ' switched off. The donor can no longer sign in.'));
    }

    private function temporaryPassword(): string
    {
        // 12 characters with letters and digits, no look-alike characters (0/O, 1/l/I).
        $alphabet = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $password = '';
        for ($i = 0; $i < 12; $i++) {
            $password .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        return $password . random_int(2, 9); // guarantees at least one digit
    }
}
