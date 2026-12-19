<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Read-only audit trail. Administrators only. There is deliberately no edit or delete action.
 */
class ActivityLogController extends Controller
{
    public const SUBJECTS = ['Donor', 'Camp', 'Donation', 'BloodRequest', 'User'];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'action' => ['nullable', Rule::in(ActivityLog::ACTIONS)],
            'subject_type' => ['nullable', Rule::in(self::SUBJECTS)],
            'user' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $logs = ActivityLog::query()
            ->filter($filters)
            ->latest('created_at')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('activity.index', [
            'logs' => $logs,
            'actions' => ActivityLog::ACTIONS,
            'subjects' => self::SUBJECTS,
            'total' => ActivityLog::count(),
        ]);
    }
}
